<?php
declare(strict_types=1);

final class AuthControleur extends BaseControleur
{
    public function loginAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $user = (new Utilisateur())->authenticate(trim($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''));
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                flash('success', 'Connexion reussie.');
                redirect('index.php', ['module' => 'dashboard']);
            }
            flash('error', 'Identifiants incorrects.');
        }
        $this->render('login', [], 'Connexion');
    }

    public function logoutAction(): void
    {
        no_cache_headers();
        destroy_user_session();
        start_fresh_session();
        flash('success', 'Vous avez été déconnecté avec succès.');
        no_cache_headers();
        redirect('index.php');
    }
}
