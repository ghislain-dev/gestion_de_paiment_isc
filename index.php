<?php
declare(strict_types=1);
require_once __DIR__ . '/model/class/class_init.php';
require_once __DIR__ . '/model/controleur/controleur_base.php';
require_once __DIR__ . '/model/controleur/controleur_accueil.php';
require_once __DIR__ . '/model/controleur/controleur_auth.php';
require_once __DIR__ . '/model/controleur/controleur_dashboard.php';
require_once __DIR__ . '/model/controleur/controleur_etudiants.php';
require_once __DIR__ . '/model/controleur/controleur_inscriptions.php';
require_once __DIR__ . '/model/controleur/controleur_reinscriptions.php';
require_once __DIR__ . '/model/controleur/controleur_frais.php';
require_once __DIR__ . '/model/controleur/controleur_paiements.php';
require_once __DIR__ . '/model/controleur/controleur_recus.php';
require_once __DIR__ . '/model/controleur/controleur_rapports.php';
require_once __DIR__ . '/model/controleur/controleur_referentiels.php';
require_once __DIR__ . '/model/controleur/controleur_utilisateurs.php';

$module = $_GET['module'] ?? 'accueil';
$action = $_GET['action'] ?? 'index';

$routes = [
    'accueil' => AccueilControleur::class,
    'auth' => AuthControleur::class,
    'dashboard' => DashboardControleur::class,
    'etudiants' => EtudiantsControleur::class,
    'inscriptions' => InscriptionsControleur::class,
    'reinscriptions' => ReinscriptionsControleur::class,
    'frais' => FraisControleur::class,
    'paiements' => PaiementsControleur::class,
    'recus' => RecusControleur::class,
    'rapports' => RapportsControleur::class,
    'domaines' => ReferentielsControleur::class,
    'filieres' => ReferentielsControleur::class,
    'promotions' => ReferentielsControleur::class,
    'utilisateurs' => UtilisateursControleur::class,
];

try {
    if (!isset($routes[$module])) {
        throw new RuntimeException('Module introuvable.');
    }

    $controller = new $routes[$module]($module);
    $method = $action . 'Action';

    if (!method_exists($controller, $method)) {
        throw new RuntimeException('Action introuvable.');
    }

    $controller->{$method}();
} catch (Throwable $e) {
    http_response_code(500);
    $title = 'Erreur';
    include __DIR__ . '/view/layout/header.php';
    include __DIR__ . '/view/layout/sidebar.php';
    echo '<main class="content"><div class="alert alert-danger">Erreur: ' . e($e->getMessage()) . '</div></main>';
    include __DIR__ . '/view/layout/footer.php';
}
