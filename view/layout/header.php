<?php $title = $title ?? 'Gestion des paiements'; ?>
<!doctype html>
<html lang="fr" data-theme="corporate">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            corePlugins: { preflight: false },
            theme: { extend: {} }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.24/dist/full.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/app.css')) ?>" rel="stylesheet">
</head>
<body>
<?php if (is_logged_in()): ?>
<header class="topbar navbar glass">
    <button class="btn btn-outline-secondary rounded-field block md:hidden" id="sidebarToggle" type="button" aria-controls="sidebar" aria-expanded="false">
        <i class="bi bi-list"></i>
    </button>
    <img class="layout-logo topbar-logo rounded-box hidden md:block" src="<?= e(url('uploads/isca/isc.jpg')) ?>" alt="Logo ISCA">
    <div class="topbar-title hidden md:block">
        <strong><?= e($title) ?></strong>
        <div class="text-muted small">Gestion des frais academiques</div>
    </div>
    <div class="topbar-user ms-auto text-end">
        <div class="fw-semibold truncate max-w-[52vw] md:max-w-none"><?= e((current_user()['nom'] ?? '') . ' ' . (current_user()['prenom'] ?? '')) ?></div>
        <div class="badge bg-primary text-primary-content rounded-selector hidden md:inline-flex"><?= e(current_user()['role'] ?? '') ?></div>
    </div>
</header>
<?php endif; ?>
