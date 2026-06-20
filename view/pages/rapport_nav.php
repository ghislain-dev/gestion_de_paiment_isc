<?php $currentReportAction = $_GET['action'] ?? 'periode'; ?>
<div class="page-card p-2 mb-3 no-print">
    <div class="nav nav-pills gap-1">
        <a class="nav-link <?= $currentReportAction === 'periode' || $currentReportAction === 'index' ? 'active' : '' ?>" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => 'periode'])) ?>"><i class="bi bi-calendar-range"></i> Paiements par periode</a>
        <a class="nav-link <?= $currentReportAction === 'solvables' ? 'active' : '' ?>" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => 'solvables'])) ?>"><i class="bi bi-check-circle"></i> Solvables</a>
        <a class="nav-link <?= $currentReportAction === 'insolvables' ? 'active' : '' ?>" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => 'insolvables'])) ?>"><i class="bi bi-exclamation-circle"></i> Insolvables</a>
        <a class="nav-link <?= $currentReportAction === 'promotions' ? 'active' : '' ?>" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => 'promotions'])) ?>"><i class="bi bi-mortarboard"></i> Promotions</a>
    </div>
</div>
