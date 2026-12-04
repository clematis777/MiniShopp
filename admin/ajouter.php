<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/models.php';

exigerAdmin();

$erreurs = [];
$valeurs = ['nom' => '', 'description' => '', 'prix' => ''];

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
            creerProduit($donnees['nom'], $donnees['description'], $donnees['prix']);
            $_SESSION['message'] = 'Produit ajouté.';
            rediriger(BASE_URL . 'admin/index.php');
        } catch (PDOException $e) {
            error_log('Ajout produit : ' . $e->getMessage());
            $erreurs[] = 'Erreur technique : le produit n\'a pas été ajouté.';
        }
    }
}

$titrePage     = 'Ajouter un produit';
$libelleBouton = 'Ajouter';
$actionUrl     = BASE_URL . 'admin/ajouter.php';
require __DIR__ . '/../includes/header.php';
?>
<h1>Ajouter un produit</h1>
<?php require __DIR__ . '/_formulaire.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>