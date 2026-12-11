<?php
$uploadDir = __DIR__ . '/uploads/';
$file = $_GET['file'] ?? '';

if (!preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif|webp|pdf|txt|doc|docx)$/', $file)) {
    http_response_code(400);
    exit('Nom de fichier invalide.');
}

$path = $uploadDir . $file;
if (!is_file($path)) {
    http_response_code(404);
    exit('Fichier introuvable.');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
$allowedMimes = [
    'image/jpeg', 'image/png', 'image/gif', 'image/webp',
    'application/pdf', 'text/plain', 'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/zip', 'application/octet-stream', 'application/CDFV2',
    'application/x-ole-storage'
];

if (!in_array($mime, $allowedMimes, true)) {
    http_response_code(415);
    exit('Type de fichier non pris en charge.');
}

$inline = isset($_GET['inline']) && str_starts_with($mime, 'image/');
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $file . '"');
readfile($path);
exit;
