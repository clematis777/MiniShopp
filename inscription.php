<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';

if (utilisateurConnecte()) {
    rediriger(BASE_URL . 'index.php');
}

$erreurs = [];
$nom     = '';
$email   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $nom          = trim($_POST['nom'] ?? '');
    $email        = mb_strtolower(trim($_POST['email'] ?? ''));
    $motDePasse   = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom === '' || mb_strlen($nom) > 100) {
        $erreurs[] = 'Le nom est obligatoire (100 caractères maximum).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }
    if (mb_strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }
    if (!$erreurs && trouverUtilisateurParEmail($email) !== null) {
        $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
    }
    if (!$erreurs) {
        try {
            creerUtilisateur($nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT));
            $_SESSION['message'] = 'Compte créé avec succès. Vous pouvez vous connecter.';
            rediriger(BASE_URL . 'connexion.php');
        } catch (PDOException $e) {
            error_log('Inscription : ' . $e->getMessage());
            $erreurs[] = 'Une erreur technique est survenue. Réessayez plus tard.';
        }
    }
}

$titrePage = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<h1>Inscription</h1>

<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post" action="inscription.php">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <label for="confirmation">Confirmer le mot de passe</label>
    <input type="password" id="confirmation" name="confirmation" required>

    <button type="submit">Créer mon compte</button>
</form>
<p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>