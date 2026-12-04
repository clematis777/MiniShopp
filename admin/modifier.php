<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/models.php';

exigerAdmin();


$id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produit = ($id !== false && $id !== null && $id > 0) ? getProduitParId($id) : null;

if ($produit === null) {
    $_SESSION['erreur'] = 'Produit introuvable.';
    rediriger(BASE_URL . 'admin/index.php');
}

$erreurs = [];
$valeurs = [
    'nom'         => $produit['nom'],
    'description' => $produit['description'],
    'prix'        => (string) $produit['prix'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();

    [$erreurs, $donnees] = validerProduit($_POST);
    $valeurs = [
        'nom'         => $donnees['nom'],
        'description' => $donnees['description'],
        'prix'        => $donnees['prix_saisi'],
    ];

    if (!$erreurs) {
        try {
            modifierProduit($id, $donnees['nom'], $donnees['description'], $donnees['prix']);
            $_SESSION['message'] = 'Produit modifié.';
            rediriger(BASE_URL . 'admin/index.php');
        } catch (PDOException $e) {
            error_log('Modification produit : ' . $e->getMessage());
            $erreurs[] = 'Erreur technique : le produit n\'a pas été modifié.';
        }
    }
}

$titrePage     = 'Modifier un produit';
$libelleBouton = 'Enregistrer';
$actionUrl     = BASE_URL . 'admin/modifier.php?id=' . $id;
require __DIR__ . '/../includes/header.php';
?>
<h1>Modifier « <?= e($produit['nom']) ?> »</h1>
<?php require __DIR__ . '/_formulaire.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>