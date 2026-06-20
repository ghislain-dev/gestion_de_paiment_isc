<?php
$systemUrl = is_logged_in()
    ? url('index.php', ['module' => 'dashboard'])
    : url('index.php', ['module' => 'auth', 'action' => 'login']);
$domains = [
    [
        'name' => 'Génie des matériaux',
        'field' => 'Chimie agroalimentaire',
        'icon' => 'bi-box-seam',
    ],
    [
        'name' => 'Génie civil',
        'field' => 'Génie minier',
        'icon' => 'bi-building',
    ],
    [
        'name' => "Chimie d’environnement",
        'field' => "Chimie et gestion d’environnement",
        'icon' => 'bi-droplet',
    ],
];
?>
<div class="home-page">
    <nav class="navbar home-navbar glass">
        <div class="home-brand">
            <img class="layout-logo home-nav-logo rounded-box" src="<?= e(url('uploads/isca/isc.jpg')) ?>" alt="Logo ISCA">
            <span>ISCA</span>
        </div>
        <div class="home-navbar-actions">
            <a class="btn btn-ghost rounded-field" href="<?= e(url('index.php', ['module' => 'auth', 'action' => 'login'])) ?>">Se connecter</a>
            <a class="btn btn-primary rounded-field" href="<?= e($systemUrl) ?>">Accéder au système</a>
        </div>
    </nav>

    <?php foreach (['success' => 'success', 'error' => 'danger'] as $type => $class): ?>
        <?php if ($message = flash($type)): ?>
            <div class="home-flash alert alert-<?= e($class) ?> rounded-box" role="alert">
                <?= e($message) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <section class="hero min-h-[calc(100vh-76px)] home-hero">
        <div class="hero-content home-hero-content">
            <div class="home-hero-copy">
                <img class="home-hero-logo rounded-box" src="<?= e(url('uploads/isca/isc.jpg')) ?>" alt="Logo ISCA">
                <div class="badge badge-primary rounded-selector mb-4">Gestion academique</div>
                <h1>INSTITUT SUPÉRIEUR DE CHIMIE APPLIQUÉE</h1>
                <p>Gestion des paiements académiques</p>
                <div class="home-hero-actions">
                    <a class="btn btn-primary btn-lg rounded-field" href="<?= e(url('index.php', ['module' => 'auth', 'action' => 'login'])) ?>">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </a>
                    <a class="btn btn-outline btn-lg rounded-field" href="<?= e($systemUrl) ?>">
                        <i class="bi bi-speedometer2"></i> Accéder au système
                    </a>
                </div>
            </div>

            <div class="home-hero-panel card rounded-box glass">
                <div class="card-body">
                    <div class="stats home-stats">
                        <div class="stat">
                            <div class="stat-title">Domaines</div>
                            <div class="stat-value">3</div>
                        </div>
                        <div class="stat">
                            <div class="stat-title">Filieres</div>
                            <div class="stat-value">3</div>
                        </div>
                    </div>
                    <div class="home-system-card">
                        <span class="stat-icon bg-primary text-primary-content rounded-box"><i class="bi bi-receipt"></i></span>
                        <div>
                            <strong>Suivi des frais académiques</strong>
                            <span>Paiements, reçus, rapports et vérification QR Code.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="home-main">
        <div class="home-section-heading">
            <span class="badge badge-outline rounded-selector">Domaines et filieres</span>
            <h2>Organisation académique</h2>
        </div>

        <div class="home-domain-grid">
            <?php foreach ($domains as $index => $domain): ?>
                <article class="card home-domain-card rounded-box">
                    <div class="card-body">
                        <div class="home-domain-icon bg-primary text-primary-content rounded-box">
                            <i class="bi <?= e($domain['icon']) ?>"></i>
                        </div>
                        <div class="home-domain-number"><?= e($index + 1) ?></div>
                        <h3 class="card-title"><?= e($domain['name']) ?></h3>
                        <p><?= e($domain['field']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="footer home-footer">
        <aside>
            <strong>INSTITUT SUPÉRIEUR DE CHIMIE APPLIQUÉE</strong>
            <span>Gestion des paiements académiques</span>
        </aside>
        <nav>
            <a class="btn btn-sm btn-primary rounded-field" href="<?= e($systemUrl) ?>">Accéder au système</a>
        </nav>
    </footer>
</div>
