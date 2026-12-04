# MiniShop — Bijoux en or (PHP 8 / MySQL / PDO)

Mini-projet PHP — Licence IDAI — Travail individuel
**Auteur :** ABID Hafsa— **Date de remise :** 03/12/2026

## Description
Boutique en ligne de bijoux en or : catalogue avec recherche, panier, commandes,
espace d'administration des produits et préférences utilisateur en cookies.
Développé en PHP 8, sans framework, avec MySQL/MariaDB via PDO.

## Installation
1. Installer XAMPP (ou WAMP) et démarrer **Apache** et **MySQL**.
2. Décompresser le zip et copier le dossier **`TP_PHP_Mini_Boutique`** tel quel
   dans `htdocs` (XAMPP) ou `www` (WAMP).
3. Ouvrir `http://localhost/phpmyadmin`, onglet **Importer**, choisir `minishop.sql`
   (le script crée la base `minishop`, les tables et les données de test).
4. Vérifier les identifiants MySQL dans `config/db.php` (par défaut : `root`, mot de passe vide).
5. Ouvrir `http://localhost/TP_PHP_Mini_Boutique/` dans le navigateur.


## Comptes de test
| Rôle   | E-mail             | Mot de passe |
|--------|--------------------|--------------|
| Admin  | admin@minishop.ma  | admin123     |
| Client | client@minishop.ma | client123    |

## Fonctionnalités réalisées
- **Authentification (sessions)** : inscription, connexion, déconnexion, pages protégées,
  identifiant de session régénéré à la connexion, session détruite à la déconnexion.
- **Catalogue (PDO + chaînes)** : liste lue en base, recherche insensible à la casse,
  description limitée à 100 caractères suivis de « … », slug automatique, prix formatés
  (ex. 1 250,00 MAD), photos des produits.
- **Gestion des produits (admin)** : ajout, modification, suppression
  (un produit déjà commandé ne peut pas être supprimé).
- **Panier (sessions + tableaux)** : ajout, modification de quantité, retrait, vidage ;
  stocké dans `$_SESSION['panier']` (id_produit => quantité) ; total calculé avec `array_sum`.
- **Commande** : enregistrement dans `commandes` et `lignes_commande` avec une transaction PDO,
  puis vidage du panier ; historique dans « Mes commandes ».
- **Cookies** : thème clair/sombre (30 jours), dernière recherche, 3 derniers produits
  consultés (encodés en JSON), option « Se souvenir de mon e-mail ».
- **Sécurité** : mots de passe hachés (`password_hash`), requêtes préparées,
  échappement XSS (`htmlspecialchars`), jeton CSRF sur les formulaires d'administration,
  cookies `HttpOnly` et `SameSite=Lax`.

## Structure du projet
- `config/db.php` — connexion PDO unique
- `includes/` — `auth.php` (sessions, CSRF), `fonctions.php`, `models.php` (accès aux données),
  `panier_fonctions.php`, `header.php`, `footer.php`
- `admin/` — gestion des produits (liste, ajout, modification, suppression)
- `images/produits/` — photos des produits (nom du fichier = slug du produit)
- Pages : `index.php`, `produit.php`, `inscription.php`, `connexion.php`, `deconnexion.php`,
  `panier.php`, `valider_commande.php`, `commandes.php`, `theme.php`
- `minishop.sql` — structure + données de test (8 produits, 2 utilisateurs)

## Crédits
Photos :  Pexels.