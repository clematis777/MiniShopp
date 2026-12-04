<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/fonctions.php';

$mode = $_GET['mode'] ?? '';
if ($mode === 'clair' || $mode === 'sombre') {
    definirCookie('theme', $mode);   
}

$retour = $_GET['retour'] ?? '';
if (!is_string($retour) || !str_starts_with($retour, BASE_URL)) {
    $retour = BASE_URL . 'index.php';
}
rediriger($retour);