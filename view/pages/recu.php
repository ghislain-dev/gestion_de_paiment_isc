<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="module" value="recus">
            <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Recherche recu">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a class="btn btn-outline-primary" href="<?= e(url('index.php', ['module' => 'recus', 'action' => 'scanner'])) ?>"><i class="bi bi-qr-code-scan"></i> Scanner</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Numero</th><th>Etudiant</th><th>Frais</th><th>Date</th><th class="text-end">Montant</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr>
                    <td><?= e($row['numeroRecu']) ?></td>
                    <td><?= e($row['matricule'] . ' - ' . $row['nom'] . ' ' . $row['prenom']) ?></td>
                    <td><?= e($row['libelle']) ?></td>
                    <td><?= e($row['dateRecu']) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($row['montantPaye'], $row['devisePaiement'] ?? 'USD')) ?></td>
                    <td class="actions"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'recus', 'action' => 'print', 'id' => $row['idRecu']])) ?>"><i class="bi bi-printer"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'recus', ['q' => $search]) ?>
</div>
