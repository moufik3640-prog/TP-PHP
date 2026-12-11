TP 02 — CAPTCHA PHP
===================

Fonctionnalités
- Deux modes (onglets) : code alphanumérique de 6 caractères OU calcul arithmétique (+, -, ×)
- Image générée en SVG par captcha.php (aucune extension GD requise), avec bruit et caractères déformés
- Bouton « Rafraîchir » : chaque appel à captcha.php génère un nouveau défi
- Stockage du défi dans $_SESSION (jamais envoyé au navigateur en clair)
- Vérification stricte avant le traitement du formulaire :
    * mode texte : sensible à la casse
    * mode calcul : résultat exact
- En cas d'échec : message d'erreur + nouveau défi automatique, valeurs saisies conservées
- Défi à usage unique (détruit après chaque tentative, anti-rejeu)
- Sorties échappées avec htmlspecialchars (protection XSS)

Lancement 
1. Ouvrir un terminal dans le dossier TP02_CAPTCHA
2. php -S localhost:8000
3. Ouvrir http://localhost:8000

