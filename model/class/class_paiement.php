<?php
declare(strict_types=1);

final class Paiement extends BaseModel
{
    protected string $table = 'paiement';
    protected string $primaryKey = 'idPaiement';
    private const PAYMENT_DEVISES = ['USD', 'CDF'];

    public function paginate(string $search, int $page): array
    {
        $where = 'WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $where .= ' AND (e.matricule LIKE :q OR e.nom LIKE :q OR e.prenom LIKE :q OR fa.libelle LIKE :q OR pr.nom LIKE :q OR i.anneeAcademique LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT p.*, e.matricule, e.nom, e.prenom, fa.libelle, fa.montant AS montantFrais, pr.nom AS promotion, i.anneeAcademique,
                    r.idRecu, r.numeroRecu
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             LEFT JOIN recu r ON r.idPaiement = p.idPaiement
             {$where} ORDER BY p.idPaiement DESC",
            "SELECT COUNT(*)
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             {$where}",
            $params,
            $page
        );
    }

    public function totalPaid(int $idInscription, int $idFrais, ?int $exceptId = null): float
    {
        $sql = 'SELECT COALESCE(SUM(COALESCE(NULLIF(montantEquivalentUsd, 0), montantPaye)), 0) FROM paiement WHERE idInscription=:idInscription AND idFrais=:idFrais';
        $params = ['idInscription' => $idInscription, 'idFrais' => $idFrais];
        if ($exceptId) {
            $sql .= ' AND idPaiement <> :id';
            $params['id'] = $exceptId;
        }
        return (float) $this->fetchValue($sql, $params);
    }

    public function paymentDetails(int $idInscription, int $idFrais): array
    {
        [$inscription, $frais] = $this->validatedInscriptionAndFrais($idInscription, $idFrais);
        $paid = $this->fetchOne(
            "SELECT
                COALESCE(SUM(COALESCE(NULLIF(montantEquivalentUsd, 0), montantPaye)), 0) AS totalUsd,
                COALESCE(SUM(CASE WHEN devisePaiement = 'USD' THEN montantPaye ELSE 0 END), 0) AS totalPaidUsd,
                COALESCE(SUM(CASE WHEN devisePaiement = 'CDF' THEN montantPaye ELSE 0 END), 0) AS totalPaidCdf
             FROM paiement
             WHERE idInscription = :idInscription AND idFrais = :idFrais",
            ['idInscription' => $idInscription, 'idFrais' => $idFrais]
        ) ?: ['totalUsd' => 0, 'totalPaidUsd' => 0, 'totalPaidCdf' => 0];
        $totalUsd = (float) $frais['montant'];
        $paidUsd = (float) $paid['totalUsd'];

        return [
            'inscription' => $inscription,
            'frais' => [
                'idFrais' => (int) $frais['idFrais'],
                'libelle' => $frais['libelle'],
                'montant' => (float) $frais['montant'],
                'devise' => $frais['devise'] ?? 'USD',
            ],
            'totalUsd' => $totalUsd,
            'paidUsdEquivalent' => $paidUsd,
            'paidUsd' => (float) $paid['totalPaidUsd'],
            'paidCdf' => (float) $paid['totalPaidCdf'],
            'remainingUsd' => max(0, $totalUsd - $paidUsd),
            'isSettled' => $paidUsd >= $totalUsd,
        ];
    }

