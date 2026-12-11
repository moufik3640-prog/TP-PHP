<?php
session_start();

// Protection de la page : un visiteur non connecté retourne au login.
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$nom = $_SESSION['utilisateur_nom'] ?? 'Membre';
$email = $_SESSION['utilisateur_email'] ?? '';
$initiale = strtoupper(substr($nom, 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — SecureSpace</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="page">
    <header class="topbar">
        <a class="brand" href="profil.php"><span class="brand-icon">S</span><span>Secure<span class="brand-light">Space</span></span></a>
        <span class="top-label">ESPACE PRIVÉ</span>
    </header>

    <section class="profile-card">
        <div class="profile-banner"></div>
        <div class="profile-content">
            <div class="profile-avatar"><?= e($initiale) ?></div>
            <p class="eyebrow">Authentification réussie</p>
            <h1>Bienvenue, <span><?= e($nom) ?></span> !</h1>
            <p class="intro">Vous êtes connecté à votre espace membre sécurisé.</p>

            <div class="account-box">
                <div class="account-row"><span>Nom complet</span><strong><?= e($nom) ?></strong></div>
                <div class="account-row"><span>Adresse e-mail</span><strong><?= e($email) ?></strong></div>
                <div class="account-row"><span>État de session</span><strong class="status"><i></i> Connecté</strong></div>
            </div>

            <form action="logout.php" method="POST">
                <button type="submit" class="logout-button">Se déconnecter <span>↗</span></button>
            </form>
            <p class="private-note">Cette page est accessible uniquement après authentification.</p>
        </div>
    </section>
    <footer>SecureSpace <span>•</span> Votre espace personnel</footer>
</main>
</body>
</html>
