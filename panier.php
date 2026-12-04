<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';
require_once __DIR__ . '/includes/panier.php';

exigerConnexion();   

$message = $_SESSION['message'] ?? '';
$erreur  = $_SESSION['erreur']  ?? '';
unset($_SESSION['message'], $_SESSION['erreur']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $idProduit = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $quantite  = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT,
                              ['options' => ['min_range' => 0, 'max_range' => MAX_QUANTITE]]);
    $idValide  = ($idProduit !== false && $idProduit !== null && $idProduit > 0);

    if ($action === 'vider') {
        viderPanier();
        $_SESSION['message'] = 'Le panier a été vidé.';

    } elseif ($action === 'retirer' && $idValide) {
        retirerDuPanier($idProduit);
        $_SESSION['message'] = 'Produit retiré du panier.';

    } elseif (($action === 'ajouter' || $action === 'modifier') && $idValide
              && getProduitParId($idProduit) !== null) {

        if ($action === 'ajouter') {
            ajouterAuPanier($idProduit, 1);
            $_SESSION['message'] = 'Produit ajouté au panier.';
        } elseif ($quantite !== false && $quantite !== null) {
            modifierQuantite($idProduit, $quantite);
            $_SESSION['message'] = 'Quantité mise à jour.';
        } else {
            $_SESSION['erreur'] = 'Quantité invalide (entre 0 et ' . MAX_QUANTITE . ').';
        }

    } else {
        $_SESSION['erreur'] = 'Action ou produit invalide.';
    }

    rediriger(BASE_URL . 'panier.php');
}

$lignes = detailPanier();
$total  = totalPanier($lignes);

$titrePage = 'Mon panier';
require __DIR__ . '/includes/header.php';
?>
<h1>Mon panier</h1>

<?php if ($message !== ''): ?>
    <p class="succes"><?= e($message) ?></p>
<?php endif; ?>
<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<?php if (!$lignes): ?>
    <p>Votre panier est vide. <a href="index.php">Voir le catalogue</a></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
            <tr>
                <td>
                    <a href="produit.php?id=<?= $l['id'] ?>&amp;slug=<?= e(genererSlug($l['nom'])) ?>">
                        <?= e($l['nom']) ?>
                    </a>
                </td>
                <td><?= formaterPrix($l['prix']) ?></td>
                <td>
                    <form method="post" action="panier.php">
                        <input type="hidden" name="action" value="modifier">
                        <input type="hidden" name="id" value="<?= $l['id'] ?>">
                        <input type="number" name="quantite" value="<?= $l['quantite'] ?>"
                               min="0" max="<?= MAX_QUANTITE ?>">
                        <button type="submit">Mettre à jour</button>
                    </form>
                </td>
                <td><?= formaterPrix($l['sous_total']) ?></td>
                <td>
                    <form method="post" action="panier.php">
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="id" value="<?= $l['id'] ?>">
                        <button type="submit">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total général</th>
                <th><?= formaterPrix($total) ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <form method="post" action="panier.php">
        <input type="hidden" name="action" value="vider">
        <button type="submit">Vider le panier</button>
    </form>

       <form method="post" action="valider_commande.php">
        <button type="submit">Valider la commande</button>
    </form>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>