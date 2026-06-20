<div class="dashboard-stats row g-3 mb-4">
    <?php
    $cards = [
        ['Etudiants', $stats['totalEtudiants'], 'bi-people'],
        ['Inscriptions', $stats['totalInscrits'], 'bi-journal-check'],
        ['Frais fixes', money($stats['totalFrais']), 'bi-wallet2'],
        ['Paiements', $stats['totalPaiements'], 'bi-credit-card'],
        ['Encaisse', amount_with_devise($stats['totalEncaisse'], 'USD'), 'bi-cash-stack'],
        ['Reste a payer', amount_with_devise($stats['totalReste'], 'USD'), 'bi-hourglass-split'],
    ];
    ?>
    <?php foreach ($cards as $card): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stats stat-card card rounded-box glass">
                <div class="stat">
                    <div class="stat-figure">
                        <span class="stat-icon bg-primary text-primary-content rounded-box"><i class="bi <?= e($card[2]) ?>"></i></span>
                    </div>
                    <div class="stat-title"><?= e($card[0]) ?></div>
                    <div class="stat-value"><?= e($card[1]) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="page-card card rounded-box p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Derniers paiements</h2>
        <a class="btn btn-sm btn-outline-primary rounded-field" href="<?= e(url('index.php', ['module' => 'paiements'])) ?>">Voir tout</a>
    </div>
    <div class="table-responsive table-shell rounded-box">
        <table class="table table-hover align-middle table-zebra">
            <thead><tr><th>Date</th><th>Etudiant</th><th>Frais</th><th class="text-end">Montant</th></tr></thead>
            <tbody>
            <?php foreach ($stats['derniersPaiements'] as $p): ?>
                <tr>
                    <td><?= e($p['datePaiement']) ?></td>
                    <td><?= e($p['matricule'] . ' - ' . $p['nom'] . ' ' . $p['prenom']) ?></td>
                    <td><?= e($p['libelle']) ?></td>
                    <td class="text-end"><?= e(amount_with_devise($p['montantPaye'], $p['devisePaiement'] ?? 'USD')) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$stats['derniersPaiements']): ?>
                <tr><td colspan="4" class="text-center text-muted">Aucun paiement enregistre.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
