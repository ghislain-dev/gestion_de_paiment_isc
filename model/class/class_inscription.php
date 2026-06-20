<?php
declare(strict_types=1);

final class Inscription extends BaseModel
{
    protected string $table = 'inscription';
    protected string $primaryKey = 'idInscription';
    private ?string $lastMatricule = null;

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE i.statutInscription <> 'annulee'";
        $params = [];
        if ($search !== '') {
            $where .= ' AND (e.matricule LIKE :q OR e.nom LIKE :q OR e.postnom LIKE :q OR e.prenom LIKE :q OR p.nom LIKE :q OR i.anneeAcademique LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT i.*, e.matricule, e.nom, e.postnom, e.prenom, p.nom AS promotion, f.noms AS filiere
             FROM inscription i
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN promotion p ON p.idPromotion = i.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where} ORDER BY i.idInscription DESC",
            "SELECT COUNT(*)
             FROM inscription i
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN promotion p ON p.idPromotion = i.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where}",
            $params,
            $page
        );
    }

    public function activeList(): array
    {
        return $this->fetchAll(
            "SELECT i.idInscription, i.idPromotion, i.anneeAcademique, e.matricule, e.nom, e.postnom, e.prenom, p.nom AS promotion
             FROM inscription i
             JOIN etudiant e ON e.idEtudiant = i.idEtudiant
             JOIN promotion p ON p.idPromotion = i.idPromotion
             WHERE i.statutInscription <> 'annulee'
               AND e.matricule IS NOT NULL
               AND TRIM(e.matricule) <> ''
             ORDER BY i.idInscription DESC"
        );
    }

    public function alreadyExists(int $idEtudiant, string $annee, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM inscription WHERE idEtudiant=:idEtudiant AND anneeAcademique=:annee AND statutInscription <> 'annulee'";
        $params = ['idEtudiant' => $idEtudiant, 'annee' => $annee];
        if ($exceptId) {
            $sql .= ' AND idInscription <> :id';
            $params['id'] = $exceptId;
        }
        return (int) $this->fetchValue($sql, $params) > 0;
    }

    public function save(array $data, ?int $id = null): int
    {
        $this->lastMatricule = null;
        $idEtudiant = (int) ($data['idEtudiant'] ?? 0);
        $annee = trim($data['anneeAcademique'] ?? academic_year());

        if ($this->alreadyExists($idEtudiant, $annee, $id)) {
            throw new InvalidArgumentException('Cet etudiant est deja inscrit pour cette annee academique.');
        }
        $params = [
            'idEtudiant' => $idEtudiant,
            'idPromotion' => (int) ($data['idPromotion'] ?? 0),
            'dateInscription' => $data['dateInscription'] ?: date('Y-m-d'),
            'anneeAcademique' => $annee,
            'statutInscription' => $data['statutInscription'] ?? 'active',
        ];
        $startedTransaction = false;
        if (!$this->pdo->inTransaction()) {
            $this->pdo->beginTransaction();
            $startedTransaction = true;
        }

        try {
            if ($id) {
                $params['id'] = $id;
                $this->execute('UPDATE inscription SET idEtudiant=:idEtudiant, idPromotion=:idPromotion, dateInscription=:dateInscription, anneeAcademique=:anneeAcademique, statutInscription=:statutInscription WHERE idInscription=:id', $params);
                $idInscription = $id;
            } else {
                $idInscription = $this->insert('INSERT INTO inscription(idEtudiant, idPromotion, dateInscription, anneeAcademique, statutInscription, created_at) VALUES(:idEtudiant, :idPromotion, :dateInscription, :anneeAcademique, :statutInscription, NOW())', $params);
            }

            $this->lastMatricule = $this->ensureEtudiantMatricule($idEtudiant, (int) $params['idPromotion'], $annee, (string) $params['dateInscription']);

            if ($startedTransaction) {
                $this->pdo->commit();
            }
            return $idInscription;
        } catch (Throwable $e) {
            if ($startedTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function cancel(int $id): bool
    {
        return $this->execute("UPDATE inscription SET statutInscription = 'annulee' WHERE idInscription = :id", ['id' => $id]);
    }

    public function lastMatricule(): ?string
    {
        return $this->lastMatricule;
    }

    private function ensureEtudiantMatricule(int $idEtudiant, int $idPromotion, string $anneeAcademique, string $dateInscription): string
    {
        $etudiant = $this->fetchOne('SELECT idEtudiant, matricule FROM etudiant WHERE idEtudiant = :id', ['id' => $idEtudiant]);
        if (!$etudiant) {
            throw new InvalidArgumentException('Etudiant introuvable.');
        }
        if (trim((string) ($etudiant['matricule'] ?? '')) !== '') {
            return (string) $etudiant['matricule'];
        }

        $promotion = $this->fetchOne('SELECT nom FROM promotion WHERE idPromotion = :id', ['id' => $idPromotion]);
        if (!$promotion) {
            throw new InvalidArgumentException('Promotion introuvable.');
        }

        $prefix = '00/' . $this->promotionCode((string) $promotion['nom']) . '/' . $this->matriculeYear($anneeAcademique, $dateInscription) . '/';
        for ($attempt = 0; $attempt < 200; $attempt++) {
            $matricule = $prefix . $this->randomMatriculeSuffix();
            if ($this->matriculeExists($matricule)) {
                continue;
            }

            try {
                $stmt = $this->pdo->prepare("UPDATE etudiant SET matricule = :matricule WHERE idEtudiant = :id AND (matricule IS NULL OR TRIM(matricule) = '')");
                $stmt->execute(['matricule' => $matricule, 'id' => $idEtudiant]);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    continue;
                }
                throw $e;
            }

            $updated = $this->fetchOne('SELECT matricule FROM etudiant WHERE idEtudiant = :id', ['id' => $idEtudiant]);
            if (trim((string) ($updated['matricule'] ?? '')) !== '') {
                return (string) $updated['matricule'];
            }
        }

        throw new RuntimeException('Impossible de generer un matricule unique. Veuillez reessayer.');
    }

    private function matriculeExists(string $matricule): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM etudiant WHERE matricule = :matricule', ['matricule' => $matricule]) > 0;
    }

    private function promotionCode(string $promotion): string
    {
        $code = preg_replace('/[^A-Za-z0-9]/', '', $promotion) ?: '';
        return $code !== '' ? $code : 'PROMO';
    }

    private function matriculeYear(string $anneeAcademique, string $dateInscription): string
    {
        if (preg_match('/\d{4}/', $anneeAcademique, $matches)) {
            return $matches[0];
        }
        $timestamp = strtotime($dateInscription);
        return $timestamp ? date('Y', $timestamp) : date('Y');
    }

    private function randomMatriculeSuffix(): string
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $all = $upper . $lower . $digits;
        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $all[random_int(0, strlen($all) - 1)],
        ];
        shuffle($chars);
        return implode('', $chars);
    }
}
