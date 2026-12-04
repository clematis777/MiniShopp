<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';
require_once __DIR__ . '/includes/panier.php';   

exigerConnexion();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger(BASE_URL . 'panier.php');
}

$lignes = detailPanier();

if (!$lignes) {
    $_SESSION['erreur'] = 'Votre panier est vide.';
    rediriger(BASE_URL . 'panier.php');
}

$total = totalPanier($lignes);

try {
    $commandeId = creerCommande((int) utilisateurCourant()['id'], $lignes, $total);

    viderPanier();   
    $_SESSION['message'] = 'Commande n° ' . $commandeId . ' enregistrée. Merci pour votre achat !';
    rediriger(BASE_URL . 'commandes.php');

} catch (PDOException $e) {
    error_log('Validation commande : ' . $e->getMessage());
    $_SESSION['erreur'] = 'La commande n\'a pas pu être enregistrée. Votre panier est conservé, réessayez.';
    rediriger(BASE_URL . 'panier.php');
}