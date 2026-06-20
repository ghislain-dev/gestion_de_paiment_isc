<?php
declare(strict_types=1);

final class Recu extends BaseModel
{
    protected string $table = 'recu';
    protected string $primaryKey = 'idRecu';

    public function generateForPayment(int $idPaiement): int
    {
        $existing = $this->fetchOne('SELECT * FROM recu WHERE idPaiement = :id', ['id' => $idPaiement]);
        if ($existing) {
            return (int) $existing['idRecu'];
        }

        $numero = 'RC-' . date('Ymd') . '-' . str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        $qr = hash('sha256', $numero . '|' . $idPaiement . '|' . microtime(true));

        return $this->insert(
            'INSERT INTO recu(idPaiement, numeroRecu, qrCode, dateRecu, statut) VALUES(:idPaiement, :numeroRecu, :qrCode, NOW(), :statut)',
            ['idPaiement' => $idPaiement, 'numeroRecu' => $numero, 'qrCode' => $qr, 'statut' => 'valide']
        );
    }

    public function detailByPayment(int $idPaiement): ?array
    {
        return $this->fetchOne($this->detailSql() . ' WHERE p.idPaiement = :id', ['id' => $idPaiement]);
    }

    public function detail(int $idRecu): ?array
    {
        return $this->fetchOne($this->detailSql() . ' WHERE r.idRecu = :id', ['id' => $idRecu]);
    }

    public function verify(string $qrCode): ?array
    {
        return $this->fetchOne($this->detailSql() . ' WHERE r.qrCode = :qrCode AND r.statut = :statut', ['qrCode' => $qrCode, 'statut' => 'valide']);
    }

    public function paginate(string $search, int $page): array
    {
        $where = 'WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $where .= ' AND (r.numeroRecu LIKE :q OR e.matricule LIKE :q OR e.nom LIKE :q OR e.prenom LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            $this->detailSql() . " {$where} ORDER BY r.idRecu DESC",
            "SELECT COUNT(*) FROM recu r
             JOIN paiement p ON p.idPaiement = r.idPaiement
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             {$where}",
            $params,
            $page
        );
    }

    private function detailSql(): string
    {
        return "SELECT r.*, p.montantPaye, p.devisePaiement, p.tauxChange, p.montantEquivalentUsd, p.datePaiement, p.referencePaiement, e.matricule, e.nom, e.postnom, e.prenom,
                i.anneeAcademique, fa.libelle, fa.montant AS montantFrais, pr.nom AS promotion
                FROM recu r
                JOIN paiement p ON p.idPaiement = r.idPaiement
                JOIN inscription i ON i.idInscription = p.idInscription
                JOIN etudiant e ON e.idEtudiant = i.idEtudiant
                JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
                JOIN promotion pr ON pr.idPromotion = i.idPromotion";
    }
}
