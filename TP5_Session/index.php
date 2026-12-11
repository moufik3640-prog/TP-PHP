<?php
session_start();

if (isset($_SESSION['utilisateur_id'])) {
    header('Location: profil.php');
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
        $erreur = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez saisir une adresse e-mail valide.';
    } else {
        require_once __DIR__ . '/config/database.php';

        $stmt = $pdo->prepare('SELECT id, nom, email, mot_de_passe FROM utilisateurs WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
            $_SESSION['utilisateur_email'] = $utilisateur['email'];

            header('Location: profil.php');
            exit;
        } else {
            $erreur = 'Adresse e-mail ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP05 — Connexion</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="page">
    <header class="topbar">
        <a class="brand" href="index.php"><span class="brand-icon">S</span><span>Secure<span class="brand-light">Space</span></span></a>
        <span class="top-label">TP 05 · PHP &amp; MySQL</span>
    </header>

    <section class="login-card">
        <div class="lock-icon">⌑</div>
        <p class="eyebrow">Espace membre sécurisé</p>
        <h1>Bon retour !</h1>
        <p class="intro">Connectez-vous pour accéder à votre espace personnel.</p>

        <?php if ($erreur !== ''): ?>
            <div class="alert"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nom@exemple.com" autocomplete="username" required>
            </div>
            <div class="field">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe" autocomplete="current-password" required>
            </div>
            <button type="submit" class="submit-button">Se connecter <span>→</span></button>
        </form>
        <div class="demo-info">
            <strong>Compte de démonstration</strong>
            <span>E-mail : demo@exemple.com</span>
            <span>Mot de passe : Demo@1234</span>
        </div>
    </section>
    <footer>SecureSpace <span>•</span> Authentification avec PHP, sessions et MySQL</footer>
</main>
</body>
</html>
