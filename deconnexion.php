<?php
declare(strict_types=1); 
require_once __DIR__ . '/includes/auth.php';

deconnecterUtilisateur();
rediriger(BASE_URL . 'connexion.php');