    public function save(array $data, ?int $id = null): int
    {
        $idInscription = (int) ($data['idInscription'] ?? 0);
        $idFrais = (int) ($data['idFrais'] ?? 0);
        $montant = (float) ($data['montantPaye'] ?? 0);
        $devisePaiement = $this->validateDevise($data['devisePaiement'] ?? 'USD');
        $tauxChange = $devisePaiement === 'USD' ? 1.0 : (float) ($data['tauxChange'] ?? 0);
        $montantEquivalentUsd = $devisePaiement === 'USD' ? $montant : ($tauxChange > 0 ? $montant / $tauxChange : 0);
        [, $frais] = $this->validatedInscriptionAndFrais($idInscription, $idFrais);

        if ($montant <= 0) {
            throw new InvalidArgumentException('Le montant paye doit etre superieur a zero.');
        }
        if ($devisePaiement === 'CDF' && $tauxChange <= 0) {
            throw new InvalidArgumentException('Le taux de change doit etre superieur a zero pour un paiement en CDF/FC.');
        }
        if ($montantEquivalentUsd <= 0) {
            throw new InvalidArgumentException('Le montant converti en USD doit etre superieur a zero.');
        }

        $alreadyPaid = $this->totalPaid($idInscription, $idFrais, $id);
        $remaining = max(0, (float) $frais['montant'] - $alreadyPaid);
        if ($remaining <= 0.0001) {
            throw new InvalidArgumentException('Ce frais est deja solde.');
        }
        if ($montantEquivalentUsd > $remaining + 0.0001) {
            throw new InvalidArgumentException('Le montant converti depasse le montant restant a payer.');
        }

        $params = [
            'idInscription' => $idInscription,
            'idFrais' => $idFrais,
            'montantPaye' => $montant,
            'devisePaiement' => $devisePaiement,
            'tauxChange' => $tauxChange,
            'montantEquivalentUsd' => round($montantEquivalentUsd, 2),
            'datePaiement' => $data['datePaiement'] ?: date('Y-m-d'),
            'referencePaiement' => trim($data['referencePaiement'] ?? ''),
            'created_by' => current_user()['idUtilisateur'] ?? null,
        ];

        if ($id) {
            $params['id'] = $id;
            $this->execute('UPDATE paiement SET idInscription=:idInscription, idFrais=:idFrais, montantPaye=:montantPaye, devisePaiement=:devisePaiement, tauxChange=:tauxChange, montantEquivalentUsd=:montantEquivalentUsd, datePaiement=:datePaiement, referencePaiement=:referencePaiement WHERE idPaiement=:id', $params);
            return $id;
        }

        $idPaiement = $this->insert('INSERT INTO paiement(idInscription, idFrais, montantPaye, devisePaiement, tauxChange, montantEquivalentUsd, datePaiement, referencePaiement, created_by, created_at) VALUES(:idInscription, :idFrais, :montantPaye, :devisePaiement, :tauxChange, :montantEquivalentUsd, :datePaiement, :referencePaiement, :created_by, NOW())', $params);
        (new Recu($this->pdo))->generateForPayment($idPaiement);
        return $idPaiement;
    }

    private function validatedInscriptionAndFrais(int $idInscription, int $idFrais): array
    {
        $inscription = $this->fetchOne('SELECT idInscription, idPromotion, anneeAcademique FROM inscription WHERE idInscription = :id AND statutInscription <> :statut', [
            'id' => $idInscription,
            'statut' => 'annulee',
        ]);
        $frais = (new FraisAcademique($this->pdo))->find($idFrais);

        if (!$inscription) {
            throw new InvalidArgumentException('Inscription introuvable.');
        }
        if (!$frais) {
            throw new InvalidArgumentException('Frais academique introuvable.');
        }
        if ((int) $frais['idPromotion'] !== (int) $inscription['idPromotion'] || (string) $frais['anneeAcademique'] !== (string) $inscription['anneeAcademique']) {
            throw new InvalidArgumentException('Le frais academique ne correspond pas a la promotion et a l annee academique de cette inscription.');
        }

        return [$inscription, $frais];
    }

    private function validateDevise(mixed $value): string
    {
        $devise = strtoupper(trim((string) $value));
        if ($devise === 'FC') {
            $devise = 'CDF';
        }
        if (!in_array($devise, self::PAYMENT_DEVISES, true)) {
            throw new InvalidArgumentException('La devise du paiement doit etre USD ou CDF/FC.');
        }
        return $devise;
    }
}
