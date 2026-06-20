<?php
$isValid = $code !== '' && $recu;
$statusLabel = $isValid ? 'Valide' : 'Invalide';
$studentName = $recu ? trim(($recu['nom'] ?? '') . ' ' . ($recu['postnom'] ?? '') . ' ' . ($recu['prenom'] ?? '')) : '';
$paymentDate = '';
if ($recu && !empty($recu['datePaiement'])) {
    $timestamp = strtotime((string) $recu['datePaiement']);
    $paymentDate = $timestamp ? date('d/m/Y', $timestamp) : (string) $recu['datePaiement'];
}
?>
<div class="<?= is_logged_in() ? '' : 'public-verification-shell' ?>">
    <section class="verification-page">
        <div class="verification-status <?= $isValid ? 'is-valid' : (($code === '') ? 'is-neutral' : 'is-invalid') ?>">
            <div class="verification-icon" aria-hidden="true"><?= $isValid ? '&#10003;' : (($code === '') ? '<i class="bi bi-qr-code-scan"></i>' : '&#10007;') ?></div>
            <div>
                <h1 class="h3 mb-1">Verification du recu</h1>
                <?php if ($code === ''): ?>
                    <p class="mb-0">Scannez le QR Code du recu pour afficher automatiquement le resultat.</p>
                <?php elseif ($isValid): ?>
                    <p class="mb-0">Recu authentique et valide</p>
                <?php else: ?>
                    <p class="mb-0">Recu introuvable ou invalide</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($code !== '' && !$isValid): ?>
            <div class="alert alert-danger verification-alert" role="alert">
                <strong>Statut du recu : Invalide.</strong>
                L'identifiant scanne n'existe pas dans la base de donnees ou le recu n'est plus valide.
            </div>
        <?php elseif ($isValid): ?>
            <div class="alert alert-success verification-alert" role="alert">
                <strong>Statut du recu : Valide.</strong>
                Les informations ci-dessous proviennent directement de la base de donnees.
            </div>

            <div class="verification-details">
                <div class="verification-field">
                    <span>Numero du recu</span>
                    <strong><?= e($recu['numeroRecu']) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Nom complet de l'etudiant</span>
                    <strong><?= e($studentName) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Matricule</span>
                    <strong><?= e($recu['matricule']) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Promotion</span>
                    <strong><?= e($recu['promotion']) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Frais paye</span>
                    <strong><?= e($recu['libelle']) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Montant paye</span>
                    <strong><?= e(number_format((float) $recu['montantPaye'], 2, ',', ' ')) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Devise</span>
                    <strong><?= e(devise_label($recu['devisePaiement'] ?? 'USD')) ?></strong>
                </div>
                <div class="verification-field">
                    <span>Date du paiement</span>
                    <strong><?= e($paymentDate) ?></strong>
                </div>
                <div class="verification-field verification-field-status">
                    <span>Statut du recu</span>
                    <strong><?= e($statusLabel) ?></strong>
                </div>
            </div>
        <?php endif; ?>

        <?php if (is_logged_in()): ?>
            <div class="verification-actions">
                <a class="btn btn-outline-primary" href="<?= e(url('index.php', ['module' => 'recus', 'action' => 'scanner'])) ?>">
                    <i class="bi bi-qr-code-scan"></i> Scanner un autre recu
                </a>
                <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'recus'])) ?>">
                    <i class="bi bi-arrow-left"></i> Retour aux recus
                </a>
            </div>
        <?php endif; ?>
    </section>
</div>
