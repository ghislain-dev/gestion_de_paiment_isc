<?php
declare(strict_types=1);

date_default_timezone_set('Africa/Kinshasa');

require_once __DIR__ . '/../../connexion/conn.php';
require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/class_base_model.php';
require_once __DIR__ . '/class_utilisateur.php';
require_once __DIR__ . '/class_domaine.php';
require_once __DIR__ . '/class_filiere.php';
require_once __DIR__ . '/class_promotion.php';
require_once __DIR__ . '/class_etudiant.php';
require_once __DIR__ . '/class_inscription.php';
require_once __DIR__ . '/class_reinscription.php';
require_once __DIR__ . '/class_frais_academique.php';
require_once __DIR__ . '/class_paiement.php';
require_once __DIR__ . '/class_recu.php';
require_once __DIR__ . '/class_qrcode.php';
require_once __DIR__ . '/class_rapport_financier.php';

final class Init extends BaseModel
{
    public function dashboardStats(): array
    {
        $feeWhere = "f.statut = 'actif'";
        $feeParams = [];
        $latestPaymentsWhere = '';
        $latestPaymentsParams = [];
        if (user_role() === 'Appariteur') {
            FraisAcademique::appendInscriptionFeeRestriction($feeWhere, $feeParams, 'f', 'dashboardFrais');
            FraisAcademique::appendInscriptionFeeRestriction($latestPaymentsWhere, $latestPaymentsParams, 'f', 'dashboardPaiements');
            $latestPaymentsWhere = 'WHERE ' . preg_replace('/^\s*AND\s+/', '', $latestPaymentsWhere);
        }

        $totalEtudiants = (int) $this->fetchValue("SELECT COUNT(*) FROM etudiant WHERE statut <> 'supprime'");
        $totalInscrits = (int) $this->fetchValue("SELECT COUNT(*) FROM inscription WHERE statutInscription <> 'annulee'");
        $totalFrais = (float) $this->fetchValue("SELECT COALESCE(SUM(f.montant), 0) FROM fraisAcademique f WHERE {$feeWhere}", $feeParams);
        $totalPaiements = (int) $this->fetchValue(
            user_role() === 'Appariteur'
                ? "SELECT COUNT(*) FROM paiement p JOIN fraisAcademique f ON f.idFrais = p.idFrais {$latestPaymentsWhere}"
                : 'SELECT COUNT(*) FROM paiement',
            $latestPaymentsParams
        );
        $totalEncaisse = (float) $this->fetchValue(
            user_role() === 'Appariteur'
                ? "SELECT COALESCE(SUM(COALESCE(NULLIF(p.montantEquivalentUsd, 0), p.montantPaye)), 0) FROM paiement p JOIN fraisAcademique f ON f.idFrais = p.idFrais {$latestPaymentsWhere}"
                : 'SELECT COALESCE(SUM(COALESCE(NULLIF(montantEquivalentUsd, 0), montantPaye)), 0) FROM paiement',
            $latestPaymentsParams
        );
        $totalAttendu = (float) $this->fetchValue("
            SELECT COALESCE(SUM(f.montant), 0)
            FROM inscription i
            JOIN fraisAcademique f ON f.idPromotion = i.idPromotion AND f.anneeAcademique = i.anneeAcademique
            WHERE i.statutInscription <> 'annulee' AND {$feeWhere}
        ", $feeParams);

        return [
            'totalEtudiants' => $totalEtudiants,
            'totalInscrits' => $totalInscrits,
            'totalFrais' => $totalFrais,
            'totalPaiements' => $totalPaiements,
            'totalEncaisse' => $totalEncaisse,
            'totalReste' => max(0, $totalAttendu - $totalEncaisse),
            'derniersPaiements' => $this->fetchAll("
                SELECT p.*, e.matricule, e.nom, e.prenom, f.libelle
                FROM paiement p
                JOIN inscription i ON i.idInscription = p.idInscription
                JOIN etudiant e ON e.idEtudiant = i.idEtudiant
                JOIN fraisAcademique f ON f.idFrais = p.idFrais
                {$latestPaymentsWhere}
                ORDER BY p.datePaiement DESC, p.idPaiement DESC
                LIMIT 8
            ", $latestPaymentsParams),
        ];
    }
}
