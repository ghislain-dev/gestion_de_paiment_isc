<?php
declare(strict_types=1);

final class Etudiant extends BaseModel
{
    public const DEFAULT_PHOTO = 'assets/img/default-student.png';

    protected string $table = 'etudiant';
    protected string $primaryKey = 'idEtudiant';

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE statut <> 'supprime'";
        $params = [];
        if ($search !== '') {
            $where .= ' AND (matricule LIKE :q OR nom LIKE :q OR postnom LIKE :q OR prenom LIKE :q OR telephone LIKE :q OR email LIKE :q OR universite_provenance LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT * FROM etudiant {$where} ORDER BY idEtudiant DESC",
            "SELECT COUNT(*) FROM etudiant {$where}",
            $params,
            $page
        );
    }

    public function matriculeExists(string $matricule, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM etudiant WHERE matricule = :matricule';
        $params = ['matricule' => $matricule];
        if ($exceptId) {
            $sql .= ' AND idEtudiant <> :id';
            $params['id'] = $exceptId;
        }
        return (int) $this->fetchValue($sql, $params) > 0;
    }

    public function activeList(): array
    {
        return $this->fetchAll("SELECT * FROM etudiant WHERE statut = 'actif' ORDER BY nom, postnom, prenom");
    }

    public function activeWithMatricule(): array
    {
        return $this->fetchAll(
            "SELECT *
             FROM etudiant
             WHERE statut = 'actif'
               AND matricule IS NOT NULL
               AND TRIM(matricule) <> ''
             ORDER BY matricule, nom, postnom, prenom"
        );
    }

    public function eligibleForInscription(string $anneeAcademique, ?int $exceptInscriptionId = null): array
    {
        $params = ['annee' => trim($anneeAcademique)];
        $exceptSql = '';
        if ($exceptInscriptionId) {
            $exceptSql = ' AND i.idInscription <> :exceptId';
            $params['exceptId'] = $exceptInscriptionId;
        }

        return $this->fetchAll(
            "SELECT e.*
             FROM etudiant e
             WHERE e.statut = 'actif'
               AND NOT EXISTS (
                   SELECT 1
                   FROM inscription i
                   WHERE i.idEtudiant = e.idEtudiant
                     AND i.anneeAcademique = :annee
                     AND i.statutInscription <> 'annulee'
                     {$exceptSql}
               )
             ORDER BY e.nom, e.postnom, e.prenom, e.matricule",
            $params
        );
    }

    public static function labelWithMatricule(array $etudiant): string
    {
        $matricule = trim((string) ($etudiant['matricule'] ?? ''));
        $fullName = trim(
            (string) ($etudiant['nom'] ?? '') . ' ' .
            (string) ($etudiant['postnom'] ?? '') . ' ' .
            (string) ($etudiant['prenom'] ?? '')
        );

        return ($matricule !== '' ? $matricule : '[Matricule en attente]') . ' - ' . $fullName;
    }

    public function save(array $data, ?int $id = null, array $files = []): int
    {
        $matricule = trim($data['matricule'] ?? '');
        $matricule = $matricule !== '' ? $matricule : null;
        if ($matricule !== null && $this->matriculeExists($matricule, $id)) {
            throw new InvalidArgumentException('Ce matricule existe deja.');
        }
        $dateNaissance = $this->validateDateNaissance($data['dateNaissance'] ?? null);
        $pourcentage = $this->validatePourcentageDiplomeEtat($data['pourcentage_diplome_etat'] ?? null);
        $existing = $id ? $this->find($id) : null;
        $photo = $this->resolvePhotoPath($files['photo'] ?? null, $existing['photo'] ?? null);

        $params = [
            'matricule' => $matricule,
            'nom' => trim($data['nom'] ?? ''),
            'prenom' => trim($data['prenom'] ?? ''),
            'postnom' => trim($data['postnom'] ?? ''),
            'sexe' => $data['sexe'] ?? '',
            'dateNaissance' => $dateNaissance,
            'lieuNaissance' => trim($data['lieuNaissance'] ?? ''),
            'adresse' => trim($data['adresse'] ?? ''),
            'telephone' => trim($data['telephone'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'nomPere' => trim($data['nomPere'] ?? ''),
            'nomMere' => trim($data['nomMere'] ?? ''),
            'nationalite' => trim($data['nationalite'] ?? ''),
            'universite_provenance' => trim($data['universite_provenance'] ?? ''),
            'pourcentage_diplome_etat' => $pourcentage,
            'photo' => $photo,
            'statut' => $data['statut'] ?? 'actif',
        ];

        if ($id) {
            $params['id'] = $id;
            $this->execute(
                'UPDATE etudiant SET matricule=:matricule, nom=:nom, prenom=:prenom, postnom=:postnom, sexe=:sexe,
                 dateNaissance=:dateNaissance, lieuNaissance=:lieuNaissance, adresse=:adresse, telephone=:telephone,
                 email=:email, nomPere=:nomPere, nomMere=:nomMere, nationalite=:nationalite,
                 universite_provenance=:universite_provenance, pourcentage_diplome_etat=:pourcentage_diplome_etat,
                 photo=:photo, statut=:statut
                 WHERE idEtudiant=:id',
                $params
            );
            return $id;
        }

        return $this->insert(
            'INSERT INTO etudiant(matricule, nom, prenom, postnom, sexe, dateNaissance, lieuNaissance, adresse, telephone,
             email, nomPere, nomMere, nationalite, universite_provenance, pourcentage_diplome_etat, photo, statut, created_at)
             VALUES(:matricule, :nom, :prenom, :postnom, :sexe, :dateNaissance, :lieuNaissance, :adresse, :telephone,
             :email, :nomPere, :nomMere, :nationalite, :universite_provenance, :pourcentage_diplome_etat, :photo, :statut, NOW())',
            $params
        );
    }

    private function validatePourcentageDiplomeEtat(mixed $value): ?float
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '') {
            return null;
        }
        if (!is_numeric($value)) {
            throw new InvalidArgumentException('Le pourcentage du diplome d Etat doit etre numerique.');
        }
        $percentage = (float) $value;
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException('Le pourcentage du diplome d Etat doit etre compris entre 0 et 100.');
        }
        return $percentage;
    }

    private function validateDateNaissance(mixed $value): string
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '') {
            throw new InvalidArgumentException('La date de naissance est obligatoire pour calculer l age.');
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException('La date de naissance est invalide.');
        }

        $today = new DateTimeImmutable('today');
        if ($date > $today) {
            throw new InvalidArgumentException('La date de naissance ne peut pas etre dans le futur.');
        }

        if ($date->diff($today)->y <= 17) {
            throw new InvalidArgumentException('L age doit etre superieur a 17 ans.');
        }

        return $value;
    }

    private function resolvePhotoPath(?array $file, ?string $currentPhoto): string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $currentPhoto ?: self::DEFAULT_PHOTO;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Le televersement de la photo a echoue.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpName)) {
            throw new InvalidArgumentException('Le fichier photo est invalide.');
        }

        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $allowedExtensions, true)) {
            throw new InvalidArgumentException('La photo doit etre au format JPG, JPEG, PNG ou WEBP.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);
        $allowedMimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];
        if (($allowedMimes[$extension] ?? '') !== $mime) {
            throw new InvalidArgumentException('Le type de fichier photo est invalide.');
        }

        $relativeDir = 'uploads/etudiants';
        $absoluteDir = dirname(__DIR__, 2) . '/' . $relativeDir;
        if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0755, true)) {
            throw new RuntimeException('Impossible de creer le dossier des photos etudiants.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        $relativePath = $relativeDir . '/' . $filename;
        if (!move_uploaded_file($tmpName, $absoluteDir . '/' . $filename)) {
            throw new RuntimeException('Impossible d enregistrer la photo de l etudiant.');
        }

        return $relativePath;
    }
}
