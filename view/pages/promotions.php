<div class="row g-3">
    <div class="col-lg-4">
        <?php $item = $item ?? []; ?>
        <form class="page-card p-3" method="post" action="<?= e(url('index.php', ['module' => 'promotions', 'action' => 'save'])) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="idPromotion" value="<?= e($item['idPromotion'] ?? '') ?>">
            <h2 class="h5">Promotion</h2>
            <label class="form-label">Nom</label>
            <input class="form-control mb-3" name="nom" value="<?= e($item['nom'] ?? '') ?>" required>
            <label class="form-label">Filiere</label>
            <select class="form-select mb-3" name="idFiliere" required>
                <option value="">Selectionner</option>
                <?php foreach ($filieres as $f): ?><option value="<?= e($f['idFiliere']) ?>" <?= ((int)($item['idFiliere'] ?? 0) === (int)$f['idFiliere']) ? 'selected' : '' ?>><?= e($f['noms']) ?></option><?php endforeach; ?>
            </select>
            <select class="form-select mb-3" name="statut">
                <?php foreach (['actif', 'inactif'] as $s): ?><option value="<?= e($s) ?>" <?= (($item['statut'] ?? 'actif') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-primary w-100">Enregistrer</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="page-card p-3">
            <form class="d-flex gap-2 mb-3" method="get">
                <input type="hidden" name="module" value="promotions">
                <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
            <table class="table table-hover align-middle">
                <thead><tr><th>Promotion</th><th>Filiere</th><th>Domaine</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($pagination['data'] as $row): ?>
                    <tr>
                        <td><?= e($row['nom']) ?></td>
                        <td><?= e($row['filiere']) ?></td>
                        <td><?= e($row['domaine']) ?></td>
                        <td class="actions">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'promotions', 'action' => 'edit', 'id' => $row['idPromotion']])) ?>"><i class="bi bi-pencil"></i></a>
                            <a class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette promotion ?" href="<?= e(url('index.php', ['module' => 'promotions', 'action' => 'delete', 'id' => $row['idPromotion']])) ?>"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?= pagination_links($pagination, 'promotions', ['q' => $search]) ?>
        </div>
    </div>
</div>
