<?php
session_start();

// Vider les variables de session.
$_SESSION = [];

// Supprimer le cookie de session s'il est utilisé.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Détruire la session puis retourner à la page de connexion.
session_destroy();
header('Location: index.php');
exit;
