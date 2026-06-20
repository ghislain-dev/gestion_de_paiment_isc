<div class="row g-3">
    <div class="col-lg-4">
        <?php $userEdit = $userEdit ?? []; ?>
        <form class="page-card p-3" method="post" action="<?= e(url('index.php', ['module' => 'utilisateurs', 'action' => 'save'])) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="idUtilisateur" value="<?= e($userEdit['idUtilisateur'] ?? '') ?>">
            <h2 class="h5">Utilisateur</h2>
            <label class="form-label">Nom</label>
            <input class="form-control mb-3" name="nom" value="<?= e($userEdit['nom'] ?? '') ?>" required>
            <label class="form-label">Prenom</label>
            <input class="form-control mb-3" name="prenom" value="<?= e($userEdit['prenom'] ?? '') ?>" required>
            <label class="form-label">Username</label>
            <input class="form-control mb-3" name="username" value="<?= e($userEdit['username'] ?? '') ?>" required>
            <label class="form-label">Mot de passe</label>
            <input class="form-control mb-3" type="password" name="motDePasse" <?= empty($userEdit) ? 'required' : '' ?>>
            <label class="form-label">Role</label>
            <select class="form-select mb-3" name="role">
                <?php foreach (['Administrateur', 'Appariteur', 'Comptable'] as $role): ?><option value="<?= e($role) ?>" <?= (($userEdit['role'] ?? '') === $role) ? 'selected' : '' ?>><?= e($role) ?></option><?php endforeach; ?>
            </select>
            <select class="form-select mb-3" name="statut">
                <?php foreach (['actif', 'inactif'] as $s): ?><option value="<?= e($s) ?>" <?= (($userEdit['statut'] ?? 'actif') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-primary w-100">Enregistrer</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="page-card p-3">
            <form class="d-flex gap-2 mb-3" method="get">
                <input type="hidden" name="module" value="utilisateurs">
                <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche utilisateur">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Nom</th><th>Username</th><th>Role</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pagination['data'] as $row): ?>
                        <tr>
                            <td><?= e($row['nom'] . ' ' . $row['prenom']) ?></td>
                            <td><?= e($row['username']) ?></td>
                            <td><?= e($row['role']) ?></td>
                            <td><?= e($row['statut']) ?></td>
                            <td class="actions">
                                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('index.php', ['module' => 'utilisateurs', 'action' => 'edit', 'id' => $row['idUtilisateur']])) ?>"><i class="bi bi-pencil"></i></a>
                                <a class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cet utilisateur ?" href="<?= e(url('index.php', ['module' => 'utilisateurs', 'action' => 'delete', 'id' => $row['idUtilisateur']])) ?>"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?= pagination_links($pagination, 'utilisateurs', ['q' => $search]) ?>
        </div>
    </div>
</div>
