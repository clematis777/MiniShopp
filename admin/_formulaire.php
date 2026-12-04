<?php

?>
<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post" action="<?= e($actionUrl) ?>">
    <?= champCsrf() ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>" maxlength="150" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" maxlength="2000" required><?= e($valeurs['description']) ?></textarea>

    <label for="prix">Prix (MAD)</label>
    <input type="text" id="prix" name="prix" value="<?= e($valeurs['prix']) ?>" inputmode="decimal" required>

    <button type="submit"><?= e($libelleBouton) ?></button>
    <a href="<?= BASE_URL ?>admin/index.php">Annuler</a>
</form>