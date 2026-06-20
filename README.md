# Gestion des paiements des frais academiques

Application PHP/MySQL en MVC simple pour gerer les etudiants, inscriptions, frais academiques, paiements, recus et rapports financiers.

## Installation rapide

1. Copier le projet dans `/var/www/html/gestion_paiement_frais`.
2. Importer `database.sql` dans MySQL ou phpMyAdmin.
3. Verifier les identifiants dans `connexion/conn.php`.
4. Ouvrir `http://localhost/gestion_paiement_frais/`.

Compte initial:

- Username: `admin`
- Mot de passe: `admin123`

Comptes de test:

- Administrateur: `admin` / `admin123`
- Appariteur: `appariteur` / `test123`
- Comptable: `comptable` / `test123`

## Connexion base de donnees

Par defaut:

- Base: `gestion_paiement_frais`
- User: `root`
- Password: vide

Les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` peuvent aussi etre utilisees.

## Structure

- `connexion/conn.php`: connexion PDO.
- `helpers.php`: sessions, CSRF, flash, securite HTML.
- `model/class`: classes metier et requetes preparees.
- `model/controleur`: controleurs MVC.
- `view/layout`: header, sidebar, footer.
- `view/pages`: interfaces Bootstrap.
- `index.php`: routeur `module/action`.

Routes exemples:

- `index.php?module=paiements&action=index`
- `index.php?module=etudiants&action=create`
- `index.php?module=recus&action=print&id=1`
