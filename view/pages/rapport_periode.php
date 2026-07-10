<?php
include __DIR__ . '/rapport_nav.php';
$printParams = [
    'module' => 'rapports',
    'action' => 'periode',
    'dateDebut' => $filters['dateDebut'],
    'dateFin' => $filters['dateFin'],
    'anneeAcademique' => $filters['anneeAcademique'],
    'idPromotion' => $filters['idPromotion'],
    'idFrais' => $filters['idFrais'],
    'q' => $filters['q'],
    'print' => '1',
];
?>
<?php if ($isPrint): ?><div data-auto-print></div><?php endif; ?>
<form class="page-card p-3 mb-3 no-print report-filter-form" method="get" action="index.php">
    <input type="hidden" name="module" value="rapports">
    <input type="hidden" name="action" value="periode">
    <div class="row g-3 align-items-end">
        <div class="col-md-2"><label class="form-label">Debut</label><input class="form-control" type="date" name="dateDebut" value="<?= e($filters['dateDebut']) ?>"></div>
        <div class="col-md-2"><label class="form-label">Fin</label><input class="form-control" type="date" name="dateFin" value="<?= e($filters['dateFin']) ?>"></div>
        <div class="col-md-2">
            <label class="form-label" for="anneeAcademique">Année académique</label>
            <select class="form-select" id="anneeAcademique" name="anneeAcademique">
                <option value="">Toutes</option>
                <?php foreach (academic_years(2022, $filters['anneeAcademique']) as $academicYear): ?>
                    <option value="<?= e($academicYear) ?>" <?= $filters['anneeAcademique'] === $academicYear ? 'selected' : '' ?>><?= e($academicYear) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><label class="form-label">Promotion</label><select class="form-select" name="idPromotion"><option value="">Toutes</option><?php foreach ($promotions as $p): ?><option value="<?= e($p['idPromotion']) ?>" <?= ((string)$filters['idPromotion'] === (string)$p['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($p)) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label">Frais</label><select class="form-select" name="idFrais"><option value="">Tous</option><?php foreach ($frais as $f): ?><option value="<?= e($f['idFrais']) ?>" <?= ((string)$filters['idFrais'] === (string)$f['idFrais']) ? 'selected' : '' ?>><?= e($f['libelle']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2 d-grid gap-2">
            <button class="btn btn-report-filter w-100" type="submit"><i class="bi bi-funnel"></i> Filtrer</button>
            <a class="btn btn-outline-danger w-100" href="<?= e(url('index.php', ['module' => 'rapports', 'action' => 'periode'])) ?>"><i class="bi bi-arrow-counterclockwise"></i> Réinitialiser</a>
        </div>
        <div class="col-md-4"><input class="form-control" name="q" value="<?= e($filters['q']) ?>" placeholder="Recherche etudiant, frais, promotion"></div>
    </div>
</form>

<div class="print-header">
    <h1>Rapport des paiements par periode</h1>
    <p><?= $filters['dateDebut'] !== '' ? 'Du ' . e($filters['dateDebut']) : 'Depuis le debut' ?><?= $filters['dateFin'] !== '' ? ' au ' . e($filters['dateFin']) : '' ?><?= $filters['anneeAcademique'] ? ' / Annee ' . e($filters['anneeAcademique']) : '' ?></p>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Nombre de paiements</div><div class="h4 mb-0"><?= e($summary['nombrePaiements']) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Encaisse USD</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['totalUsd'], 'USD')) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Encaisse FC</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['totalFc'], 'CDF')) ?></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="text-muted">Equivalent USD</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['totalEncaisse'], 'USD')) ?></div></div></div>
</div>

<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Liste detaillee des paiements</h2>
        <div class="d-flex gap-2 no-print">
            <input class="form-control form-control-sm" data-table-search="payments-period-table" placeholder="Recherche dynamique">
            <button class="btn btn-report-print btn-sm" onclick="window.print()" type="button"><i class="bi bi-printer"></i> Imprimer</button>
            <a class="btn btn-outline-primary btn-sm" target="_blank" href="<?= e(url('index.php', $printParams)) ?>"><i class="bi bi-filetype-pdf"></i> Export PDF</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="payments-period-table">
            <thead><tr><th>Date</th><th>Etudiant</th><th>Promotion</th><th>Frais paye</th><th class="text-end">Montant</th><th>Devise</th><th class="text-end">Equivalent USD</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $p): ?>
                <tr data-searchable-row>
                    <td><?= e($p['datePaiement']) ?></td>
                    <td><?= e(($p['matricule'] ?: '-') . ' - ' . trim($p['nom'] . ' ' . $p['postnom'] . ' ' . $p['prenom'])) ?></td>
                    <td><?= e($p['promotion']) ?></td>
                    <td><?= e($p['libelle']) ?></td>
                    <td class="text-end"><?= e(number_format((float) $p['montantPaye'], 2, ',', ' ')) ?></td>
                    <td><?= e(devise_label($p['devisePaiement'] ?? 'USD')) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($p['montantEquivalentUsd'] ?? $p['montantPaye'], 'USD')) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="7" class="text-center text-muted">Aucun paiement trouve.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'rapports', [
        'action' => 'periode',
        'dateDebut' => $filters['dateDebut'],
        'dateFin' => $filters['dateFin'],
        'idPromotion' => $filters['idPromotion'],
        'idFrais' => $filters['idFrais'],
        'anneeAcademique' => $filters['anneeAcademique'],
        'q' => $filters['q'],
    ]) ?>
</div>
