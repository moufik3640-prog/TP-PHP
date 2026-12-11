<?php
session_start();

/** Échappement des sorties (protection XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Mode du CAPTCHA demandé : "text" (alphanumérique) ou "math" (calcul). */
function captcha_mode(): string
{
    $mode = $_GET['mode'] ?? 'text';
    return $mode === 'math' ? 'math' : 'text';
}

/**
 * Génère un nouveau défi, le stocke dans $_SESSION et retourne le texte à afficher.
 * - text : 6 caractères alphanumériques (sensible à la casse)
 * - math : opération arithmétique simple (résultat exact attendu)
 */
function captcha_generate(string $mode): string
{
    if ($mode === 'math') {
        $a  = random_int(2, 12);
        $b  = random_int(2, 9);
        $op = ['+', '-', '×'][random_int(0, 2)];
        if ($op === '-' && $b > $a) {
            [$a, $b] = [$b, $a];            // résultat toujours positif
        }
        $answer = match ($op) {
            '+'     => $a + $b,
            '-'     => $a - $b,
            default => $a * $b,
        };
        $_SESSION['captcha'] = ['mode' => 'math', 'answer' => (string) $answer];
        return "$a $op $b = ?";
    }

    // Alphabet sans caractères ambigus (0/O, 1/l/I)
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    $_SESSION['captcha'] = ['mode' => 'text', 'answer' => $code];
    return $code;
}

/**
 * Vérification stricte. Le défi est à usage unique : il est détruit
 * dès la première tentative (réussie ou non) pour empêcher le rejeu.
 */
function captcha_verify(string $input): bool
{
    $stored = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']);

    if (!$stored) {
        return false;
    }
    $input = trim($input);
    if ($stored['mode'] === 'math') {
        return preg_match('/^-?\d+$/', $input) === 1 && $input === $stored['answer'];
    }
    return hash_equals($stored['answer'], $input);   // sensible à la casse
}
