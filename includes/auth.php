<?php
declare(strict_types=1);


const BASE_URL = '/TP_PHP_Mini_Boutique/'; 

// n'oublie pas qu'on demare la session une seule fois, et avant tout l'envoie d'entetes header
if (session_status() === PHP_SESSION_NONE) { //verifie que la session n'est pas deja ouverte avant de la lancer.
    session_set_cookie_params([ //configure les parametres du cookie de session
        'lifetime' => 0,          //le cookie expire a la fermeture du navigateur
        'httponly' => true,       //le cookie n'est pas accessible via JavaScript, ce qui aide a prevenir les attaques XSS
        'samesite' => 'Lax',      //le cookie n'est pas envoye pour les requetes cross-site, ce qui aide a prevenir les attaques CSRF
    ]);                           //on utilise 'samesite' => 'Lax' pour limiter l'envoi du cookie pour les requetes cross-site.
    session_start();
}

//Partie 1: Verification des droits et redicretions.
function rediriger(string $url): void 
{
    header('Location: ' . $url);//envoie une entete HTTP pour rediriger le navigateur vers l'URL spécifiée
    exit;
}

//cela dire que si l'utils est conncte ou pas, false or true as a return value
//les 3 fonctions suivantes sont des fcts d'aide qui lisent $_SESSION['utilisateur'] pour savoir si un vitiseur est connecte et s'il a le role admin.
function utilisateurConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

//donnees de l'utilisateur either connedted or null.
function utilisateurCourant(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

//verifies if utils is connected and if is admin or not, bool donc returns true or false
function estAdmin(): bool
{
    return (utilisateurCourant()['role'] ?? '') === 'admin';
}

//toujrs place le en haut d'une page qui necessite qu lutilisateur soit connecte, sinon redirige vers la page de connexion
function exigerConnexion(): void
{
    if (!utilisateurConnecte()) {
        rediriger(BASE_URL . 'connexion.php');
    }
}

//en haut d'une page,et resever seulement pour l'admin, sinon redirige vers page d'acceuil
function exigerAdmin(): void
{
    exigerConnexion();
    if (!estAdmin()) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
}

//Ouvre la session de l'utilisateur après vérification du mot de passe. 
function connecterUtilisateur(array $utilisateur): void
{
    
    session_regenerate_id(true);

   // stocke seulement les données nécessaires dans la session (pas le mot de passe)
    $_SESSION['utilisateur'] = [
        'id'    => (int) $utilisateur['id'],
        'nom'   => $utilisateur['nom'],
        'email' => $utilisateur['email'],
        'role'  => $utilisateur['role'],
    ];
}

//deconnecte l'util: supprime les donnees de la session et la detruire
function deconnecterUtilisateur(): void
{
   // first on vide le tableau
    $_SESSION = [];

//supprime le cookie de session (pour cote client)
    if (ini_get('session.use_cookies')) { //verifie si les cookies de session sont utilises
        $p = session_get_cookie_params(); //recupere les parametres du cookie de session
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']); }//supprime le cookie de session cote client

    // third : détruire la session côté serveur
    session_destroy();
}
// Jeton anti-CSRF : créé une fois par session
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

//Champ caché à mettre dans chaque formulaire POST sensible. 
function champCsrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . jetonCsrf() . '">';
}

//compare le jeton recu avec celui de la session via hash_equals() et bloque avec un code 403 s'ils different.
function verifierCsrf(): void
{
    $envoye = $_POST['csrf_token'] ?? '';

    // hash_equals : comparaison à temps constant 
    if (!is_string($envoye) || !hash_equals(jetonCsrf(), $envoye)) {
        http_response_code(403);
        exit('Jeton CSRF invalide.');
    }
}
require_once __DIR__ . '/panier.php'; // Inclut le fichier panier.php