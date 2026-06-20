<?php $inscription = $inscription ?? []; ?>
<form class="page-card p-3" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Etudiant</label>
            <select class="form-select" name="idEtudiant" required data-searchable-select data-eligible-students-select data-current-inscription-id="<?= e((string) ($inscription['idInscription'] ?? '')) ?>" data-placeholder="Rechercher par matricule ou nom">
                <option value="">Selectionner</option>
                <?php foreach ($etudiants as $e): ?>
                    <option value="<?= e($e['idEtudiant']) ?>" <?= ((int)($inscription['idEtudiant'] ?? 0) === (int)$e['idEtudiant']) ? 'selected' : '' ?>><?= e(Etudiant::labelWithMatricule($e)) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!$etudiants): ?>
                <div class="form-text text-danger" data-empty-eligible-students>Aucun etudiant eligible disponible pour cette annee academique.</div>
            <?php else: ?>
                <div class="form-text text-danger d-none" data-empty-eligible-students>Aucun etudiant eligible disponible pour cette annee academique.</div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <label class="form-label">Promotion</label>
            <select class="form-select" name="idPromotion" required>
                <option value="">Selectionner</option>
                <?php foreach ($promotions as $p): ?>
                    <option value="<?= e($p['idPromotion']) ?>" <?= ((int)($inscription['idPromotion'] ?? 0) === (int)$p['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($p)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Annee academique</label>
            <input class="form-control" name="anneeAcademique" value="<?= e($inscription['anneeAcademique'] ?? academic_year()) ?>" required data-academic-year-input>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date inscription</label>
            <input class="form-control" type="date" name="dateInscription" value="<?= e($inscription['dateInscription'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Statut</label>
            <select class="form-select" name="statutInscription">
                <?php foreach (['active', 'suspendue'] as $s): ?><option value="<?= e($s) ?>" <?= (($inscription['statutInscription'] ?? 'active') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'inscriptions'])) ?>">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
