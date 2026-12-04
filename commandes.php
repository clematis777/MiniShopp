<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';

exigerConnexion();   

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

//
$commandes = getCommandesUtilisateur((int) utilisateurCourant()['id']);

$titrePage = 'Mes commandes';
require __DIR__ . '/includes/header.php';
?>
<h1>Mes commandes</h1>

<?php if ($message !== ''): ?>
    <p class="succes"><?= e($message) ?></p>
<?php endif; ?>

<?php if (!$commandes): ?>
    <p>Vous n'avez pas encore passé de commande. <a href="index.php">Voir le catalogue</a></p>
<?php else: ?>
    <?php foreach ($commandes as $commande): ?>
        <section class="commande">
            <h2>
                Commande n° <?= (int) $commande['id'] ?>
                — <?= e(date('d/m/Y H:i', strtotime($commande['created_at']))) ?>
            </h2>
            <table>
                <thead>
                    <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr>
                </thead>
                <tbody>
                <?php foreach (getLignesCommande((int) $commande['id']) as $ligne): ?>
                    <tr>
                        <td><?= e($ligne['nom']) ?></td>
                        <td><?= formaterPrix($ligne['prix_unitaire']) ?></td>
                        <td><?= (int) $ligne['quantite'] ?></td>
                        <td><?= formaterPrix((float) $ligne['prix_unitaire'] * (int) $ligne['quantite']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="3">Total</th><th><?= formaterPrix($commande['total']) ?></th></tr>
                </tfoot>
            </table>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
