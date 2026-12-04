<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); //validation et securisation
$produit = ($id !== false && $id !== null && $id > 0) ? getProduitParId($id) : null;

if ($produit === null) {
    http_response_code(404);
    $titrePage = 'Produit introuvable';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Produit introuvable</h1><p><a href="index.php">Retour au catalogue</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

ajouterProduitConsulte((int) $produit['id']);

$titrePage = $produit['nom'];
require __DIR__ . '/includes/header.php';
?>
<article class="detail">
    <h1><?= e($produit['nom']) ?></h1>
    <?php $photo = urlImageProduit($produit['nom']); ?>
      <?php if ($photo !== null): ?>
        <img src="<?= e($photo) ?>" alt="<?= e($produit['nom']) ?>" class="photo-detail">
          <?php endif; ?>
    <p class="prix"><?= formaterPrix($produit['prix']) ?></p>
    <p><?= e($produit['description']) ?></p>
    <p class="muted">Référence : <?= e(genererSlug($produit['nom'])) ?></p>

    <?php if (utilisateurConnecte()): ?>
    <form method="post" action="panier.php">
        <input type="hidden" name="action" value="ajouter">
        <input type="hidden" name="id" value="<?= (int) $produit['id'] ?>">
        <button type="submit">Ajouter au panier</button>
    </form>
<?php else: ?>
    <p><a href="connexion.php">Connectez-vous</a> pour ajouter ce bijou au panier.</p>
<?php endif; ?>
    <p><a href="index.php">← Retour au catalogue</a></p>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>