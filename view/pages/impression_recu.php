<?php if (!$recu): ?>
    <div class="alert alert-warning">Recu introuvable.</div>
<?php else: ?>
    <div class="receipt">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="h4 mb-1">Recu de paiement</h1>
                <div class="text-muted">Numero: <?= e($recu['numeroRecu']) ?></div>
                <div class="text-muted">Date: <?= e($recu['dateRecu']) ?></div>
            </div>
            <div id="qrcode" data-code="<?= e(QrCode::verificationUrl($recu['qrCode'])) ?>"></div>
        </div>
        <table class="table table-bordered">
            <tr><th>Etudiant</th><td><?= e($recu['matricule'] . ' - ' . $recu['nom'] . ' ' . $recu['postnom'] . ' ' . $recu['prenom']) ?></td></tr>
            <tr><th>Promotion</th><td><?= e($recu['promotion']) ?></td></tr>
            <tr><th>Annee academique</th><td><?= e($recu['anneeAcademique']) ?></td></tr>
            <tr><th>Frais</th><td><?= e($recu['libelle']) ?></td></tr>
            <tr><th>Montant paye</th><td><strong><?= e(amount_with_devise($recu['montantPaye'], $recu['devisePaiement'] ?? 'USD')) ?></strong></td></tr>
            <tr><th>Taux de change</th><td><?= e(number_format((float) ($recu['tauxChange'] ?? 1), 4, ',', ' ')) ?></td></tr>
            <tr><th>Equivalent USD</th><td><?= e(amount_with_devise($recu['montantEquivalentUsd'] ?? $recu['montantPaye'], 'USD')) ?></td></tr>
            <tr><th>Reference</th><td><?= e($recu['referencePaiement']) ?></td></tr>
        </table>
        <div class="d-flex justify-content-between mt-5">
            <div>Signature comptable</div>
            <div>Cachet</div>
        </div>
    </div>
    <div class="text-center mt-3 no-print">
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        const target = document.getElementById('qrcode');
        if (target) new QRCode(target, { text: target.dataset.code, width: 110, height: 110 });
    </script>
<?php endif; ?>
