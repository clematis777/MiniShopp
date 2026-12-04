<?php
declare(strict_types=1);

function getPdo(): PDO //fonction qui renvoie la connexion a la base de donnees // php data objects
{
    static $pdo = null; //ici on conserve la connexion a la base de donnees en utilisant le mot cle static pour que la variable $pdo conserve sa valeur entre les appels de la fonction getPdo(). Cela permet d'éviter de créer une nouvelle connexion à chaque fois que la fonction est appelée, ce qui peut être coûteux en termes de performances. En utilisant static, la connexion à la base de données est établie une seule fois et réutilisée pour les appels suivants, améliorant ainsi l'efficacité de l'application.

    if ($pdo === null) {
        $host    = 'localhost';
        $dbname  = 'minishop';
        $user    = 'root';
        $pass    = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset"; //decrit a PDO ou se connecter: type de base, serveur , nom de la base, encodage

        $options = [
            PDO::ATTR_ERRMODE=> PDO::ERRMODE_EXCEPTION, // une erreur sql lance une exception qu'on peut attraper avec try/catch
            PDO::ATTR_DEFAULT_FETCH_MODE=> PDO::FETCH_ASSOC, // chaque ligne lue est un tableau associatif $ligne['nom']
            PDO::ATTR_EMULATE_PREPARES=> false, // MySQL prepare vraiment la requete et recoit les valuers a part: meilleure protection contre l'injection SQL. 
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options); //essaie de se connecter, en cas d'echec, execute le
        } catch (PDOException $e) {
            error_log('Connexion BD impossible : ' . $e->getMessage()); //this makes sure that the error is not displayed in the screen  but is logged in the server's error log.
            http_response_code(500); //dit au nav (erreur serveur) et arrete avec un message simple
            exit('Service temporairement indisponible.');
        }
    }

    return $pdo; //renvoie la connexion a la page qui l'a demandee
}