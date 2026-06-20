<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="module" value="inscriptions">
            <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche inscription">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a class="btn btn-primary" href="<?= e(url('index.php', ['module' => 'inscriptions', 'action' => 'create'])) ?>"><i class="bi bi-plus-lg"></i> Inscrire</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Etudiant</th><th>Promotion</th><th>Annee</th><th>Date</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr>
                    <td><?= e(trim((string) ($row['matricule'] ?? '')) !== '' ? Etudiant::labelWithMatricule($row) : 'Sans matricule - ' . trim($row['nom'] . ' ' . $row['postnom'] . ' ' . $row['prenom'])) ?></td>
                    <td><?= e($row['promotion'] . (($row['filiere'] ?? '') !== '' ? ' (' . $row['filiere'] . ')' : '')) ?></td>
                    <td><?= e($row['anneeAcademique']) ?></td>
                    <td><?= e($row['dateInscription']) ?></td>
                    <td><span class="badge text-bg-success"><?= e($row['statutInscription']) ?></span></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'inscriptions', 'action' => 'edit', 'id' => $row['idInscription']])) ?>"><i class="bi bi-pencil"></i></a>
                        <a class="btn btn-sm btn-outline-danger" data-confirm="Annuler cette inscription ?" href="<?= e(url('index.php', ['module' => 'inscriptions', 'action' => 'delete', 'id' => $row['idInscription']])) ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="6" class="text-center text-muted">Aucune inscription trouvee.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'inscriptions', ['q' => $search]) ?>
</div>
