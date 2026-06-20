<form class="page-card p-3 mb-3 no-print" method="get">
    <input type="hidden" name="module" value="rapports">
    <div class="row g-3 align-items-end">
        <div class="col-md-2"><label class="form-label">Debut</label><input class="form-control" type="date" name="dateDebut" value="<?= e($filters['dateDebut']) ?>"></div>
        <div class="col-md-2"><label class="form-label">Fin</label><input class="form-control" type="date" name="dateFin" value="<?= e($filters['dateFin']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Promotion</label><select class="form-select" name="idPromotion"><option value="">Toutes</option><?php foreach ($promotions as $p): ?><option value="<?= e($p['idPromotion']) ?>" <?= ((string)$filters['idPromotion'] === (string)$p['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($p)) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Frais</label><select class="form-select" name="idFrais"><option value="">Tous</option><?php foreach ($frais as $f): ?><option value="<?= e($f['idFrais']) ?>" <?= ((string)$filters['idFrais'] === (string)$f['idFrais']) ? 'selected' : '' ?>><?= e($f['libelle']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filtrer</button></div>
    </div>
</form>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="stat-card"><div class="text-muted">Total encaisse</div><div class="h4 mb-0"><?= e(amount_with_devise($summary['totalEncaisse'], 'USD')) ?></div></div></div>
    <div class="col-md-6"><div class="stat-card"><div class="text-muted">Nombre de paiements</div><div class="h4 mb-0"><?= e($summary['nombrePaiements']) ?></div></div></div>
</div>
<div class="page-card p-3">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="h5 mb-0">Paiements filtres</h2>
        <button class="btn btn-outline-secondary btn-sm no-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Date</th><th>Etudiant</th><th>Promotion</th><th>Frais</th><th class="text-end">Montant</th><th class="text-end">Equivalent USD</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= e($p['datePaiement']) ?></td>
                    <td><?= e($p['matricule'] . ' - ' . $p['nom'] . ' ' . $p['prenom']) ?></td>
                    <td><?= e($p['promotion']) ?></td>
                    <td><?= e($p['libelle']) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($p['montantPaye'], $p['devisePaiement'] ?? 'USD')) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($p['montantEquivalentUsd'] ?? $p['montantPaye'], 'USD')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
