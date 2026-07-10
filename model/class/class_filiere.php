<?php
declare(strict_types=1);

final class Filiere extends BaseModel
{
    protected string $table = 'filiere';
    protected string $primaryKey = 'idFiliere';

    public function activeList(): array
    {
        return $this->fetchAll("SELECT idFiliere, noms FROM filiere WHERE statut = 'actif' ORDER BY noms");
    }

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE f.statut <> 'supprime'";
        $params = [];
        if ($search !== '') {
            $where .= ' AND (f.noms LIKE :q OR d.noms LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT f.*, d.noms AS domaine FROM filiere f JOIN domaine d ON d.idDomaine = f.idDomaine {$where} ORDER BY f.noms",
            "SELECT COUNT(*) FROM filiere f JOIN domaine d ON d.idDomaine = f.idDomaine {$where}",
            $params,
            $page
        );
    }

    public function save(array $data, ?int $id = null): int
    {
        $params = [
            'noms' => trim($data['noms'] ?? ''),
            'idDomaine' => (int) ($data['idDomaine'] ?? 0),
            'statut' => $data['statut'] ?? 'actif',
        ];
        if ($id) {
            $params['id'] = $id;
            $this->execute('UPDATE filiere SET noms=:noms, idDomaine=:idDomaine, statut=:statut WHERE idFiliere=:id', $params);
            return $id;
        }
        return $this->insert('INSERT INTO filiere(noms, idDomaine, statut, created_at) VALUES(:noms, :idDomaine, :statut, NOW())', $params);
    }
}
