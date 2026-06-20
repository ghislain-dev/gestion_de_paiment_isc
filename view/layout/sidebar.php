<?php if (is_logged_in()): ?>
<div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>
<aside class="sidebar glass" id="sidebar" aria-label="Menu principal">
    <div class="brand">
        <img class="layout-logo sidebar-logo rounded-box" src="<?= e(url('uploads/isca/isc.jpg')) ?>" alt="Logo ISCA">
        <span>Frais Academiques</span>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link rounded-selector <?= active_link('dashboard') ?>" href="<?= e(url('index.php', ['module' => 'dashboard'])) ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link rounded-selector <?= active_link('etudiants') ?>" href="<?= e(url('index.php', ['module' => 'etudiants'])) ?>"><i class="bi bi-people"></i> Etudiants</a>
        <a class="nav-link rounded-selector <?= active_link('inscriptions') ?>" href="<?= e(url('index.php', ['module' => 'inscriptions'])) ?>"><i class="bi bi-journal-check"></i> Inscriptions</a>
        <a class="nav-link rounded-selector <?= active_link('reinscriptions') ?>" href="<?= e(url('index.php', ['module' => 'reinscriptions'])) ?>"><i class="bi bi-arrow-repeat"></i> Reinscription</a>
        <?php if (in_array(user_role(), ['Administrateur'], true)): ?>
            <div class="nav-title">Referentiels</div>
            <a class="nav-link rounded-selector <?= active_link('domaines') ?>" href="<?= e(url('index.php', ['module' => 'domaines'])) ?>"><i class="bi bi-diagram-3"></i> Domaines</a>
            <a class="nav-link rounded-selector <?= active_link('filieres') ?>" href="<?= e(url('index.php', ['module' => 'filieres'])) ?>"><i class="bi bi-layers"></i> Filieres</a>
            <a class="nav-link rounded-selector <?= active_link('promotions') ?>" href="<?= e(url('index.php', ['module' => 'promotions'])) ?>"><i class="bi bi-mortarboard"></i> Promotions</a>
            <a class="nav-link rounded-selector <?= active_link('utilisateurs') ?>" href="<?= e(url('index.php', ['module' => 'utilisateurs'])) ?>"><i class="bi bi-person-gear"></i> Utilisateurs</a>
        <?php endif; ?>
        <?php if (in_array(user_role(), ['Administrateur', 'Comptable', 'Appariteur'], true)): ?>
            <div class="nav-title">Finance</div>
            <a class="nav-link rounded-selector <?= active_link('frais') ?>" href="<?= e(url('index.php', ['module' => 'frais'])) ?>"><i class="bi bi-wallet2"></i> Frais</a>
        <?php endif; ?>
        <?php if (in_array(user_role(), ['Administrateur', 'Comptable'], true)): ?>
            <a class="nav-link rounded-selector <?= active_link('paiements') ?>" href="<?= e(url('index.php', ['module' => 'paiements'])) ?>"><i class="bi bi-credit-card"></i> Paiements</a>
            <a class="nav-link rounded-selector <?= active_link('recus') ?>" href="<?= e(url('index.php', ['module' => 'recus'])) ?>"><i class="bi bi-receipt"></i> Recus</a>
            <a class="nav-link rounded-selector <?= active_link('rapports') ?>" href="<?= e(url('index.php', ['module' => 'rapports'])) ?>"><i class="bi bi-bar-chart"></i> Rapports</a>
        <?php endif; ?>
        <a class="nav-link rounded-selector mt-3" href="<?= e(url('index.php', ['module' => 'auth', 'action' => 'logout'])) ?>"><i class="bi bi-box-arrow-right"></i> Deconnexion</a>
    </nav>
</aside>
<?php endif; ?>
