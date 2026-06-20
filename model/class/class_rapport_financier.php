<?php
declare(strict_types=1);

final class RapportFinancier extends BaseModel
{
    public function payments(array $filters): array
    {
        [$where, $params] = $this->buildPaymentWhere($filters);
        return $this->fetchAll(
            "SELECT p.*, e.matricule, e.nom, e.postnom, e.prenom, fa.libelle, pr.nom AS promotion, i.anneeAcademique
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             {$where}
             ORDER BY p.datePaiement DESC, p.idPaiement DESC",
            $params
        );
    }

    public function summary(array $filters): array
    {
        return $this->paymentSummary($filters);
    }

    public function paymentsByPeriod(array $filters, int $page): array
    {
        [$where, $params] = $this->buildPaymentWhere($filters);

        return $this->paginateQuery(
            "SELECT p.*, e.matricule, e.nom, e.postnom, e.prenom, fa.libelle,
                    pr.nom AS promotion, i.anneeAcademique
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             {$where}
             ORDER BY p.datePaiement DESC, p.idPaiement DESC",
            "SELECT COUNT(*)
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             {$where}",
            $params,
            $page,
            15
        );
    }

    public function paymentSummary(array $filters): array
    {
        [$where, $params] = $this->buildPaymentWhere($filters);
        $row = $this->fetchOne(
            "SELECT
                COUNT(*) AS nombrePaiements,
                COALESCE(SUM(CASE WHEN p.devisePaiement = 'USD' THEN p.montantPaye ELSE 0 END), 0) AS totalUsd,
                COALESCE(SUM(CASE WHEN p.devisePaiement = 'CDF' THEN p.montantPaye ELSE 0 END), 0) AS totalFc,
                COALESCE(SUM(COALESCE(NULLIF(p.montantEquivalentUsd, 0), p.montantPaye)), 0) AS totalEncaisse
             FROM paiement p
             JOIN inscription i ON i.idInscription = p.idInscription
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN fraisAcademique fa ON fa.idFrais = p.idFrais
             JOIN promotion pr ON pr.idPromotion = i.idPromotion
             {$where}",
            $params
        ) ?: [];

        return [
            'nombrePaiements' => (int) ($row['nombrePaiements'] ?? 0),
            'totalUsd' => (float) ($row['totalUsd'] ?? 0),
            'totalFc' => (float) ($row['totalFc'] ?? 0),
            'totalEncaisse' => (float) ($row['totalEncaisse'] ?? 0),
        ];
    }

    public function solvencyReport(array $filters, string $status, int $page): array
    {
        [$sql, $params] = $this->solvencySql($filters, $status);

        return $this->paginateQuery(
            $sql . ' ORDER BY promotion, nom, postnom, prenom',
            'SELECT COUNT(*) FROM (' . $sql . ') counted',
            $params,
            $page,
            15
        );
    }

    public function solvencySummary(array $filters, string $status): array
    {
        [$sql, $params] = $this->solvencySql($filters, $status);
        $row = $this->fetchOne(
            "SELECT
                COUNT(*) AS totalEtudiants,
                COALESCE(SUM(totalAttendu), 0) AS totalAttendu,
                COALESCE(SUM(montantPaye), 0) AS montantPaye,
                COALESCE(SUM(solde), 0) AS solde
             FROM ({$sql}) report",
            $params
        ) ?: [];

        return [
            'totalEtudiants' => (int) ($row['totalEtudiants'] ?? 0),
            'totalAttendu' => (float) ($row['totalAttendu'] ?? 0),
            'montantPaye' => (float) ($row['montantPaye'] ?? 0),
            'solde' => (float) ($row['solde'] ?? 0),
        ];
    }

    public function promotionsReport(array $filters, int $page): array
    {
        [$sql, $params] = $this->promotionsSql($filters);

        return $this->paginateQuery(
            $sql . ' ORDER BY base.filiere, base.promotion',
            'SELECT COUNT(*) FROM (' . $sql . ') counted',
            $params,
            $page,
            15
        );
    }

    public function promotionsSummary(array $filters): array
    {
        [$sql, $params] = $this->promotionsSql($filters);
        $row = $this->fetchOne(
            "SELECT
                COUNT(*) AS totalPromotions,
                COALESCE(SUM(totalEtudiants), 0) AS totalEtudiants,
                COALESCE(SUM(totalAttendu), 0) AS totalAttendu,
                COALESCE(SUM(montantPaye), 0) AS montantPaye,
                COALESCE(SUM(solde), 0) AS solde
             FROM ({$sql}) report",
            $params
        ) ?: [];

        return [
            'totalPromotions' => (int) ($row['totalPromotions'] ?? 0),
            'totalEtudiants' => (int) ($row['totalEtudiants'] ?? 0),
            'totalAttendu' => (float) ($row['totalAttendu'] ?? 0),
            'montantPaye' => (float) ($row['montantPaye'] ?? 0),
            'solde' => (float) ($row['solde'] ?? 0),
        ];
    }

