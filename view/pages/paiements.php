<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="module" value="paiements">
            <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche paiement">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a class="btn btn-primary" href="<?= e(url('index.php', ['module' => 'paiements', 'action' => 'create'])) ?>"><i class="bi bi-plus-lg"></i> Nouveau paiement</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Date</th><th>Etudiant</th><th>Frais</th><th>Promotion</th><th class="text-end">Montant</th><th class="text-end">Equivalent USD</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr>
                    <td><?= e($row['datePaiement']) ?></td>
                    <td><?= e($row['matricule'] . ' - ' . $row['nom'] . ' ' . $row['prenom']) ?></td>
                    <td><?= e($row['libelle']) ?></td>
                    <td><?= e($row['promotion']) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['montantPaye'], $row['devisePaiement'] ?? 'USD')) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['montantEquivalentUsd'] ?? $row['montantPaye'], 'USD')) ?></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'paiements', 'action' => 'show', 'id' => $row['idPaiement']])) ?>"><i class="bi bi-eye"></i></a>
                        <?php if ($row['idRecu']): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'recus', 'action' => 'print', 'id' => $row['idRecu']])) ?>"><i class="bi bi-printer"></i></a><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="7" class="text-center text-muted">Aucun paiement trouve.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'paiements', ['q' => $search]) ?>
</div>
