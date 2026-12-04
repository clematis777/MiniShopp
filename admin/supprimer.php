<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/models.php';

exigerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger(BASE_URL . 'admin/index.php');
}
verifierCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    $_SESSION['erreur'] = 'Produit invalide.';
} else {
    try {
        if (supprimerProduit($id)) {
            $_SESSION['message'] = 'Produit supprimé.';
        } else {
            $_SESSION['erreur'] = 'Ce produit figure dans des commandes : il ne peut pas être supprimé.';
        }
    } catch (PDOException $e) {
        error_log('Suppression produit : ' . $e->getMessage());
        $_SESSION['erreur'] = 'Erreur technique : le produit n\'a pas été supprimé.';
    }
}

rediriger(BASE_URL . 'admin/index.php');