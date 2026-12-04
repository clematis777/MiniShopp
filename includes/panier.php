<?php
declare(strict_types=1);

const MAX_QUANTITE = 99;   

function lirePanier(): array
{
    return $_SESSION['panier'] ?? [];//renvoie le contenu du panier stocké dans la session, ou un tableau vide si le panier n'existe pas encore.
}


function ajouterAuPanier(int $idProduit, int $quantite = 1): void
{
    $panier = lirePanier();

   
    $nouvelle = ($panier[$idProduit] ?? 0) + $quantite;

    $panier[$idProduit] = min($nouvelle, MAX_QUANTITE); 
    $_SESSION['panier'] = $panier;//met à jour le panier dans la session avec la nouvelle quantité, en s'assurant qu'elle ne dépasse pas MAX_QUANTITE.
}


function modifierQuantite(int $idProduit, int $quantite): void
{
    if ($quantite <= 0) {
        retirerDuPanier($idProduit);
        return;
    }
    if (isset($_SESSION['panier'][$idProduit])) {
        $_SESSION['panier'][$idProduit] = min($quantite, MAX_QUANTITE);//met à jour la quantité du produit dans le panier, en s'assurant qu'elle ne dépasse pas MAX_QUANTITE. Si le produit n'est pas déjà dans le panier, cette fonction ne fait rien. 
    }
}

//ca retire une produit du panier.
function retirerDuPanier(int $idProduit): void
{
    unset($_SESSION['panier'][$idProduit]);
}

//cavide le panier 
function viderPanier(): void
{
    $_SESSION['panier'] = [];
}

//nbre totale d'articles dans le panier
function nombreArticlesPanier(): int
{
    return array_sum(lirePanier());
}


function detailPanier(): array
{
    $lignes = [];

    foreach (lirePanier() as $idProduit => $quantite) { //parcours le panier et pour chaque produit, récupère les détails du produit à partir de la base de données en utilisant la fonction getProduitParId(). Si le produit existe, il calcule le sous-total (prix * quantité) et ajoute une ligne au tableau $lignes avec les informations du produit et le sous-total. Si le produit n'existe pas (par exemple, s'il a été supprimé de la base de données), il est retiré du panier.
        $produit = getProduitParId((int) $idProduit);

        if ($produit === null) {            
            retirerDuPanier((int) $idProduit);
            continue;
        }

        $prix = (float) $produit['prix'];
        $lignes[] = [
            'id'         => (int) $produit['id'],
            'nom'        => $produit['nom'],
            'prix'       => $prix,
            'quantite'   => (int) $quantite,
            'sous_total' => round($prix * $quantite, 2),
        ];
    }

    return $lignes;
}


function totalPanier(array $lignes): float
{
    return round(array_sum(array_column($lignes, 'sous_total')), 2);
}