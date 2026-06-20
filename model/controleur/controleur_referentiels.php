<?php
declare(strict_types=1);

final class ReferentielsControleur extends BaseControleur
{
    private function model(): BaseModel
    {
        return match ($this->module) {
            'domaines' => new Domaine(),
            'filieres' => new Filiere(),
            'promotions' => new Promotion(),
            default => throw new RuntimeException('Referentiel invalide.'),
        };
    }

    public function indexAction(): void
    {
        require_role(['Administrateur']);
        $this->list();
    }

    public function editAction(): void
    {
        require_role(['Administrateur']);
        $item = $this->model()->find((int) ($_GET['id'] ?? 0));
        $this->list($item);
    }

    private function list(?array $item = null): void
    {
        $search = trim($_GET['q'] ?? '');
        $model = $this->model();
        $pagination = $model->paginate($search, page_param());
        $domaines = (new Domaine())->allActive('noms');
        $filieres = (new Filiere())->allActive('noms');
        $title = ucfirst($this->module);
        $this->render($this->module, compact('pagination', 'search', 'domaines', 'filieres', 'item'), $title);
    }

    public function saveAction(): void
    {
        require_role(['Administrateur']);
        verify_csrf();
        $idName = match ($this->module) {
            'domaines' => 'idDomaine',
            'filieres' => 'idFiliere',
            'promotions' => 'idPromotion',
            default => 'id',
        };
        $id = !empty($_POST[$idName]) ? (int) $_POST[$idName] : null;
        $this->model()->save($_POST, $id);
        flash('success', 'Enregistrement effectue.');
        $this->backToIndex();
    }

    public function deleteAction(): void
    {
        require_role(['Administrateur']);
        $this->model()->softDelete((int) ($_GET['id'] ?? 0));
        flash('success', 'Suppression effectuee.');
        $this->backToIndex();
    }
}
