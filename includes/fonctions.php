<?php
declare(strict_types=1);


function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); // convertit les carateres speciaz en enites html inoffensives.
}                                                                                // ensures safety of the text by converting special charcters to html entities, preventing xss attacks.


function genererSlug(string $texte): string
{
    $slug = mb_strtolower($texte, 'UTF-8'); //passe touten miniscules en respectant les accents.

    $slug = strtr($slug, [  // remplace chaque lettre accentuee par son equivalent ascii dans accent.
        'à' => 'a', 'â' => 'a', 'ä' => 'a',
        'ç' => 'c',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'î' => 'i', 'ï' => 'i',
        'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ÿ' => 'y', 'œ' => 'oe', 'æ' => 'ae',
    ]);

    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug); //remplace tous ce qui n'est pas un lettre ou un chiffre (comme les espaces, ponctuation) par un -.

    return trim($slug, '-'); //supprime les - en debut et fin
}


function formaterPrix(float|string $prix): string{
    return number_format((float) $prix, 2, ',', "\u{00A0}") . ' MAD';
}

function descriptionCourte(string $texte, int $max = 100): string //fonction qui renvoie une version courte du texte, tronquée à $max caractères, avec des points de suspension si nécessaire
{
    if (mb_strlen($texte, 'UTF-8') <= $max) {
        return $texte;
    }
    return rtrim(mb_substr($texte, 0, $max, 'UTF-8')) . '…';//
}
const DUREE_30_JOURS = 30 * 24 * 60 * 60;  //partie: gestion securisee des Cookies. 


function definirCookie(string $nom, string $valeur, int $duree = DUREE_30_JOURS): void
{
    setcookie($nom, $valeur, [ //utilise le tableau d'options pour definir le cookie de maniere securisee //on cree un cookie acc le nom, la valeur et les options suivantes:
        'expires'  => time() + $duree,  //le cookie expire dans $duree secondes (30 jours par defaut)
        'path'     => '/',              //le cookie est accessible sur tout le site        
        'httponly' => true,            //empeche js de le lire (rotection contre le vol de cookie via XSS).  
        'samesite' => 'Lax',    // limite contre les attaques CSRF.         
    ]);

  
    $_COOKIE[$nom] = $valeur;  //updates the $_COOKIE superglobal to reflect the new value of the cookie, so that it can be accessed immediately in the current request.
}


function lireCookie(string $nom): string
{
    if (isset($_COOKIE[$nom]) && is_string($_COOKIE[$nom])) {
        return $_COOKIE[$nom];//verifie que le cookie existe et est une chaine de caracteres, puis renvoie sa valeur.
    }
    return '';//si le cookie n'existe pas ou n'est pas une chaine, renvoie une chaine vide.
}

function supprimerCookie(string $nom): void
{
    setcookie($nom, '', [
        'expires' => time() - 3600,   //set the cookie to expire in the past, effectively deleting it
        'path'    => '/',//the cookie is accessible on the entire site
    ]);
    unset($_COOKIE[$nom]);//removes the cookie from the $_COOKIE superglobal, so that it is no longer accessible in the current request.
}

//Bloc 3: Theme et historique des 3 derniers produits consultés
function themeCourant(): string
{
    return lireCookie('theme') === 'sombre' ? 'sombre' : 'clair';//renvoie le theme courant en fonction de la valeur du cookie 'theme'. Si le cookie n'existe pas ou a une valeur autre que 'sombre', le theme par defaut est 'clair'.
}


function lireProduitsConsultes(): array
{
    $json = lireCookie('derniers_produits');//lit le cookie 'derniers_produits' et le deocde depuis le format jsonvers un tab php avec json_decode($json, true).
    $ids  = json_decode($json, true);   // décode le JSON en tableau

    if (!is_array($ids)) {
        return [];//si le cookie n'existe pas ou n'est pas un tableau, renvoie un tableau vide.
    }

    $propres = [];
    foreach ($ids as $id) {
        if (is_int($id) && $id > 0 && count($propres) < 3) {
            $propres[] = $id;
        }
    }
    return $propres;
}

function ajouterProduitConsulte(int $id): void //recupere la liste actuelle des produits consultes.
{
    $ids = lireProduitsConsultes();

    array_unshift($ids, $id);         //ajoute l'id du produit actul tout en tete de liste        
    $ids = array_values(array_unique($ids));   //supprime les doublons (si le client reconsulte un produit deja vu,il rmeonte en premiere position sans apparaitre 2 fois.
    while (count($ids) > 3) {           // si la liste depasse 3 elements, retiure le plus ancien a la fin.       
        array_pop($ids);
    }

    definirCookie('derniers_produits', json_encode($ids)); //re encode le tab en chaine json et sauvegarde le cookie.   
}

//bloc4: Validation & association automatique d'images
function champTexte(array $post, string $cle): string 
{
    $valeur = $post[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : ''; //verifie que la valeur est une chaine de caracteres, puis supprime les espaces en debut et fin. Si la valeur n'est pas une chaine, renvoie une chaine vide.
}

function validerProduit(array $post): array //this one dyal admin, ila dkhel une description twila il va recu "la descriptionest obligatoire ou 2000 max". sinon pour le nom pareil.
{
    $erreurs     = [];
    $nom         = champTexte($post, 'nom');
    $description = champTexte($post, 'description');
    $prixSaisi   = champTexte($post, 'prix');

    if ($nom === '' || mb_strlen($nom) > 150) {
        $erreurs[] = 'Le nom est obligatoire (150 caractères maximum).';
    }
    if ($description === '' || mb_strlen($description) > 2000) {
        $erreurs[] = 'La description est obligatoire (2000 caractères maximum).';
    }

   
    $prix = filter_var(str_replace(',', '.', $prixSaisi), FILTER_VALIDATE_FLOAT);//remplace la virgule par un point pour que filter_var puisse valider le prix comme un float. Si le prix n'est pas un nombre valide, $prix sera false. 
    if ($prix === false || $prix < 0 || $prix > 99999999.99) {
        $erreurs[] = 'Le prix doit être un nombre positif.';
        $prix = 0.0;
    }

    return [$erreurs, [
        'nom'         => $nom,
        'description' => $description,
        'prix'        => round($prix, 2),
        'prix_saisi'  => $prixSaisi,
    ]];
}
function urlImageProduit(string $nom): ?string //fonction qui renvoie l'URL de l'image du produit correspondant au nom donné, ou null si aucune image n'est trouvée.
{
    $slug = genererSlug($nom);

    foreach(['jpg', 'png', 'webp'] as $extention) {
        $chemin = 'images/produits/' . $slug .'.' . $extention;
        if (is_file(__DIR__.'/../' .$chemin)){
            return BASE_URL . $chemin;

        }
    }
    return null;
}