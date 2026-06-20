<?php $paiement = $paiement ?? []; ?>
<form class="page-card p-3" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Inscription</label>
            <select class="form-select" name="idInscription" required data-searchable-select data-payment-inscription-select data-placeholder="Rechercher par matricule ou nom">
                <option value="">Selectionner</option>
                <?php foreach ($inscriptions as $i): ?>
                    <option value="<?= e($i['idInscription']) ?>" data-promotion-id="<?= e($i['idPromotion']) ?>" data-annee-academique="<?= e($i['anneeAcademique']) ?>" <?= ((int)($paiement['idInscription'] ?? 0) === (int)$i['idInscription']) ? 'selected' : '' ?>><?= e(Etudiant::labelWithMatricule($i) . ' / ' . $i['promotion'] . ' / ' . $i['anneeAcademique']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Frais academique</label>
            <select class="form-select" name="idFrais" required data-payment-frais-select>
                <option value="">Selectionner</option>
                <?php foreach ($frais as $f): ?>
                    <option value="<?= e($f['idFrais']) ?>" data-promotion-id="<?= e($f['idPromotion']) ?>" data-annee-academique="<?= e($f['anneeAcademique']) ?>" <?= ((int)($paiement['idFrais'] ?? 0) === (int)$f['idFrais']) ? 'selected' : '' ?>><?= e($f['promotion'] . ' - ' . $f['libelle'] . ' - ' . FraisAcademique::amountWithDevise($f['montant'], $f['devise'] ?? 'FC') . ' - ' . $f['anneeAcademique']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="form-text text-danger d-none" data-empty-payment-frais>Aucun frais actif pour cette inscription.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Montant paye</label>
            <input class="form-control" type="number" step="0.01" min="0" name="montantPaye" value="<?= e($paiement['montantPaye'] ?? '') ?>" required data-payment-amount>
        </div>
        <div class="col-md-4">
            <label class="form-label">Devise</label>
            <select class="form-select" name="devisePaiement" required data-payment-currency>
                <?php $selectedDevise = strtoupper((string) ($paiement['devisePaiement'] ?? 'USD')); ?>
                <option value="USD" <?= $selectedDevise === 'USD' ? 'selected' : '' ?>>USD</option>
                <option value="CDF" <?= in_array($selectedDevise, ['CDF', 'FC'], true) ? 'selected' : '' ?>>CDF/FC</option>
            </select>
        </div>
        <div class="col-md-4" data-payment-rate-group>
            <label class="form-label">Taux de change</label>
            <input class="form-control" type="number" step="0.0001" min="0" name="tauxChange" value="<?= e($paiement['tauxChange'] ?? '1') ?>" required data-payment-rate>
            <div class="form-text">Montant CDF/FC pour 1 USD.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Equivalent en USD</label>
            <input class="form-control" value="0,00 USD" readonly data-payment-summary="equivalentUsd">
        </div>
        <div class="col-md-4">
            <label class="form-label">Date paiement</label>
            <input class="form-control" type="date" name="datePaiement" value="<?= e($paiement['datePaiement'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Reference</label>
            <input class="form-control" name="referencePaiement" value="<?= e($paiement['referencePaiement'] ?? '') ?>">
        </div>
        <div class="col-12">
            <div class="payment-summary-grid">
                <div>
                    <label class="form-label">Montant total du frais</label>
                    <input class="form-control" value="0,00 USD" readonly data-payment-summary="total">
                </div>
                <div>
                    <label class="form-label">Montant deja paye</label>
                    <input class="form-control" value="0,00 USD" readonly data-payment-summary="paidTotal">
                </div>
                <div>
                    <label class="form-label">Montant deja paye en USD</label>
                    <input class="form-control" value="0,00 USD" readonly data-payment-summary="paidUsd">
                </div>
                <div>
                    <label class="form-label">Montant deja paye en CDF/FC</label>
                    <input class="form-control" value="0,00 CDF/FC" readonly data-payment-summary="paidCdf">
                </div>
                <div>
                    <label class="form-label">Montant restant a payer</label>
                    <input class="form-control" value="0,00 USD" readonly data-payment-summary="remainingTotal">
                </div>
                <div>
                    <label class="form-label">Montant restant en USD</label>
                    <input class="form-control" value="0,00 USD" readonly data-payment-summary="remainingUsd">
                </div>
                <div>
                    <label class="form-label">Montant restant en CDF/FC</label>
                    <input class="form-control" value="0,00 CDF/FC" readonly data-payment-summary="remainingCdf">
                </div>
            </div>
            <div class="alert alert-warning mt-3 d-none" data-payment-warning></div>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'paiements'])) ?>">Annuler</a>
        <button class="btn btn-primary" data-payment-submit>Enregistrer et generer le recu</button>
    </div>
</form>
