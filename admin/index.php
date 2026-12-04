<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/models.php';

exigerAdmin();  //  hada est reservé pour l'administrateur

$message = $_SESSION['message'] ?? '';
$erreur  = $_SESSION['erreur']  ?? '';
unset($_SESSION['message'], $_SESSION['erreur']);

$produits  = getProduits();
$titrePage = 'Administration';
require __DIR__ . '/../includes/header.php';
?>
<h1>Administration des produits</h1>

<?php if ($message !== ''): ?><p class="succes"><?= e($message) ?></p><?php endif; ?>
<?php if ($erreur !== ''): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>

<p><a href="ajouter.php">+ Ajouter un produit</a></p>

<table>
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= formaterPrix($p['prix']) ?></td>
            <td>
                <a href="modifier.php?id=<?= (int) $p['id'] ?>">Modifier</a>
                <form method="post" action="supprimer.php" style="display:inline"
                      onsubmit="return confirm('Supprimer ce produit ?');">
                    <?= champCsrf() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>