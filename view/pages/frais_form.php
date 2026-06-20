<?php $frais = $frais ?? []; ?>
<form class="page-card p-3" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Promotion</label>
            <select class="form-select" name="idPromotion" required>
                <option value="">Selectionner</option>
                <?php foreach ($promotions as $p): ?>
                    <option value="<?= e($p['idPromotion']) ?>" <?= ((int)($frais['idPromotion'] ?? 0) === (int)$p['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($p)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Libelle</label>
            <input class="form-control" name="libelle" value="<?= e($frais['libelle'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Montant</label>
            <input class="form-control" type="number" step="0.01" min="0" name="montant" value="<?= e($frais['montant'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Devise</label>
            <select class="form-select" name="devise" required>
                <?php foreach (FraisAcademique::devises() as $devise): ?>
                    <option value="<?= e($devise) ?>" <?= (($frais['devise'] ?? 'FC') === $devise) ? 'selected' : '' ?>><?= e($devise) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Annee academique</label>
            <input class="form-control" name="anneeAcademique" value="<?= e($frais['anneeAcademique'] ?? academic_year()) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Statut</label>
            <select class="form-select" name="statut">
                <?php foreach (['actif', 'inactif'] as $s): ?><option value="<?= e($s) ?>" <?= (($frais['statut'] ?? 'actif') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'frais'])) ?>">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
