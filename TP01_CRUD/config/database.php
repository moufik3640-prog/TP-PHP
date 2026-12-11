<?php

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;          
const DB_NAME = 'tp_crud';
const DB_USER = 'root';
const DB_PASS = '78789800';            

const DEBUG = true;            

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    $msg = $e->getMessage();
    $hint = 'Vérifiez config/database.php et importez database.sql.';
    if (stripos($msg, 'could not find driver') !== false) {
        $hint = 'Le pilote PDO MySQL est absent : activez extension=pdo_mysql dans php.ini.';
    } elseif (stripos($msg, 'Access denied') !== false) {
        $hint = 'Utilisateur ou mot de passe incorrect : corrigez DB_USER / DB_PASS.';
    } elseif (stripos($msg, 'Unknown database') !== false) {
        $hint = 'La base tp_crud n\'existe pas : exécutez database.sql dans MySQL Workbench.';
    } elseif (stripos($msg, 'refused') !== false || stripos($msg, 'No connection') !== false) {
        $hint = 'Le serveur MySQL n\'est pas démarré ou le port DB_PORT est incorrect.';
    }
    echo '<div style="font-family:sans-serif;max-width:640px;margin:40px auto;padding:20px;border:1px solid #fca5a5;background:#fef2f2;border-radius:10px;color:#991b1b">';
    echo '<h2 style="margin-top:0">Erreur de connexion à la base de données</h2>';
    echo '<p>' . htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') . '</p>';
    if (DEBUG) {
        echo '<p><small>Détail technique : ' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</small></p>';
    }
    echo '</div>';
    exit;
}
