<?php
declare(strict_types=1);

final class Reinscription extends BaseModel
{
    public function stats(string $ancienneAnnee, string $nouvelleAnnee, ?int $idPromotion = null): array
    {
        $promotionSql = $idPromotion ? ' AND source.idPromotion = :idPromotion' : '';
        $params = [
            'ancienneAnnee' => trim($ancienneAnnee),
            'nouvelleAnnee' => trim($nouvelleAnnee),
        ];
        if ($idPromotion) {
            $params['idPromotion'] = $idPromotion;
        }

        $row = $this->fetchOne(
            "SELECT
                COUNT(*) AS totalAnciens,
                SUM(CASE WHEN cible.idInscription IS NULL THEN 1 ELSE 0 END) AS totalEligibles,
                SUM(CASE WHEN cible.idInscription IS NOT NULL THEN 1 ELSE 0 END) AS totalDejaReinscrits
             FROM inscription source
             JOIN etudiant e ON e.idEtudiant = source.idEtudiant
             LEFT JOIN inscription cible
                ON cible.idEtudiant = source.idEtudiant
               AND cible.anneeAcademique = :nouvelleAnnee
               AND cible.statutInscription <> 'annulee'
             WHERE source.anneeAcademique = :ancienneAnnee
               AND source.statutInscription <> 'annulee'
               AND e.statut = 'actif'
               {$promotionSql}",
            $params
        ) ?: [];

        return [
            'totalAnciens' => (int) ($row['totalAnciens'] ?? 0),
            'totalEligibles' => (int) ($row['totalEligibles'] ?? 0),
            'totalDejaReinscrits' => (int) ($row['totalDejaReinscrits'] ?? 0),
        ];
    }

