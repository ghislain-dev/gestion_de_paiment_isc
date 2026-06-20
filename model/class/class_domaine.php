<?php
declare(strict_types=1);

final class Domaine extends BaseModel
{
    protected string $table = 'domaine';
    protected string $primaryKey = 'idDomaine';

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE statut <> 'supprime'";
        $params = [];
        if ($search !== '') {
            $where .= ' AND noms LIKE :q';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT * FROM domaine {$where} ORDER BY noms",
            "SELECT COUNT(*) FROM domaine {$where}",
            $params,
            $page
        );
    }

    public function save(array $data, ?int $id = null): int
    {
        $params = ['noms' => trim($data['noms'] ?? ''), 'statut' => $data['statut'] ?? 'actif'];
        if ($id) {
            $params['id'] = $id;
            $this->execute('UPDATE domaine SET noms=:noms, statut=:statut WHERE idDomaine=:id', $params);
            return $id;
        }
        return $this->insert('INSERT INTO domaine(noms, statut, created_at) VALUES(:noms, :statut, NOW())', $params);
    }
}
