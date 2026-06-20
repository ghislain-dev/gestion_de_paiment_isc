<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="module" value="etudiants">
            <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche etudiant">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a class="btn btn-primary" href="<?= e(url('index.php', ['module' => 'etudiants', 'action' => 'create'])) ?>"><i class="bi bi-plus-lg"></i> Ajouter</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Matricule</th><th>Nom complet</th><th>Sexe</th><th>Telephone</th><th>Diplome Etat</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr>
                    <td><?= e($row['matricule'] ?: 'En attente') ?></td>
                    <td><?= e($row['nom'] . ' ' . $row['postnom'] . ' ' . $row['prenom']) ?></td>
                    <td><?= e($row['sexe']) ?></td>
                    <td><?= e($row['telephone']) ?></td>
                    <td><?= $row['pourcentage_diplome_etat'] !== null ? e($row['pourcentage_diplome_etat']) . ' %' : '' ?></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'etudiants', 'action' => 'show', 'id' => $row['idEtudiant']])) ?>"><i class="bi bi-eye"></i></a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'etudiants', 'action' => 'edit', 'id' => $row['idEtudiant']])) ?>"><i class="bi bi-pencil"></i></a>
                        <a class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cet etudiant ?" href="<?= e(url('index.php', ['module' => 'etudiants', 'action' => 'delete', 'id' => $row['idEtudiant']])) ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="6" class="text-center text-muted">Aucun etudiant trouve.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'etudiants', ['q' => $search]) ?>
</div>
