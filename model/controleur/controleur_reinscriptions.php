<?php
declare(strict_types=1);

final class ReinscriptionsControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);

        $filters = $this->filters();
        $model = new Reinscription();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                if (($_POST['operation'] ?? '') === 'mass') {
                    $result = $model->reEnrollBulk($_POST);
                    flash('success', $result['created'] . ' etudiant(s) reinscrit(s) sur ' . $result['eligible'] . ' eligible(s).');
                } else {
                    $model->reEnrollIndividual($_POST);
                    flash('success', 'Reinscription enregistree avec succes.');
                }
                redirect('index.php', [
                    'module' => 'reinscriptions',
                    'ancienneAnnee' => $_POST['ancienneAnneeAcademique'] ?? $filters['ancienneAnnee'],
                    'nouvelleAnnee' => $_POST['nouvelleAnneeAcademique'] ?? $filters['nouvelleAnnee'],
                    'idPromotion' => $_POST['idAnciennePromotion'] ?? $filters['idPromotion'],
                ]);
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
        }

        $pagination = $model->eligiblePreviousPaginated($filters, page_param());
        $eligibleList = $model->eligiblePreviousList($filters);
        $stats = $model->stats($filters['ancienneAnnee'], $filters['nouvelleAnnee'], $filters['idPromotion'] ? (int) $filters['idPromotion'] : null);
        $promotions = (new Promotion())->activeWithFiliere();
        $history = [];
        $selectedEtudiantId = (int) ($_GET['idEtudiant'] ?? 0);
        if ($selectedEtudiantId > 0) {
            $history = $model->studentHistory($selectedEtudiantId);
        }

        $this->render('reinscriptions', compact('filters', 'pagination', 'eligibleList', 'stats', 'promotions', 'history', 'selectedEtudiantId'), 'Reinscription');
    }

    private function filters(): array
    {
        return [
            'ancienneAnnee' => trim($_GET['ancienneAnnee'] ?? previous_academic_year()),
            'nouvelleAnnee' => trim($_GET['nouvelleAnnee'] ?? academic_year()),
            'idPromotion' => $_GET['idPromotion'] ?? '',
            'q' => trim($_GET['q'] ?? ''),
        ];
    }
}
