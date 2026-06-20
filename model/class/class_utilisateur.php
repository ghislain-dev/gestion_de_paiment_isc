<?php
declare(strict_types=1);

final class Utilisateur extends BaseModel
{
    protected string $table = 'utilisateur';
    protected string $primaryKey = 'idUtilisateur';

    public function authenticate(string $username, string $password): ?array
    {
        $user = $this->fetchOne("SELECT * FROM utilisateur WHERE username = :username AND statut = 'actif'", ['username' => $username]);
        if (!$user || !password_verify($password, $user['motDePasse'])) {
            return null;
        }
        unset($user['motDePasse']);
        return $user;
    }

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE statut <> 'supprime'";
        $params = [];
        if ($search !== '') {
            $where .= " AND (nom LIKE :q OR prenom LIKE :q OR username LIKE :q OR role LIKE :q)";
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT idUtilisateur, nom, prenom, username, role, statut, created_at FROM utilisateur {$where} ORDER BY idUtilisateur DESC",
            "SELECT COUNT(*) FROM utilisateur {$where}",
            $params,
            $page
        );
    }

    public function save(array $data, ?int $id = null): int
    {
        $params = [
            'nom' => trim($data['nom'] ?? ''),
            'prenom' => trim($data['prenom'] ?? ''),
            'username' => trim($data['username'] ?? ''),
            'role' => $data['role'] ?? 'Appariteur',
            'statut' => $data['statut'] ?? 'actif',
        ];

        if ($id) {
            $sql = "UPDATE utilisateur SET nom=:nom, prenom=:prenom, username=:username, role=:role, statut=:statut";
            if (!empty($data['motDePasse'])) {
                $sql .= ', motDePasse=:motDePasse';
                $params['motDePasse'] = password_hash((string) $data['motDePasse'], PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE idUtilisateur=:id';
            $params['id'] = $id;
            $this->execute($sql, $params);
            return $id;
        }

        $params['motDePasse'] = password_hash((string) ($data['motDePasse'] ?? '123456'), PASSWORD_DEFAULT);
        return $this->insert(
            'INSERT INTO utilisateur(nom, prenom, username, motDePasse, role, statut, created_at)
             VALUES(:nom, :prenom, :username, :motDePasse, :role, :statut, NOW())',
            $params
        );
    }
}
