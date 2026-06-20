USE gestion_paiement_frais;

DELIMITER $$

CREATE PROCEDURE add_index_if_not_exists(
    IN table_name_value VARCHAR(64),
    IN index_name_value VARCHAR(64),
    IN ddl_value TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = table_name_value
          AND INDEX_NAME = index_name_value
    ) THEN
        SET @ddl = ddl_value;
        PREPARE stmt FROM @ddl;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

DELIMITER ;

CALL add_index_if_not_exists('etudiant', 'idx_etudiant_statut', 'ALTER TABLE etudiant ADD INDEX idx_etudiant_statut (statut)');
CALL add_index_if_not_exists('etudiant', 'idx_etudiant_nom', 'ALTER TABLE etudiant ADD INDEX idx_etudiant_nom (nom, postnom, prenom)');
CALL add_index_if_not_exists('inscription', 'idx_inscription_promotion_annee', 'ALTER TABLE inscription ADD INDEX idx_inscription_promotion_annee (idPromotion, anneeAcademique, statutInscription)');
CALL add_index_if_not_exists('inscription', 'idx_inscription_annee', 'ALTER TABLE inscription ADD INDEX idx_inscription_annee (anneeAcademique, statutInscription)');
CALL add_index_if_not_exists('fraisAcademique', 'idx_frais_promotion_annee', 'ALTER TABLE fraisAcademique ADD INDEX idx_frais_promotion_annee (idPromotion, anneeAcademique, statut)');
CALL add_index_if_not_exists('paiement', 'idx_paiement_date', 'ALTER TABLE paiement ADD INDEX idx_paiement_date (datePaiement)');
CALL add_index_if_not_exists('paiement', 'idx_paiement_inscription', 'ALTER TABLE paiement ADD INDEX idx_paiement_inscription (idInscription)');
CALL add_index_if_not_exists('paiement', 'idx_paiement_frais_devise', 'ALTER TABLE paiement ADD INDEX idx_paiement_frais_devise (idFrais, devisePaiement)');

DROP PROCEDURE add_index_if_not_exists;
