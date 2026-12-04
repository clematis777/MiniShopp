<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';

$q= $_GET['q'] ?? ''; //récupère le paramètre de recherche de l'URL, ou une chaîne vide si aucun paramètre n'est fourni.
$recherche = is_string($q) ? trim($q) : '';

if ($recherche !== '') {
    definirCookie('derniere_recherche', mb_substr($recherche, 0, 100));
}
$derniereRecherche = lireCookie('derniere_recherche');

$consultes = [];
foreach (lireProduitsConsultes() as $idConsulte) {
    $p = getProduitParId($idConsulte); //récupère les détails du produit à partir de la base de données en utilisant l'ID du produit consulté. Si le produit existe, il est ajouté au tableau $consultes pour être affiché plus tard. Si le produit n'existe pas (par exemple, s'il a été supprimé de la base de données), il est ignoré.   
    if ($p !== null) {
        $consultes[] = $p;
    }
}

$produits  = getProduits($recherche);
$titrePage = 'Catalogue';
require __DIR__ . '/includes/header.php'; //inclus le fichier header.php qui contient le code HTML pour l'en-tête de la page, y compris les balises <head> et le début du <body>. Cela permet de réutiliser le même en-tête sur toutes les pages du site.
?>
               <h1 style="text-align: center;">⭐ Trésors en Or ⭐</h1>

<form method="get" action="index.php" style="text-align: center; margin-bottom: 20px;">
    <label for="q">Rechercher un trésor</label>
    <input type="search" id="q" name="q" value="<?= e($recherche) ?>" placeholder="bague, collier, or rose…">
    <button type="submit" style="background-color: #8B4513; color: white; border: none; padding: 10px 20px; cursor: pointer;">Rechercher</button>
</form>

<?php if ($recherche !== ''): ?>
    <p><?= count($produits) ?> résultat(s) pour « <?= e($recherche) ?> »</p>
<?php endif; ?>

<?php if (!$produits): ?>
    <p>Aucun produit trouvé.</p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($produits as $p): ?>
            <article class="carte">
                <?php $photo = urlImageProduit($p['nom']); // récupère l'URL de l'image du produit correspondant au nom donné en utilisant la fonction urlImageProduit(). Si aucune image n'est trouvée, $photo sera null. Cela permet d'afficher l'image du produit dans la carte du catalogue si elle existe.
                 ?> 
                  <?php if ($photo !== null): ?>
                    <img src="<?= e($photo) ?>" alt="<?= e($p['nom']) ?>" class="photo">
                    <?php endif; ?>

                <h3><?= e($p['nom']) ?></h3>
                <p><?= e(descriptionCourte($p['description'])) ?></p>
                <p class="prix"><?= formaterPrix($p['prix']) ?></p>
                <a href="produit.php?id=<?= (int) $p['id'] ?>&amp;slug=<?= e(genererSlug($p['nom'])) ?>">Voir le détail</a>
                <?php if (utilisateurConnecte()): ?> 
    <form method="post" action="panier.php">
        <input type="hidden" name="action" value="ajouter">
        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <button type="submit">Ajouter au panier</button>
    </form>
<?php else: ?>
    <p><a href="connexion.php">Connectez-vous</a> pour acheter</p>
<?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($derniereRecherche !== '' && $recherche === ''): ?>
    <p>Dernière recherche :
        <a href="index.php?q=<?= urlencode($derniereRecherche) ?>"><?= e($derniereRecherche) ?></a>
    </p>
<?php endif; ?>

<?php if ($consultes): ?>
    <h2>Derniers produits consultés</h2>
    <ul>
        <?php foreach ($consultes as $c): ?>
            <li>
                <a href="produit.php?id=<?= (int) $c['id'] ?>&amp;slug=<?= e(genererSlug($c['nom'])) ?>">
                    <?= e($c['nom']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>