<?php
declare(strict_types=1);

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?: Connexion::getConnection();
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        [$sql, $params] = $this->expandRepeatedPlaceholders($sql, $params);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        [$sql, $params] = $this->expandRepeatedPlaceholders($sql, $params);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    protected function fetchValue(string $sql, array $params = []): mixed
    {
        [$sql, $params] = $this->expandRepeatedPlaceholders($sql, $params);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    protected function execute(string $sql, array $params = []): bool
    {
        [$sql, $params] = $this->expandRepeatedPlaceholders($sql, $params);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    protected function insert(string $sql, array $params = []): int
    {
        $this->execute($sql, $params);
        return (int) $this->pdo->lastInsertId();
    }

    protected function paginateQuery(string $sql, string $countSql, array $params = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $total = (int) $this->fetchValue($countSql, $params);
        $offset = ($page - 1) * $perPage;

        [$pagedSql, $pagedParams] = $this->expandRepeatedPlaceholders($sql . ' LIMIT :limit OFFSET :offset', $params);
        $stmt = $this->pdo->prepare($pagedSql);
        foreach ($pagedParams as $key => $value) {
            $stmt->bindValue(':' . ltrim((string) $key, ':'), $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    private function expandRepeatedPlaceholders(string $sql, array $params): array
    {
        if ($params === []) {
            return [$sql, $params];
        }

        $normalized = [];
        foreach ($params as $key => $value) {
            $normalized[ltrim((string) $key, ':')] = $value;
        }

        $seen = [];
        $expandedParams = $normalized;
        $expandedSql = preg_replace_callback(
            '/(?<!:):([A-Za-z_][A-Za-z0-9_]*)/',
            static function (array $matches) use (&$seen, &$expandedParams, $normalized): string {
                $name = $matches[1];
                if (!array_key_exists($name, $normalized)) {
                    return $matches[0];
                }

                $index = $seen[$name] ?? 0;
                $seen[$name] = $index + 1;
                if ($index === 0) {
                    return ':' . $name;
                }

                $newName = $name . '__' . $index;
                while (array_key_exists($newName, $expandedParams)) {
                    $index++;
                    $newName = $name . '__' . $index;
                }
                $expandedParams[$newName] = $normalized[$name];

                return ':' . $newName;
            },
            $sql
        );

        return [$expandedSql ?? $sql, $expandedParams];
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id", ['id' => $id]);
    }

    public function softDelete(int $id): bool
    {
        return $this->execute("UPDATE {$this->table} SET statut = 'supprime' WHERE {$this->primaryKey} = :id", ['id' => $id]);
    }

    public function allActive(string $orderBy = 'noms'): array
    {
        return $this->fetchAll("SELECT * FROM {$this->table} WHERE statut = 'actif' ORDER BY {$orderBy}");
    }
}