    public function eligiblePreviousPaginated(array $filters, int $page): array
    {
        [$where, $params] = $this->buildEligibleWhere($filters);

        return $this->paginateQuery(
            "SELECT source.idInscription AS ancienneInscriptionId, source.idEtudiant, source.idPromotion,
                    source.anneeAcademique, source.dateInscription, e.matricule, e.nom, e.postnom, e.prenom,
                    p.nom AS promotion, f.noms AS filiere
             FROM inscription source
             JOIN etudiant e ON e.idEtudiant = source.idEtudiant
             JOIN promotion p ON p.idPromotion = source.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where}
             ORDER BY f.noms, p.nom, e.nom, e.postnom, e.prenom",
            "SELECT COUNT(*)
             FROM inscription source
             JOIN etudiant e ON e.idEtudiant = source.idEtudiant
             JOIN promotion p ON p.idPromotion = source.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where}",
            $params,
            $page
        );
    }

    public function eligiblePreviousList(array $filters, int $limit = 300): array
    {
        [$where, $params] = $this->buildEligibleWhere($filters);
        $limit = max(1, min(1000, $limit));

        $stmt = $this->pdo->prepare(
            "SELECT source.idInscription AS ancienneInscriptionId, source.idEtudiant, source.idPromotion,
                    source.anneeAcademique, source.dateInscription, e.matricule, e.nom, e.postnom, e.prenom,
                    p.nom AS promotion, f.noms AS filiere
             FROM inscription source
             JOIN etudiant e ON e.idEtudiant = source.idEtudiant
             JOIN promotion p ON p.idPromotion = source.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where}
             ORDER BY f.noms, p.nom, e.nom, e.postnom, e.prenom
             LIMIT :limit"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . ltrim((string) $key, ':'), $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function studentHistory(int $idEtudiant): array
    {
        return $this->fetchAll(
            "SELECT i.*, p.nom AS promotion, f.noms AS filiere, d.noms AS domaine
             FROM inscription i
             JOIN promotion p ON p.idPromotion = i.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             JOIN domaine d ON d.idDomaine = f.idDomaine
             WHERE i.idEtudiant = :idEtudiant
               AND i.statutInscription <> 'annulee'
             ORDER BY i.anneeAcademique, i.dateInscription, i.idInscription",
            ['idEtudiant' => $idEtudiant]
        );
    }

    public function reEnrollIndividual(array $data): int
    {
        $source = $this->sourceInscription((int) ($data['ancienneInscriptionId'] ?? 0));
        if (!$source) {
            throw new InvalidArgumentException('Ancienne inscription introuvable.');
        }

        $nouvelleAnnee = trim($data['nouvelleAnneeAcademique'] ?? academic_year());
        $this->assertNotAlreadyReenrolled((int) $source['idEtudiant'], $nouvelleAnnee);

        return (new Inscription($this->pdo))->save([
            'idEtudiant' => (int) $source['idEtudiant'],
            'idPromotion' => (int) ($data['idNouvellePromotion'] ?? 0),
            'dateInscription' => $data['dateInscription'] ?? date('Y-m-d'),
            'anneeAcademique' => $nouvelleAnnee,
            'statutInscription' => 'active',
        ]);
    }

    public function reEnrollBulk(array $data): array
    {
        $ancienneAnnee = trim($data['ancienneAnneeAcademique'] ?? previous_academic_year());
        $nouvelleAnnee = trim($data['nouvelleAnneeAcademique'] ?? academic_year());
        $sourcePromotion = (int) ($data['idAnciennePromotion'] ?? 0);
        $targetPromotion = (int) ($data['idNouvellePromotion'] ?? 0);
        $dateInscription = $data['dateInscription'] ?? date('Y-m-d');

        if ($sourcePromotion <= 0 || $targetPromotion <= 0) {
            throw new InvalidArgumentException('Veuillez selectionner les promotions source et destination.');
        }

        $candidats = $this->eligiblePreviousList([
            'ancienneAnnee' => $ancienneAnnee,
            'nouvelleAnnee' => $nouvelleAnnee,
            'idPromotion' => $sourcePromotion,
            'q' => '',
        ], 1000);

        $created = 0;
        $skipped = 0;
        $inscription = new Inscription($this->pdo);

        $this->pdo->beginTransaction();
        try {
            foreach ($candidats as $candidat) {
                if ((int) $candidat['idEtudiant'] <= 0) {
                    $skipped++;
                    continue;
                }

                $inscription->save([
                    'idEtudiant' => (int) $candidat['idEtudiant'],
                    'idPromotion' => $targetPromotion,
                    'dateInscription' => $dateInscription,
                    'anneeAcademique' => $nouvelleAnnee,
                    'statutInscription' => 'active',
                ]);
                $created++;
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        return [
            'created' => $created,
            'skipped' => $skipped,
            'eligible' => count($candidats),
        ];
    }

    private function buildEligibleWhere(array $filters): array
    {
        $params = [
            'ancienneAnnee' => trim((string) ($filters['ancienneAnnee'] ?? previous_academic_year())),
            'nouvelleAnnee' => trim((string) ($filters['nouvelleAnnee'] ?? academic_year())),
        ];
        $where = [
            'source.anneeAcademique = :ancienneAnnee',
            "source.statutInscription <> 'annulee'",
            "e.statut = 'actif'",
            "NOT EXISTS (
                SELECT 1
                FROM inscription cible
                WHERE cible.idEtudiant = source.idEtudiant
                  AND cible.anneeAcademique = :nouvelleAnnee
                  AND cible.statutInscription <> 'annulee'
            )",
        ];

        if (!empty($filters['idPromotion'])) {
            $where[] = 'source.idPromotion = :idPromotion';
            $params['idPromotion'] = (int) $filters['idPromotion'];
        }

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(e.matricule LIKE :q OR e.nom LIKE :q OR e.postnom LIKE :q OR e.prenom LIKE :q OR p.nom LIKE :q OR f.noms LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        return ['WHERE ' . implode(' AND ', $where), $params];
    }

    private function sourceInscription(int $idInscription): ?array
    {
        return $this->fetchOne(
            "SELECT i.*, e.matricule, e.nom, e.postnom, e.prenom
             FROM inscription i
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             WHERE i.idInscription = :id
               AND i.statutInscription <> 'annulee'
               AND e.statut = 'actif'",
            ['id' => $idInscription]
        );
    }

    private function assertNotAlreadyReenrolled(int $idEtudiant, string $anneeAcademique): void
    {
        if ((new Inscription($this->pdo))->alreadyExists($idEtudiant, $anneeAcademique)) {
            throw new InvalidArgumentException('Cet etudiant est deja reinscrit pour cette annee academique.');
        }
    }
}
