<?php
/**
 * Génère l'image du CAPTCHA en SVG (aucune extension GD nécessaire).
 * Chaque appel produit un NOUVEAU défi stocké en session.
 */
require __DIR__ . '/includes/functions.php';

$mode = captcha_mode();
$text = captcha_generate($mode);

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$w = 240;
$h = 80;
$colors = ['#4f46e5', '#7c3aed', '#0f766e', '#b45309', '#be123c', '#1d4ed8'];

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">';
echo '<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">'
   . '<stop offset="0" stop-color="#eef2ff"/><stop offset="1" stop-color="#fdf2f8"/></linearGradient></defs>';
echo '<rect width="100%" height="100%" rx="10" fill="url(#bg)"/>';

// Lignes parasites (brouillage)
for ($i = 0; $i < 7; $i++) {
    printf(
        '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="%d" opacity="0.45"/>',
        random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h),
        $colors[array_rand($colors)], random_int(1, 2)
    );
}
// Points parasites
for ($i = 0; $i < 40; $i++) {
    printf('<circle cx="%d" cy="%d" r="1.5" fill="%s" opacity="0.5"/>',
        random_int(0, $w), random_int(0, $h), $colors[array_rand($colors)]);
}

// Caractères avec rotation et décalage aléatoires
$chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
$n     = count($chars);
$step  = ($w - 30) / max($n, 1);
foreach ($chars as $i => $c) {
    $x   = 18 + $i * $step;
    $y   = ($h / 2) + 10 + random_int(-6, 6);
    $rot = random_int(-22, 22);
    printf(
        '<text x="%.1f" y="%d" font-family="Courier New, monospace" font-size="%d" font-weight="bold" fill="%s" transform="rotate(%d %.1f %d)">%s</text>',
        $x, $y, random_int(30, 38), $colors[array_rand($colors)], $rot, $x, $y, htmlspecialchars($c, ENT_XML1)
    );
}
// Ligne barrant le texte
printf('<path d="M0 %d Q %d %d %d %d" stroke="%s" stroke-width="2" fill="none" opacity="0.6"/>',
    random_int(20, 60), $w / 2, random_int(0, $h), $w, random_int(20, 60), $colors[array_rand($colors)]);

echo '</svg>';
