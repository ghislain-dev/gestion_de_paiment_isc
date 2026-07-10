<?php
declare(strict_types=1);

final class RapportsControleur extends BaseControleur
{
    public function indexAction(): void
    {
        $this->periodeAction();
    }

    public function periodeAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $filters = $this->paymentFilters();
        $model = new RapportFinancier();
        $summary = $model->paymentSummary($filters);
        $pagination = $model->paymentsByPeriod($filters, page_param());
        $promotions = (new Promotion())->activeWithFiliere();
        $frais = (new FraisAcademique())->activeList();
        $isPrint = ($_GET['print'] ?? '') === '1';

        $this->render('rapport_periode', compact('filters', 'summary', 'pagination', 'promotions', 'frais', 'isPrint'), 'Rapport des paiements par periode');
    }

    public function solvablesAction(): void
    {
        $this->solvency('solvable');
    }

    public function insolvablesAction(): void
    {
        $this->solvency('insolvable');
    }

    public function promotionsAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $filters = $this->promotionFilters();
        $model = new RapportFinancier();
        $pagination = $model->promotionsReport($filters, page_param());
        $summary = $model->promotionsSummary($filters);
        $promotions = (new Promotion())->activeWithFiliere();
        $filieres = (new Filiere())->activeList();
        $isPrint = ($_GET['print'] ?? '') === '1';

        $this->render('rapport_promotions', compact('filters', 'pagination', 'summary', 'promotions', 'filieres', 'isPrint'), 'Rapport des promotions');
    }

    private function solvency(string $status): void
    {
        require_role(['Administrateur', 'Comptable']);
        $filters = $this->solvencyFilters();
        $model = new RapportFinancier();
        $pagination = $model->solvencyReport($filters, $status, page_param());
        $summary = $model->solvencySummary($filters, $status);
        $promotions = (new Promotion())->activeWithFiliere();
        $isPrint = ($_GET['print'] ?? '') === '1';
        $view = $status === 'solvable' ? 'rapport_solvables' : 'rapport_insolvables';
        $title = $status === 'solvable' ? 'Rapport des etudiants solvables' : 'Rapport des etudiants insolvables';

        $this->render($view, compact('filters', 'pagination', 'summary', 'promotions', 'isPrint', 'status'), $title);
    }

    private function paymentFilters(): array
    {
        return [
            'dateDebut' => $this->validatedDate('dateDebut'),
            'dateFin' => $this->validatedDate('dateFin'),
            'idPromotion' => $this->validatedPositiveId('idPromotion', 'promotion'),
            'idFrais' => $this->validatedPositiveId('idFrais', 'frais'),
            'anneeAcademique' => $this->validatedAcademicYear(),
            'q' => $this->validatedSearch(),
        ];
    }

    private function solvencyFilters(): array
    {
        $rawThreshold = trim((string) ($_GET['seuilMontant'] ?? ''));
        if ($rawThreshold !== '' && !preg_match('/^\d+(?:\.\d{1,2})?$/', $rawThreshold)) {
            flash('error', 'Le seuil en montant doit etre un nombre positif ou nul.');
            $rawThreshold = '';
        }

        return [
            'anneeAcademique' => $this->validatedAcademicYear(),
            'idPromotion' => $this->validatedPositiveId('idPromotion', 'promotion'),
            'seuilMontant' => $rawThreshold === '' ? '' : number_format((float) $rawThreshold, 2, '.', ''),
            'q' => $this->validatedSearch(),
        ];
    }

    private function promotionFilters(): array
    {
        return [
            'anneeAcademique' => $this->validatedAcademicYear(),
            'idPromotion' => $this->validatedPositiveId('idPromotion', 'promotion'),
            'idFiliere' => $this->validatedPositiveId('idFiliere', 'filiere'),
            'q' => $this->validatedSearch(),
        ];
    }

    private function validatedPositiveId(string $key, string $label): string
    {
        $value = trim((string) ($_GET[$key] ?? ''));
        if ($value === '') {
            return '';
        }
        if (!ctype_digit($value) || (int) $value <= 0) {
            flash('error', 'Le filtre ' . $label . ' est invalide et a ete ignore.');
            return '';
        }

        return (string) (int) $value;
    }

    private function validatedAcademicYear(string $default = ''): string
    {
        $value = trim((string) ($_GET['anneeAcademique'] ?? $default));
        if ($value === '') {
            return '';
        }
        if (!preg_match('/^(\d{4})-(\d{4})$/', $value, $matches) || (int) $matches[2] !== (int) $matches[1] + 1) {
            flash('error', 'L annee academique est invalide et a ete ignoree. Format attendu : AAAA-AAAA.');
            return '';
        }

        return $value;
    }

    private function validatedDate(string $key, string $default = ''): string
    {
        $value = trim((string) ($_GET[$key] ?? $default));
        if ($value === '') {
            return '';
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            flash('error', 'Une date invalide a ete ignoree.');
            return '';
        }

        return $value;
    }

    private function validatedSearch(): string
    {
        $value = trim((string) ($_GET['q'] ?? ''));
        return trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value));
    }
}