    private function promotionsSql(array $filters): array
    {
        [$where, $params] = $this->buildInscriptionWhere($filters);
        $params['seuilRatioSolvable'] = $this->thresholdRatio($filters);
        $params['seuilRatioInsolvable'] = $this->thresholdRatio($filters);

        return [
            "SELECT
                base.idPromotion,
                base.promotion,
                base.filiere,
                COUNT(*) AS totalEtudiants,
                SUM(CASE WHEN base.totalAttendu > 0 AND base.montantPaye >= (base.totalAttendu * :seuilRatioSolvable) THEN 1 ELSE 0 END) AS totalSolvables,
                SUM(CASE WHEN NOT (base.totalAttendu > 0 AND base.montantPaye >= (base.totalAttendu * :seuilRatioInsolvable)) THEN 1 ELSE 0 END) AS totalInsolvables,
                COALESCE(SUM(base.totalAttendu), 0) AS totalAttendu,
                COALESCE(SUM(base.montantPaye), 0) AS montantPaye,
                COALESCE(SUM(base.solde), 0) AS solde
             FROM (" . $this->inscriptionFinanceSql($where) . ") base
             GROUP BY base.idPromotion, base.promotion, base.filiere",
            $params,
        ];
    }

    private function solvencySql(array $filters, string $status): array
    {
        [$where, $params] = $this->buildInscriptionWhere($filters);
        $params['seuilRatio'] = $this->thresholdRatio($filters);
        $operator = $status === 'solvable'
            ? 'base.totalAttendu > 0 AND base.montantPaye >= (base.totalAttendu * :seuilRatio)'
            : 'NOT (base.totalAttendu > 0 AND base.montantPaye >= (base.totalAttendu * :seuilRatio))';

        return [
            "SELECT *
             FROM (" . $this->inscriptionFinanceSql($where) . ") base
             WHERE {$operator}",
            $params,
        ];
    }

    private function inscriptionFinanceSql(string $where): string
    {
        return "SELECT
                    i.idInscription,
                    i.anneeAcademique,
                    e.idEtudiant,
                    e.matricule,
                    e.nom,
                    e.postnom,
                    e.prenom,
                    pr.idPromotion,
                    pr.nom AS promotion,
                    fil.noms AS filiere,
                    COALESCE(frais.totalAttendu, 0) AS totalAttendu,
                    COALESCE(paiements.montantPaye, 0) AS montantPaye,
                    GREATEST(COALESCE(frais.totalAttendu, 0) - COALESCE(paiements.montantPaye, 0), 0) AS solde
                FROM inscription i
                JOIN etudiant e ON e.idEtudiant = i.idEtudiant
                JOIN promotion pr ON pr.idPromotion = i.idPromotion
                JOIN filiere fil ON fil.idFiliere = pr.idFiliere
                LEFT JOIN (
                    SELECT idPromotion, anneeAcademique, SUM(montant) AS totalAttendu
                    FROM fraisAcademique
                    WHERE statut = 'actif'
                    GROUP BY idPromotion, anneeAcademique
                ) frais ON frais.idPromotion = i.idPromotion AND frais.anneeAcademique = i.anneeAcademique
                LEFT JOIN (
                    SELECT idInscription, SUM(COALESCE(NULLIF(montantEquivalentUsd, 0), montantPaye)) AS montantPaye
                    FROM paiement
                    GROUP BY idInscription
                ) paiements ON paiements.idInscription = i.idInscription
                {$where}";
    }

    private function buildInscriptionWhere(array $filters): array
    {
        $where = ["i.statutInscription <> 'annulee'", "e.statut <> 'supprime'"];
        $params = [];

        if (!empty($filters['anneeAcademique'])) {
            $where[] = 'i.anneeAcademique = :anneeAcademique';
            $params['anneeAcademique'] = trim((string) $filters['anneeAcademique']);
        }
        if (!empty($filters['idPromotion'])) {
            $where[] = 'pr.idPromotion = :idPromotion';
            $params['idPromotion'] = (int) $filters['idPromotion'];
        }
        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(e.matricule LIKE :q OR e.nom LIKE :q OR e.postnom LIKE :q OR e.prenom LIKE :q OR pr.nom LIKE :q OR fil.noms LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        return ['WHERE ' . implode(' AND ', $where), $params];
    }

    private function buildPaymentWhere(array $filters): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['dateDebut'])) {
            $where[] = 'p.datePaiement >= :dateDebut';
            $params['dateDebut'] = $filters['dateDebut'];
        }
        if (!empty($filters['dateFin'])) {
            $where[] = 'p.datePaiement <= :dateFin';
            $params['dateFin'] = $filters['dateFin'];
        }
        if (!empty($filters['idPromotion'])) {
            $where[] = 'pr.idPromotion = :idPromotion';
            $params['idPromotion'] = (int) $filters['idPromotion'];
        }
        if (!empty($filters['idFrais'])) {
            $where[] = 'fa.idFrais = :idFrais';
            $params['idFrais'] = (int) $filters['idFrais'];
        }
        if (!empty($filters['anneeAcademique'])) {
            $where[] = 'i.anneeAcademique = :anneeAcademique';
            $params['anneeAcademique'] = $filters['anneeAcademique'];
        }
        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(e.matricule LIKE :q OR e.nom LIKE :q OR e.postnom LIKE :q OR e.prenom LIKE :q OR fa.libelle LIKE :q OR pr.nom LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        return ['WHERE ' . implode(' AND ', $where), $params];
    }

    private function thresholdRatio(array $filters): float
    {
        $threshold = (float) ($filters['seuilPaiement'] ?? 100);
        $threshold = max(0, min(100, $threshold));

        return $threshold / 100;
    }
}
