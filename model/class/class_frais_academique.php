<?php
declare(strict_types=1);

final class FraisAcademique extends BaseModel
{
    protected string $table = 'fraisAcademique';
    protected string $primaryKey = 'idFrais';
    private const DEVISES = ['FC', 'USD'];
    private const INSCRIPTION_FRAIS_LABELS = ["Frais d'inscription", "Frais d’inscription"];

    public function paginate(string $search, int $page): array
    {
        $where = "WHERE fa.statut <> 'supprime'";
        $params = [];
        self::appendAppariteurRestriction($where, $params);
        if ($search !== '') {
            $where .= ' AND (fa.libelle LIKE :q OR fa.anneeAcademique LIKE :q OR fa.devise LIKE :q OR p.nom LIKE :q)';
            $params['q'] = "%{$search}%";
        }
        return $this->paginateQuery(
            "SELECT fa.*, p.nom AS promotion, f.noms AS filiere
             FROM fraisAcademique fa
             JOIN promotion p ON p.idPromotion = fa.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where} ORDER BY fa.idFrais DESC",
            "SELECT COUNT(*)
             FROM fraisAcademique fa
             JOIN promotion p ON p.idPromotion = fa.idPromotion
             JOIN filiere f ON f.idFiliere = p.idFiliere
             {$where}",
            $params,
            $page
        );
    }

    public function activeList(?int $idPromotion = null, ?string $annee = null): array
    {
        $where = "WHERE fa.statut = 'actif'";
        $params = [];
        self::appendAppariteurRestriction($where, $params);
        if ($idPromotion) {
            $where .= ' AND fa.idPromotion = :idPromotion';
            $params['idPromotion'] = $idPromotion;
        }
        if ($annee) {
            $where .= ' AND fa.anneeAcademique = :annee';
            $params['annee'] = $annee;
        }
        return $this->fetchAll("SELECT fa.*, p.nom AS promotion FROM fraisAcademique fa JOIN promotion p ON p.idPromotion=fa.idPromotion {$where} ORDER BY fa.libelle", $params);
    }

    public static function devises(): array
    {
        return self::DEVISES;
    }

    public static function appendAppariteurRestriction(string &$where, array &$params, string $alias = 'fa', string $prefix = 'appariteurFrais'): void
    {
        if (user_role() !== 'Appariteur') {
            return;
        }

        self::appendInscriptionFeeRestriction($where, $params, $alias, $prefix);
    }

    public static function appendInscriptionFeeRestriction(string &$where, array &$params, string $alias = 'fa', string $prefix = 'fraisInscription'): void
    {
        $where .= " AND {$alias}.libelle IN (:{$prefix}Libelle, :{$prefix}LibelleAlt)";
        $params[$prefix . 'Libelle'] = self::INSCRIPTION_FRAIS_LABELS[0];
        $params[$prefix . 'LibelleAlt'] = self::INSCRIPTION_FRAIS_LABELS[1];
    }

    public static function amountWithDevise(mixed $amount, ?string $devise): string
    {
        $devise = in_array($devise, self::DEVISES, true) ? $devise : 'FC';
        return number_format((float) $amount, 2, ',', ' ') . ' ' . $devise;
    }

    public function save(array $data, ?int $id = null): int
    {
        $params = [
            'idPromotion' => (int) ($data['idPromotion'] ?? 0),
            'libelle' => trim($data['libelle'] ?? ''),
            'montant' => (float) ($data['montant'] ?? 0),
            'devise' => $this->validateDevise($data['devise'] ?? 'FC'),
            'anneeAcademique' => trim($data['anneeAcademique'] ?? academic_year()),
            'statut' => $data['statut'] ?? 'actif',
        ];
        if ($id) {
            $params['id'] = $id;
            $this->execute('UPDATE fraisAcademique SET idPromotion=:idPromotion, libelle=:libelle, montant=:montant, devise=:devise, anneeAcademique=:anneeAcademique, statut=:statut WHERE idFrais=:id', $params);
            return $id;
        }
        return $this->insert('INSERT INTO fraisAcademique(idPromotion, libelle, montant, devise, anneeAcademique, statut, created_at) VALUES(:idPromotion, :libelle, :montant, :devise, :anneeAcademique, :statut, NOW())', $params);
    }

    private function validateDevise(mixed $value): string
    {
        $devise = strtoupper(trim((string) $value));
        if (!in_array($devise, self::DEVISES, true)) {
            throw new InvalidArgumentException('La devise doit etre FC ou USD.');
        }
        return $devise;
    }
}
