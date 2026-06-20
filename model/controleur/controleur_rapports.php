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
        $filters = $this->solvencyFilters();
        $model = new RapportFinancier();
        $pagination = $model->promotionsReport($filters, page_param());
        $summary = $model->promotionsSummary($filters);
        $promotions = (new Promotion())->activeWithFiliere();
        $isPrint = ($_GET['print'] ?? '') === '1';

        $this->render('rapport_promotions', compact('filters', 'pagination', 'summary', 'promotions', 'isPrint'), 'Rapport des promotions');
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
            'dateDebut' => $_GET['dateDebut'] ?? date('Y-m-01'),
            'dateFin' => $_GET['dateFin'] ?? date('Y-m-d'),
            'idPromotion' => $_GET['idPromotion'] ?? '',
            'idFrais' => $_GET['idFrais'] ?? '',
            'anneeAcademique' => $_GET['anneeAcademique'] ?? academic_year(),
            'q' => trim($_GET['q'] ?? ''),
        ];
    }

    private function solvencyFilters(): array
    {
        return [
            'anneeAcademique' => $_GET['anneeAcademique'] ?? academic_year(),
            'idPromotion' => $_GET['idPromotion'] ?? '',
            'seuilPaiement' => $_GET['seuilPaiement'] ?? '100',
            'q' => trim($_GET['q'] ?? ''),
        ];
    }
}
