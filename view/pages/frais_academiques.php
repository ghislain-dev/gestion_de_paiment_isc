<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="module" value="frais">
            <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche frais">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <?php if (user_role() === 'Administrateur'): ?>
            <a class="btn btn-primary" href="<?= e(url('index.php', ['module' => 'frais', 'action' => 'create'])) ?>"><i class="bi bi-plus-lg"></i> Fixer un frais</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Libelle</th><th>Promotion</th><th>Annee</th><th class="text-end">Montant</th><th>Devise</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr>
                    <td><?= e($row['libelle']) ?></td>
                    <td><?= e($row['promotion'] . (($row['filiere'] ?? '') !== '' ? ' (' . $row['filiere'] . ')' : '')) ?></td>
                    <td><?= e($row['anneeAcademique']) ?></td>
                    <td class="text-end"><?= e(FraisAcademique::amountWithDevise($row['montant'], $row['devise'] ?? 'FC')) ?></td>
                    <td><?= e($row['devise'] ?? 'FC') ?></td>
                    <td><?= e($row['statut']) ?></td>
                    <td class="actions">
                        <?php if (user_role() === 'Administrateur'): ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'frais', 'action' => 'edit', 'id' => $row['idFrais']])) ?>"><i class="bi bi-pencil"></i></a>
                            <a class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ce frais ?" href="<?= e(url('index.php', ['module' => 'frais', 'action' => 'delete', 'id' => $row['idFrais']])) ?>"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'frais', ['q' => $search]) ?>
</div>
