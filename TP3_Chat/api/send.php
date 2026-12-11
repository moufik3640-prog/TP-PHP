<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

if (empty($_SESSION['pseudo'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Veuillez choisir un pseudonyme.']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Requête invalide. Actualisez la page.']);
    exit;
}

$contenu = trim($_POST['contenu'] ?? '');
if ($contenu === '' || mb_strlen($contenu) > 1000) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Le message doit contenir entre 1 et 1000 caractères.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (:pseudo, :contenu)');
    $stmt->execute([
        ':pseudo' => $_SESSION['pseudo'],
        ':contenu' => $contenu
    ]);

    echo json_encode(['success' => true, 'message' => 'Message envoyé.'], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l’enregistrement du message.']);
}
