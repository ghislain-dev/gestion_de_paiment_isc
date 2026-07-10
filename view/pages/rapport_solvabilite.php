<?php
include __DIR__ . '/rapport_nav.php';
$isSolvable = ($status ?? 'solvable') === 'solvable';
$action = $isSolvable ? 'solvables' : 'insolvables';
$label = $isSolvable ? 'Solvable' : 'Insolvable';
$printParams = [
    'module' => 'rapports',
    'action' => $action,
    'anneeAcademique' => $filters['anneeAcademique'],
    'idPromotion' => $filters['idPromotion'],
    'seuilMontant' => $filters['seuilMontant'],
    'q' => $filters['q'],
    'print' => '1',
];
?>
<?php if ($isPrint): ?><div data-auto-print></div><?php endif; ?>
<form class="page-card p-3 mb-3 no-print report-filter-form" method="get" action="index.php">
    <input type="hidden" name="module" value="rapports">
    <input type="hidden" name="action" value="<?= e($action) ?>">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label" for="anneeAcademique">Année académique</label>
            <select class="form-select" id="anneeAcademique" name="anneeAcademique">
                <option value="">Toutes</option>
                <?php foreach (academic_years(2022, $filters['anneeAcademique']) as $academicYear): ?>
                    <option value="<?= e($academicYear) ?>" <?= $filters['anneeAcademique'] === $academicYear ? 'selected' : '' ?>><?= e($academicYear) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Promotion</label>
            <select class="form-select" name="idPromotion">
                <option value="">Toutes</option>
                <?php foreach ($promotions as $promotion): ?>
                    <option value="<?= e($promotion['idPromotion']) ?>" <?= ((string) $filters['idPromotion'] === (string) $promotion['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($promotion)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="seuilMontant">Seuil du solde (USD)</label>
            <input class="form-control" id="seuilMontant" type="number" min="0" step="0.01" inputmode="decimal" name="seuilMontant" value="<?= e($filters['seuilMontant']) ?>" placeholder="0.00" data-nonnegative-decimal>
        </div>
        <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input class="form-control" name="q" value="<?= e($filters['q']) ?>" placeholder="Matricule, nom, promotion">
        </div>
        <div class="col-md-2 d-grid gap-2">
            <button class="btn btn-report-filter w-100" type="submit"><i class="bi bi-funnel"></i> Filtrer</button>
            <a class="btn btn-outline-danger w-100" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => $action])) ?>"><i class="bi bi-arrow-counterclockwise"></i> Réinitialiser</a>
        </div>
    </div>
</form>

<div class="print-header">
    <h1>Rapport des etudiants <?= e(strtolower($label)) ?>s</h1>
    <p><?= $filters['anneeAcademique'] !== '' ? 'Annee ' . e($filters['anneeAcademique']) : 'Toutes les annees' ?><?= $filters['seuilMontant'] !== '' ? ' / Seuil du solde ' . e(amount_with_devise($filters['seuilMontant'], 'USD')) : '' ?></p>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Etudiants</div><div class="h4 mb-0"><?= e($summary['totalEtudiants']) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Total a payer</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['totalAttendu'], 'USD')) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Montant paye</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['montantPaye'], 'USD')) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted"><?= $isSolvable ? 'Solde' : 'Solde restant' ?></div><div class="h4 mb-0"><?= e(amount_with_devise($summary['solde'], 'USD')) ?></div></div></div>
</div>

<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Etudiants <?= e(strtolower($label)) ?>s</h2>
        <div class="d-flex gap-2 no-print">
            <input class="form-control form-control-sm" data-table-search="solvency-table" placeholder="Recherche dynamique">
            <button class="btn btn-report-print btn-sm" onclick="window.print()" type="button"><i class="bi bi-printer"></i> Imprimer</button>
            <a class="btn btn-outline-primary btn-sm" target="_blank" href="<?= e(url('index.php', $printParams)) ?>"><i class="bi bi-filetype-pdf"></i> Export PDF</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="solvency-table">
            <thead><tr><th>Matricule</th><th>Nom complet</th><th>Promotion</th><th class="text-end">Total a payer</th><th class="text-end">Montant paye</th><th class="text-end"><?= $isSolvable ? 'Solde' : 'Solde restant' ?></th><th>Statut</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr data-searchable-row>
                    <td><?= e($row['matricule'] ?: '-') ?></td>
                    <td><?= e(trim($row['nom'] . ' ' . $row['postnom'] . ' ' . $row['prenom'])) ?></td>
                    <td><?= e($row['promotion'] . ' (' . $row['filiere'] . ')') ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['totalAttendu'], 'USD')) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['montantPaye'], 'USD')) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['solde'], 'USD')) ?></td>
                    <td><span class="badge <?= $isSolvable ? 'text-bg-success' : 'text-bg-danger' ?>"><?= e($label) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="7" class="text-center text-muted">Aucun etudiant trouve.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'rapports', [
        'action' => $action,
        'anneeAcademique' => $filters['anneeAcademique'],
        'idPromotion' => $filters['idPromotion'],
        'seuilMontant' => $filters['seuilMontant'],
        'q' => $filters['q'],
    ]) ?>
</div>
