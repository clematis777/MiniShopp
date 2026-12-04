<?php
$theme  = themeCourant();
$retour = urlencode($_SERVER['REQUEST_URI'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($titrePage ?? 'Accueil') . ' — MiniShop Bijoux') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body, input, button, select, textarea {
            font-family: 'Montserrat', sans-serif;
        }

        h1, h2, h3 {
            font-family: 'Cinzel', serif;
        }

        h1 {
            text-align: center;
        }

        .menu {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 15px 0;
        }
    </style>
</head>
<body class="theme-<?= e($theme) ?>">
<header>
    <nav class="menu">
        <a href="<?= BASE_URL ?>index.php">Catalogue</a>

        <?php if (utilisateurConnecte()): ?>
            <a href="<?= BASE_URL ?>panier.php">Panier (<?= nombreArticlesPanier() ?>)</a>
            <a href="<?= BASE_URL ?>commandes.php">Mes commandes</a>
            <?php if (estAdmin()): ?>
                <a href="<?= BASE_URL ?>admin/index.php">Administration</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>deconnexion.php">Déconnexion (<?= e(utilisateurCourant()['nom']) ?>)</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>connexion.php">Connexion</a>
            <a href="<?= BASE_URL ?>inscription.php">Inscription</a>
        <?php endif; ?>

        <?php if ($theme === 'sombre'): ?>
            <a href="<?= BASE_URL ?>theme.php?mode=clair&amp;retour=<?= $retour ?>">Mode clair</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>theme.php?mode=sombre&amp;retour=<?= $retour ?>">Mode sombre</a>
        <?php endif; ?>
    </nav>
</header>
<main>