<?php
declare(strict_types=1);

final class PaiementsControleur extends BaseControleur
{
    public function indexAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $search = trim($_GET['q'] ?? '');
        $pagination = (new Paiement())->paginate($search, page_param());
        $this->render('paiements', compact('pagination', 'search'), 'Paiements');
    }

    public function createAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $model = new Paiement();
        $paiement = ['datePaiement' => date('Y-m-d')];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $idPaiement = $model->save($_POST);
                flash('success', 'Paiement enregistre et recu genere.');
                redirect('index.php', ['module' => 'paiements', 'action' => 'show', 'id' => $idPaiement]);
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
                $paiement = $_POST;
            }
        }
        $inscriptions = (new Inscription())->activeList();
        $frais = (new FraisAcademique())->activeList();
        $this->render('paiement_form', compact('paiement', 'inscriptions', 'frais'), 'Nouveau paiement');
    }

    public function showAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        $recu = (new Recu())->detailByPayment((int) ($_GET['id'] ?? 0));
        $this->render('paiement_show', compact('recu'), 'Detail paiement');
    }

    public function detailsAction(): void
    {
        require_role(['Administrateur', 'Comptable']);
        header('Content-Type: application/json; charset=utf-8');

        try {
            $details = (new Paiement())->paymentDetails((int) ($_GET['idInscription'] ?? 0), (int) ($_GET['idFrais'] ?? 0));
            echo json_encode(['success' => true, 'data' => $details]);
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}
