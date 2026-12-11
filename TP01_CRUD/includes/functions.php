<?php
session_start();

const FILIERES = [
    'Génie Informatique',
    'Génie Industriel',
    'Génie Civil',
    'Génie Électrique',
    'Réseaux et Télécommunications',
];

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token): bool
{
    return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function student_input(array $source): array
{
    return [
        'nom'       => trim($source['nom'] ?? ''),
        'prenom'    => trim($source['prenom'] ?? ''),
        'email'     => trim($source['email'] ?? ''),
        'telephone' => trim($source['telephone'] ?? ''),
        'filiere'   => trim($source['filiere'] ?? ''),
    ];
}

function student_validate(PDO $pdo, array $d, ?int $excludeId = null): array
{
    $errors = [];

    if ($d['nom'] === '' || mb_strlen($d['nom']) > 60) {
        $errors['nom'] = 'Le nom est obligatoire (60 caractères max).';
    }
    if ($d['prenom'] === '' || mb_strlen($d['prenom']) > 60) {
        $errors['prenom'] = 'Le prénom est obligatoire (60 caractères max).';
    }
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Adresse e-mail invalide.';
    } else {
        $sql = 'SELECT COUNT(*) FROM etudiants WHERE email = :email';
        $params = [':email' => $d['email']];
        if ($excludeId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }
    if ($d['telephone'] !== '' && !preg_match('/^[0-9+\s]{8,20}$/', $d['telephone'])) {
        $errors['telephone'] = 'Téléphone invalide (chiffres, espaces ou + uniquement).';
    }
    if (!in_array($d['filiere'], FILIERES, true)) {
        $errors['filiere'] = 'Veuillez choisir une filière valide.';
    }
    return $errors;
}

function sort_link(string $col, string $label, string $sort, string $dir, string $q): string
{
    $newDir = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow  = $sort === $col ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    $url    = '?' . http_build_query(['q' => $q, 'sort' => $col, 'dir' => $newDir]);
    return '<a href="' . e($url) . '">' . e($label) . $arrow . '</a>';
}
