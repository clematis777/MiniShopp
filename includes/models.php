<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

function trouverUtilisateurParEmail(string $email): ?array
{
    $stmt = getPdo()->prepare( //utilise des requtes preparees pour eviter les injections SQL
        'SELECT id, nom, email, mot_de_passe, role FROM utilisateurs WHERE email = :email'
    );
    $stmt->execute(['email' => $email]);

    return $stmt->fetch() ?: null;   } //extraction avec pdo (objet) et renvoie un tableau associatif ou null si aucun utilisateur n'est trouvé. Le ?: est un opérateur ternaire qui retourne la valeur de gauche si elle est vraie, sinon retourne la valeur de droite (ici null).

function creerUtilisateur(string $nom, string $email, string $motDePasseHache): int
{
    $stmt = getPdo()->prepare(
        "INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
         VALUES (:nom, :email, :hash, 'client')"
    );
    $stmt->execute(['nom' => $nom, 'email' => $email, 'hash' => $motDePasseHache]);

    return (int) getPdo()->lastInsertId();}

function getProduits(string $recherche = ''): array
{
    if ($recherche === '') {
        return getPdo()->query('SELECT id, nom, description, prix FROM produits ORDER BY nom')->fetchAll();
    }
    $motCle = '%' . mb_strtolower($recherche, 'UTF-8') . '%';

    $stmt = getPdo()->prepare(
        'SELECT id, nom, description, prix
         FROM produits
         WHERE LOWER(nom) LIKE :mot_nom OR LOWER(description) LIKE :mot_desc
         ORDER BY nom'
    );
    $stmt->execute(['mot_nom' => $motCle, 'mot_desc' => $motCle]);

    return $stmt->fetchAll();
}

function getProduitParId(int $id): ?array 
{
    $stmt = getPdo()->prepare('SELECT id, nom, description, prix FROM produits WHERE id = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->fetch() ?: null; //renvoie un tableau associatif ou null si aucun produit n'est trouvé. Le ?: est un opérateur ternaire qui retourne la valeur de gauche si elle est vraie, sinon retourne la valeur de droite (ici null).
}


function creerCommande(int $utilisateurId, array $lignes, float $total): int
{
    $pdo = getPdo();

    try {
        $pdo->beginTransaction();   //démarre une transaction pour s'assurer que toutes les opérations de création de commande et de lignes de commande sont atomiques. Si une erreur se produit, la transaction sera annulée.
        
        $stmt = $pdo->prepare( //prépare une requête SQL pour insérer une nouvelle commande dans la table "commandes"
            'INSERT INTO commandes (utilisateur_id, total) VALUES (:utilisateur, :total)'
        );
        $stmt->execute([ 
            'utilisateur' => $utilisateurId,
            'total'       => number_format($total, 2, '.', ''),
        ]);
        $commandeId = (int) $pdo->lastInsertId(); //récupère l'ID de la commande nouvellement créée pour l'utiliser lors de l'insertion des lignes de commande.

        $stmtLigne = $pdo->prepare(
            'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
             VALUES (:commande, :produit, :quantite, :prix)'
        );
        foreach ($lignes as $ligne) {
            $stmtLigne->execute([
                'commande' => $commandeId,
                'produit'  => $ligne['id'],
                'quantite' => $ligne['quantite'],
                'prix'     => number_format($ligne['prix'], 2, '.', ''),  
            ]);
        }

        $pdo->commit();            
        return $commandeId;

    } catch (PDOException $e) { //en cas d'erreur, annule la transaction et relance l'exception pour être gérée ailleurs
        if ($pdo->inTransaction()) {
            $pdo->rollBack();  
        }     
        throw $e;          //relance l'exception pour être gérée ailleurs        
    }
}


function getCommandesUtilisateur(int $utilisateurId): array //renvoie un tableau de commandes pour un utilisateur donné, triées par date de création décroissante
{
    $stmt = getPdo()->prepare(
        'SELECT id, total, created_at FROM commandes
         WHERE utilisateur_id = :utilisateur
         ORDER BY created_at DESC, id DESC'
    );
    $stmt->execute(['utilisateur' => $utilisateurId]);

    return $stmt->fetchAll();
}

function getLignesCommande(int $commandeId): array
{
    $stmt = getPdo()->prepare(
        'SELECT p.nom, l.quantite, l.prix_unitaire
         FROM lignes_commande l
         JOIN produits p ON p.id = l.produit_id
         WHERE l.commande_id = :commande'
    );
    $stmt->execute(['commande' => $commandeId]);

    return $stmt->fetchAll();
}
function creerProduit(string $nom, string $description, float $prix): int //CRUD, fonction pour créer un produit dans la base de données. Elle prend en paramètres le nom, la description et le prix du produit, et renvoie l'ID du produit nouvellement créé.
{
    $stmt = getPdo()->prepare(
        'INSERT INTO produits (nom, description, prix) VALUES (:nom, :description, :prix)'
    );
    $stmt->execute([
        'nom'         => $nom,
        'description' => $description,
        'prix'        => number_format($prix, 2, '.', ''),
    ]);
    return (int) getPdo()->lastInsertId();
}

function modifierProduit(int $id, string $nom, string $description, float $prix): void
{
    $stmt = getPdo()->prepare(
        'UPDATE produits SET nom = :nom, description = :description, prix = :prix WHERE id = :id'
    );
    $stmt->execute([
        'nom'         => $nom,
        'description' => $description,
        'prix'        => number_format($prix, 2, '.', ''),
        'id'          => $id,
    ]);
}


function supprimerProduit(int $id): bool
{
    try {
        $stmt = getPdo()->prepare('DELETE FROM produits WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {   
            return false;
        }
        throw $e;        //                  
    }
}