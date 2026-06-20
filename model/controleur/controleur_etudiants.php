<?php
declare(strict_types=1);

final class EtudiantsControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        $search = trim($_GET['q'] ?? '');
        $pagination = (new Etudiant())->paginate($search, page_param());
        $this->render('etudiants', compact('pagination', 'search'), 'Etudiants');
    }

    public function createAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        $this->form();
    }

    public function editAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        $this->form((int) ($_GET['id'] ?? 0));
    }

    public function showAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        $etudiant = (new Etudiant())->find((int) ($_GET['id'] ?? 0));
        if (!$etudiant) {
            throw new RuntimeException('Etudiant introuvable.');
        }
        $this->render('etudiant_show', compact('etudiant'), 'Detail etudiant');
    }

    private function form(?int $id = null): void
    {
        $model = new Etudiant();
        $etudiant = $id ? $model->find($id) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $model->save($_POST, $id, $_FILES);
                flash('success', 'Etudiant enregistre.');
                $this->backToIndex();
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
                $etudiant = $_POST;
                if ($id) {
                    $existing = $model->find($id);
                    $etudiant['photo'] = $existing['photo'] ?? Etudiant::DEFAULT_PHOTO;
                }
            }
        }
        $this->render('etudiant_form', compact('etudiant'), $id ? 'Modifier etudiant' : 'Ajouter etudiant');
    }

    public function deleteAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        (new Etudiant())->softDelete((int) ($_GET['id'] ?? 0));
        flash('success', 'Etudiant supprime.');
        $this->backToIndex();
    }
}
