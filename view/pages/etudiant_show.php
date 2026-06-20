<?php $etudiant = $etudiant ?? []; ?>
<?php $photo = $etudiant['photo'] ?? Etudiant::DEFAULT_PHOTO; ?>
<?php $photoSrc = preg_match('#^https?://#i', (string) $photo) ? $photo : url($photo ?: Etudiant::DEFAULT_PHOTO); ?>
<?php $defaultPhotoSrc = url(Etudiant::DEFAULT_PHOTO); ?>
<div class="page-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div>
            <div class="text-muted small">Matricule</div>
            <h5 class="mb-0"><?= e($etudiant['matricule'] ?: 'En attente d inscription') ?></h5>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?= e(url('index.php', ['module' => 'etudiants'])) ?>">Retour</a>
            <a class="btn btn-primary" href="<?= e(url('index.php', ['module' => 'etudiants', 'action' => 'edit', 'id' => $etudiant['idEtudiant']])) ?>">Modifier</a>
        </div>
    </div>

    <?php
    $rows = [
        ['Nom', $etudiant['nom'] ?? ''],
        ['Postnom', $etudiant['postnom'] ?? ''],
        ['Prenom', $etudiant['prenom'] ?? ''],
        ['Sexe', $etudiant['sexe'] ?? ''],
        ['Date de naissance', $etudiant['dateNaissance'] ?? ''],
        ['Lieu de naissance', $etudiant['lieuNaissance'] ?? ''],
        ['Telephone', $etudiant['telephone'] ?? ''],
        ['Email', $etudiant['email'] ?? ''],
        ['Adresse', $etudiant['adresse'] ?? ''],
        ['Nom du pere', $etudiant['nomPere'] ?? ''],
        ['Nom de la mere', $etudiant['nomMere'] ?? ''],
        ['Nationalite', $etudiant['nationalite'] ?? ''],
        ['Universite ou institut de provenance', $etudiant['universite_provenance'] ?? ''],
        ['Pourcentage diplome d Etat', ($etudiant['pourcentage_diplome_etat'] ?? '') !== '' && $etudiant['pourcentage_diplome_etat'] !== null ? $etudiant['pourcentage_diplome_etat'] . ' %' : ''],
        ['Statut', $etudiant['statut'] ?? ''],
    ];
    ?>
    <div class="student-detail-layout">
        <div class="student-photo-panel">
            <img class="student-photo-detail" src="<?= e($photoSrc) ?>" alt="Photo etudiant" onerror="this.onerror=null;this.src='<?= e($defaultPhotoSrc) ?>';">
        </div>
        <dl class="row mb-0 flex-grow-1">
            <?php foreach ($rows as [$label, $value]): ?>
                <dt class="col-md-4 text-muted"><?= e($label) ?></dt>
                <dd class="col-md-8 fw-semibold"><?= e($value) ?></dd>
            <?php endforeach; ?>
        </dl>
    </div>
</div>
