<?php
declare(strict_types=1);

final class UtilisateursControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur']);
        $this->list();
    }

    public function editAction(): void
    {
        require_role(['Administrateur']);
        $userEdit = (new Utilisateur())->find((int) ($_GET['id'] ?? 0));
        $this->list($userEdit);
    }

    private function list(?array $userEdit = null): void
    {
        $search = trim($_GET['q'] ?? '');
        $pagination = (new Utilisateur())->paginate($search, page_param());
        $this->render('utilisateurs', compact('pagination', 'search', 'userEdit'), 'Utilisateurs');
    }

    public function saveAction(): void
    {
        require_role(['Administrateur']);
        verify_csrf();
        (new Utilisateur())->save($_POST, !empty($_POST['idUtilisateur']) ? (int) $_POST['idUtilisateur'] : null);
        flash('success', 'Utilisateur enregistre.');
        $this->backToIndex();
    }

    public function deleteAction(): void
    {
        require_role(['Administrateur']);
        (new Utilisateur())->softDelete((int) ($_GET['id'] ?? 0));
        flash('success', 'Utilisateur supprime.');
        $this->backToIndex();
    }
}
