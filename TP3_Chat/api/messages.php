<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['pseudo'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Veuillez choisir un pseudonyme.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    // On récupère les 50 derniers messages, puis on inverse le résultat
    // pour les afficher du plus ancien au plus récent.
    $stmt = $pdo->query(
        'SELECT id, pseudo, contenu, date_envoi
         FROM (SELECT id, pseudo, contenu, date_envoi
               FROM messages ORDER BY id DESC LIMIT 50) AS derniers
         ORDER BY id ASC'
    );

    $messages = [];
    foreach ($stmt->fetchAll() as $message) {
        $date = new DateTime($message['date_envoi']);
        $message['date_formatee'] = $date->format('d/m/Y à H:i');
        $messages[] = $message;
    }

    echo json_encode(['success' => true, 'messages' => $messages], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des messages.']);
}
