<?php if (!$recu): ?>
    <div class="alert alert-warning">Paiement introuvable.</div>
<?php else: ?>
    <div class="page-card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Paiement <?= e($recu['numeroRecu']) ?></h2>
            <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'recus', 'action' => 'print', 'id' => $recu['idRecu']])) ?>"><i class="bi bi-printer"></i> Imprimer</a>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Etudiant</dt><dd class="col-sm-9"><?= e($recu['matricule'] . ' - ' . $recu['nom'] . ' ' . $recu['postnom'] . ' ' . $recu['prenom']) ?></dd>
            <dt class="col-sm-3">Promotion</dt><dd class="col-sm-9"><?= e($recu['promotion']) ?></dd>
            <dt class="col-sm-3">Frais</dt><dd class="col-sm-9"><?= e($recu['libelle']) ?></dd>
            <dt class="col-sm-3">Montant paye</dt><dd class="col-sm-9"><?= e(amount_with_devise($recu['montantPaye'], $recu['devisePaiement'] ?? 'USD')) ?></dd>
            <dt class="col-sm-3">Taux de change</dt><dd class="col-sm-9"><?= e(number_format((float) ($recu['tauxChange'] ?? 1), 4, ',', ' ')) ?></dd>
            <dt class="col-sm-3">Equivalent USD</dt><dd class="col-sm-9"><?= e(amount_with_devise($recu['montantEquivalentUsd'] ?? $recu['montantPaye'], 'USD')) ?></dd>
            <dt class="col-sm-3">Date</dt><dd class="col-sm-9"><?= e($recu['datePaiement']) ?></dd>
        </dl>
    </div>
<?php endif; ?>
