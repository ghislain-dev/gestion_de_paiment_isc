<div class="row g-3">
    <div class="col-lg-4">
        <?php $item = $item ?? []; ?>
        <form class="page-card p-3" method="post" action="<?= e(url('index.php', ['module' => 'filieres', 'action' => 'save'])) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="idFiliere" value="<?= e($item['idFiliere'] ?? '') ?>">
            <h2 class="h5">Filiere</h2>
            <label class="form-label">Nom</label>
            <input class="form-control mb-3" name="noms" value="<?= e($item['noms'] ?? '') ?>" required>
            <label class="form-label">Domaine</label>
            <select class="form-select mb-3" name="idDomaine" required>
                <option value="">Selectionner</option>
                <?php foreach ($domaines as $d): ?><option value="<?= e($d['idDomaine']) ?>" <?= ((int)($item['idDomaine'] ?? 0) === (int)$d['idDomaine']) ? 'selected' : '' ?>><?= e($d['noms']) ?></option><?php endforeach; ?>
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
                <input type="hidden" name="module" value="filieres">
                <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
            <table class="table table-hover align-middle">
                <thead><tr><th>Nom</th><th>Domaine</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($pagination['data'] as $row): ?>
                    <tr>
                        <td><?= e($row['noms']) ?></td>
                        <td><?= e($row['domaine']) ?></td>
                        <td><?= e($row['statut']) ?></td>
                        <td class="actions">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'filieres', 'action' => 'edit', 'id' => $row['idFiliere']])) ?>"><i class="bi bi-pencil"></i></a>
                            <a class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette filiere ?" href="<?= e(url('index.php', ['module' => 'filieres', 'action' => 'delete', 'id' => $row['idFiliere']])) ?>"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?= pagination_links($pagination, 'filieres', ['q' => $search]) ?>
        </div>
    </div>
</div>
