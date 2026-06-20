<?php
declare(strict_types=1);

final class InscriptionsControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        $search = trim($_GET['q'] ?? '');
        $pagination = (new Inscription())->paginate($search, page_param());
        $this->render('inscriptions', compact('pagination', 'search'), 'Inscriptions');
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

    public function eligibleStudentsAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        header('Content-Type: application/json; charset=utf-8');

        $annee = trim($_GET['anneeAcademique'] ?? '');
        $annee = $annee !== '' ? $annee : academic_year();
        $exceptId = (int) ($_GET['id'] ?? 0) ?: null;
        $etudiants = array_map(
            static fn(array $etudiant): array => [
                'id' => (int) $etudiant['idEtudiant'],
                'label' => Etudiant::labelWithMatricule($etudiant),
            ],
            (new Etudiant())->eligibleForInscription($annee, $exceptId)
        );

        echo json_encode(['data' => $etudiants], JSON_UNESCAPED_UNICODE);
    }

    private function form(?int $id = null): void
    {
        $model = new Inscription();
        $inscription = $id ? $model->find($id) : ['anneeAcademique' => academic_year(), 'dateInscription' => date('Y-m-d')];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $model->save($_POST, $id);
                $matricule = $model->lastMatricule();
                $message = 'Inscription enregistree.';
                if ($matricule) {
                    $message .= ' Matricule: ' . $matricule;
                }
                flash('success', $message);
                $this->backToIndex();
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
                $inscription = $_POST;
            }
        }
        $etudiants = (new Etudiant())->eligibleForInscription((string) ($inscription['anneeAcademique'] ?? academic_year()), $id);
        $promotions = (new Promotion())->activeWithFiliere();
        $this->render('inscription_form', compact('inscription', 'etudiants', 'promotions'), $id ? 'Modifier inscription' : 'Nouvelle inscription');
    }

    public function deleteAction(): void
    {
        require_role(['Administrateur', 'Appariteur']);
        (new Inscription())->cancel((int) ($_GET['id'] ?? 0));
        flash('success', 'Inscription annulee.');
        $this->backToIndex();
    }
}
