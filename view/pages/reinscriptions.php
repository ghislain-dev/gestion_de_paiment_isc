<?php
$filters = $filters ?? [];
$selectedSourceId = (int) ($_POST['ancienneInscriptionId'] ?? 0);
?>
<form class="page-card p-3 mb-3 no-print" method="get">
    <input type="hidden" name="module" value="reinscriptions">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label">Ancienne annee</label>
            <input class="form-control" name="ancienneAnnee" value="<?= e($filters['ancienneAnnee'] ?? previous_academic_year()) ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Nouvelle annee</label>
            <input class="form-control" name="nouvelleAnnee" value="<?= e($filters['nouvelleAnnee'] ?? academic_year()) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Ancienne promotion</label>
            <select class="form-select" name="idPromotion">
                <option value="">Toutes</option>
                <?php foreach ($promotions as $promotion): ?>
                    <option value="<?= e($promotion['idPromotion']) ?>" <?= ((string) ($filters['idPromotion'] ?? '') === (string) $promotion['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($promotion)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input class="form-control" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Matricule, nom, promotion">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat-card"><div class="text-muted">Inscrits ancienne annee</div><div class="h4 mb-0"><?= e($stats['totalAnciens'] ?? 0) ?></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="text-muted">Eligibles</div><div class="h4 mb-0"><?= e($stats['totalEligibles'] ?? 0) ?></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="text-muted">Deja reinscrits</div><div class="h4 mb-0"><?= e($stats['totalDejaReinscrits'] ?? 0) ?></div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <form class="page-card p-3 h-100" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="operation" value="individual">
            <input type="hidden" name="ancienneAnneeAcademique" value="<?= e($filters['ancienneAnnee'] ?? previous_academic_year()) ?>">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Reinscription individuelle</h2>
                <span class="badge text-bg-primary">Meme matricule</span>
            </div>
            <div class="mb-3">
                <label class="form-label">Etudiant inscrit l'annee precedente</label>
                <select class="form-select" name="ancienneInscriptionId" required data-searchable-select data-reinscription-source data-placeholder="Rechercher un etudiant eligible">
                    <option value="">Selectionner</option>
                    <?php foreach ($eligibleList as $row): ?>
                        <?php $label = Etudiant::labelWithMatricule($row) . ' / ' . $row['promotion'] . ' / ' . $row['anneeAcademique']; ?>
                        <option value="<?= e($row['ancienneInscriptionId']) ?>" data-student="<?= e(Etudiant::labelWithMatricule($row)) ?>" data-promotion="<?= e($row['promotion'] . ' (' . $row['filiere'] . ')') ?>" <?= $selectedSourceId === (int) $row['ancienneInscriptionId'] ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$eligibleList): ?><div class="form-text text-danger">Aucun etudiant eligible avec ces filtres.</div><?php endif; ?>
            </div>
            <div class="border rounded p-2 mb-3 bg-light" data-reinscription-preview>
                <div class="small text-muted">Informations recuperees</div>
                <div class="fw-semibold" data-reinscription-preview-student>Selectionnez un etudiant.</div>
                <div class="small" data-reinscription-preview-promotion></div>
            </div>
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label">Nouvelle promotion</label>
                    <select class="form-select" name="idNouvellePromotion" required>
                        <option value="">Selectionner</option>
                        <?php foreach ($promotions as $promotion): ?>
                            <option value="<?= e($promotion['idPromotion']) ?>"><?= e(Promotion::labelWithFiliere($promotion)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Nouvelle annee</label>
                    <input class="form-control" name="nouvelleAnneeAcademique" value="<?= e($filters['nouvelleAnnee'] ?? academic_year()) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Date</label>
                    <input class="form-control" type="date" name="dateInscription" value="<?= e(date('Y-m-d')) ?>" required>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Reinscrire</button>
            </div>
        </form>
    </div>

    <div class="col-lg-6">
        <form class="page-card p-3 h-100" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="operation" value="mass">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Reinscription de masse</h2>
                <span class="badge text-bg-secondary"><?= e($stats['totalEligibles'] ?? 0) ?> eligible(s)</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ancienne annee</label>
                    <input class="form-control" name="ancienneAnneeAcademique" value="<?= e($filters['ancienneAnnee'] ?? previous_academic_year()) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nouvelle annee</label>
                    <input class="form-control" name="nouvelleAnneeAcademique" value="<?= e($filters['nouvelleAnnee'] ?? academic_year()) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Promotion source</label>
                    <select class="form-select" name="idAnciennePromotion" required>
                        <option value="">Selectionner</option>
                        <?php foreach ($promotions as $promotion): ?>
                            <option value="<?= e($promotion['idPromotion']) ?>" <?= ((string) ($filters['idPromotion'] ?? '') === (string) $promotion['idPromotion']) ? 'selected' : '' ?>><?= e(Promotion::labelWithFiliere($promotion)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Promotion destination</label>
                    <select class="form-select" name="idNouvellePromotion" required>
                        <option value="">Selectionner</option>
                        <?php foreach ($promotions as $promotion): ?>
                            <option value="<?= e($promotion['idPromotion']) ?>"><?= e(Promotion::labelWithFiliere($promotion)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input class="form-control" type="date" name="dateInscription" value="<?= e(date('Y-m-d')) ?>" required>
                </div>
            </div>
            <div class="alert alert-info mt-3 mb-0">
                Les etudiants deja inscrits dans la nouvelle annee seront ignores par la selection d'eligibilite.
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-primary" data-confirm="Reinscrire toute la promotion eligible ?"><i class="bi bi-people"></i> Reinscrire la promotion</button>
            </div>
        </form>
    </div>
</div>

<div class="page-card p-3 mb-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Etudiants eligibles</h2>
        <input class="form-control w-auto no-print" data-table-search="reinscriptions-table" placeholder="Recherche dynamique">
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="reinscriptions-table">
            <thead><tr><th>Matricule</th><th>Etudiant</th><th>Ancienne promotion</th><th>Annee</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $row): ?>
                <tr data-searchable-row>
                    <td><?= e($row['matricule'] ?: '-') ?></td>
                    <td><?= e(trim($row['nom'] . ' ' . $row['postnom'] . ' ' . $row['prenom'])) ?></td>
                    <td><?= e($row['promotion'] . ' (' . $row['filiere'] . ')') ?></td>
                    <td><?= e($row['anneeAcademique']) ?></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('index.php', [
                            'module' => 'reinscriptions',
                            'ancienneAnnee' => $filters['ancienneAnnee'] ?? previous_academic_year(),
                            'nouvelleAnnee' => $filters['nouvelleAnnee'] ?? academic_year(),
                            'idPromotion' => $filters['idPromotion'] ?? '',
                            'q' => $filters['q'] ?? '',
                            'idEtudiant' => $row['idEtudiant'],
                        ])) ?>"><i class="bi bi-clock-history"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pagination['data']): ?><tr><td colspan="5" class="text-center text-muted">Aucun etudiant eligible trouve.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, 'reinscriptions', [
        'ancienneAnnee' => $filters['ancienneAnnee'] ?? previous_academic_year(),
        'nouvelleAnnee' => $filters['nouvelleAnnee'] ?? academic_year(),
        'idPromotion' => $filters['idPromotion'] ?? '',
        'q' => $filters['q'] ?? '',
        'idEtudiant' => $selectedEtudiantId ?: '',
    ]) ?>
</div>

<?php if ($history): ?>
    <div class="page-card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Historique des promotions</h2>
            <button class="btn btn-outline-secondary btn-sm no-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Annee</th><th>Date</th><th>Promotion</th><th>Filiere</th><th>Domaine</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($history as $item): ?>
                    <tr>
                        <td><?= e($item['anneeAcademique']) ?></td>
                        <td><?= e($item['dateInscription']) ?></td>
                        <td><?= e($item['promotion']) ?></td>
                        <td><?= e($item['filiere']) ?></td>
                        <td><?= e($item['domaine']) ?></td>
                        <td><span class="badge text-bg-success"><?= e($item['statutInscription']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
