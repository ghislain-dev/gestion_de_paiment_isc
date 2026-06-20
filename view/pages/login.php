<div class="login-shell">
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="stat-icon mx-auto mb-3"><i class="bi bi-shield-lock"></i></div>
            <h1 class="h4 mb-1">Connexion</h1>
            <p class="text-muted mb-0">Gestion des paiements des frais academiques</p>
        </div>
        <?php foreach (['success' => 'success', 'error' => 'danger'] as $type => $class): ?>
            <?php if ($message = flash($type)): ?>
                <div class="alert alert-<?= e($class) ?>"><?= e($message) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nom d'utilisateur</label>
                <input class="form-control" name="username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
        </form>
    </div>
</div>
