<?php $etudiant = $etudiant ?? []; ?>
<?php $photo = $etudiant['photo'] ?? Etudiant::DEFAULT_PHOTO; ?>
<form class="page-card p-3" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Matricule</label>
            <input class="form-control" name="matricule" value="<?= e($etudiant['matricule'] ?? '') ?>" placeholder="Genere apres inscription" readonly>
        </div>
        <?php
        $fields = [
            ['nom', 'Nom', true], ['postnom', 'Postnom', false], ['prenom', 'Prenom', true],
            ['lieuNaissance', 'Lieu de naissance', false], ['telephone', 'Telephone', false], ['email', 'Email', false],
            ['adresse', 'Adresse', false], ['nomPere', 'Nom du pere', false], ['nomMere', 'Nom de la mere', false],
            ['nationalite', 'Nationalite', false], ['universite_provenance', 'Universite ou institut de provenance', false],
        ];
        ?>
        <?php foreach ($fields as [$name, $label, $required]): ?>
            <div class="col-md-4">
                <label class="form-label"><?= e($label) ?></label>
                <input class="form-control" name="<?= e($name) ?>" value="<?= e($etudiant[$name] ?? '') ?>" <?= $required ? 'required' : '' ?>>
            </div>
        <?php endforeach; ?>
        <div class="col-md-4">
            <label class="form-label">Sexe</label>
            <select class="form-select" name="sexe">
                <?php foreach (['M', 'F'] as $sexe): ?><option value="<?= e($sexe) ?>" <?= (($etudiant['sexe'] ?? '') === $sexe) ? 'selected' : '' ?>><?= e($sexe) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date de naissance</label>
            <input class="form-control" type="date" name="dateNaissance" value="<?= e($etudiant['dateNaissance'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Pourcentage diplome d'Etat</label>
            <input class="form-control" type="number" min="0" max="100" step="0.01" name="pourcentage_diplome_etat" value="<?= e($etudiant['pourcentage_diplome_etat'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Statut</label>
            <select class="form-select" name="statut">
                <?php foreach (['actif', 'inactif'] as $statut): ?><option value="<?= e($statut) ?>" <?= (($etudiant['statut'] ?? 'actif') === $statut) ? 'selected' : '' ?>><?= e($statut) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Photo</label>
            <input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-photo-input>
            <div class="form-text">Formats acceptes: JPG, JPEG, PNG, WEBP.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Apercu photo</label>
            <div>
                <img class="student-photo-preview" src="<?= e(url($photo ?: Etudiant::DEFAULT_PHOTO)) ?>" alt="Apercu photo etudiant" data-photo-preview>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'etudiants'])) ?>">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
    </div>
</form>
