<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/models.php';

if (utilisateurConnecte()) {
    rediriger(BASE_URL . 'index.php');
}

$erreur = '';
$email    = lireCookie('email_souvenir');
$souvenir = $email !== '';

$message = $_SESSION['message'] ?? ''; // il envoie un messgae " Inscription reussie " par isncription.php.
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = mb_strtolower(trim($_POST['email'] ?? ''));
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $souvenir   = isset($_POST['souvenir']);   

    $utilisateur = trouverUtilisateurParEmail($email);

    
    if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        if ($souvenir) {
            definirCookie('email_souvenir', $email);
        } else {
            supprimerCookie('email_souvenir');
        }

        connecterUtilisateur($utilisateur);   
        rediriger(BASE_URL . 'index.php');
    }

    $erreur = 'E-mail ou mot de passe incorrect.';
}

$titrePage = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<h1>Connexion</h1>

<?php if ($message !== ''): ?>
    <p class="succes"><?= e($message) ?></p>
<?php endif; ?>
<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="connexion.php">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <label>
        <input type="checkbox" name="souvenir" <?= $souvenir ? 'checked' : '' ?>>
        Se souvenir de mon e-mail
    </label>

    <button type="submit">Se connecter</button>
</form>
<p>Pas de compte ? <a href="inscription.php">S'inscrire</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>