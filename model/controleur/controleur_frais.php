<?php
declare(strict_types=1);

final class FraisControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Comptable', 'Appariteur']);
        $search = trim($_GET['q'] ?? '');
        $pagination = (new FraisAcademique())->paginate($search, page_param());
        $this->render('frais_academiques', compact('pagination', 'search'), 'Frais academiques');
    }

    public function createAction(): void
    {
        require_role(['Administrateur']);
        $this->form();
    }

    public function editAction(): void
    {
        require_role(['Administrateur']);
        $this->form((int) ($_GET['id'] ?? 0));
    }

    private function form(?int $id = null): void
    {
        $model = new FraisAcademique();
        $frais = $id ? $model->find($id) : ['anneeAcademique' => academic_year(), 'statut' => 'actif'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $model->save($_POST, $id);
                flash('success', 'Frais enregistre.');
                $this->backToIndex();
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
                $frais = $_POST;
            }
        }
        $promotions = (new Promotion())->activeWithFiliere();
        $this->render('frais_form', compact('frais', 'promotions'), $id ? 'Modifier frais' : 'Fixer un frais');
    }

    public function deleteAction(): void
    {
        require_role(['Administrateur']);
        (new FraisAcademique())->softDelete((int) ($_GET['id'] ?? 0));
        flash('success', 'Frais supprime.');
        $this->backToIndex();
    }
}
