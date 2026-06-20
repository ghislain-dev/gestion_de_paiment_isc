<?php
declare(strict_types=1);

final class Promotion extends BaseModel
{
    protected string $table = 'promotion';
    protected string $primaryKey = 'idPromotion';

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE p.statut <> 'supprime'";
        $params = [];
        if ($search !== '') {
            $where .= ' AND (p.nom LIKE :q OR f.noms LIKE :q OR d.noms LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT p.*, f.noms AS filiere, d.noms AS domaine
             FROM promotion p
             JOIN filiere f ON f.idFiliere = p.idFiliere
             JOIN domaine d ON d.idDomaine = f.idDomaine
             {$where} ORDER BY d.noms, f.noms, p.nom",
            "SELECT COUNT(*)
             FROM promotion p
             JOIN filiere f ON f.idFiliere = p.idFiliere
             JOIN domaine d ON d.idDomaine = f.idDomaine
             {$where}",
            $params,
            $page
        );
    }

    public function activeWithFiliere(): array
    {
        return $this->fetchAll(
            "SELECT p.*, f.noms AS filiere
             FROM promotion p
             JOIN filiere f ON f.idFiliere = p.idFiliere
             WHERE p.statut = 'actif'
             ORDER BY f.noms, p.nom"
        );
    }

    public static function labelWithFiliere(array $promotion): string
    {
        $nom = (string) ($promotion['nom'] ?? '');
        $filiere = (string) ($promotion['filiere'] ?? '');

        return $filiere !== '' ? $nom . ' (' . $filiere . ')' : $nom;
    }

    public function save(array $data, ?int $id = null): int
    {
        $params = [
            'nom' => trim($data['nom'] ?? ''),
            'idFiliere' => (int) ($data['idFiliere'] ?? 0),
            'statut' => $data['statut'] ?? 'actif',
        ];
        if ($id) {
            $params['id'] = $id;
            $this->execute('UPDATE promotion SET nom=:nom, idFiliere=:idFiliere, statut=:statut WHERE idPromotion=:id', $params);
            return $id;
        }
        return $this->insert('INSERT INTO promotion(nom, idFiliere, statut, created_at) VALUES(:nom, :idFiliere, :statut, NOW())', $params);
    }
}
