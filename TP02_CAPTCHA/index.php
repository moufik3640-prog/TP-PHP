<?php
require __DIR__ . '/includes/functions.php';

$mode   = captcha_mode();
$errors = [];
$data   = ['nom' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom'     => trim($_POST['nom'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
    ];

    if ($data['nom'] === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Adresse e-mail invalide.';
    }
    if ($data['message'] === '') {
        $errors['message'] = 'Le message est obligatoire.';
    }

    // Vérification du CAPTCHA avant tout traitement du formulaire
    if (!captcha_verify($_POST['captcha'] ?? '')) {
        $errors['captcha'] = $mode === 'math'
            ? 'Résultat incorrect. Un nouveau calcul a été généré.'
            : 'Code incorrect (attention aux majuscules/minuscules). Un nouveau code a été généré.';
    }

    if (!$errors) {
        $_SESSION['recap'] = $data;      // traitement réel (e-mail, base...) à placer ici
        redirect('index.php?mode=' . $mode . '&ok=1');
    }
}

$recap = null;
if (isset($_GET['ok']) && isset($_SESSION['recap'])) {
    $recap = $_SESSION['recap'];
    unset($_SESSION['recap']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 02 - CAPTCHA</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar__inner">
        <span class="brand">TP 02 · CAPTCHA PHP</span>
    </div>
</header>

<main class="container">
<?php if ($recap): ?>
    <div class="card confirm">
        <div class="alert alert--success" role="alert">✔ Vérification réussie : message envoyé par un humain !</div>
        <ul class="recap">
            <li><span>Nom</span><strong><?= e($recap['nom']) ?></strong></li>
            <li><span>E-mail</span><strong><?= e($recap['email']) ?></strong></li>
            <li><span>Message</span><strong><?= nl2br(e($recap['message'])) ?></strong></li>
        </ul>
        <a class="btn btn--primary" href="index.php?mode=<?= e($mode) ?>">Envoyer un autre message</a>
    </div>
<?php else: ?>
    <div class="page-head"><h1>Formulaire de contact protégé</h1></div>

    <div class="tabs">
        <a class="tab <?= $mode === 'text' ? 'tab--active' : '' ?>" href="?mode=text">Code alphanumérique</a>
        <a class="tab <?= $mode === 'math' ? 'tab--active' : '' ?>" href="?mode=math">Calcul arithmétique</a>
    </div>

    <form method="post" action="index.php?mode=<?= e($mode) ?>" class="card form" novalidate>
        <div class="form__row">
            <div class="field <?= isset($errors['nom']) ? 'field--error' : '' ?>">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= e($data['nom']) ?>" required>
                <?php if (isset($errors['nom'])): ?><small class="error"><?= e($errors['nom']) ?></small><?php endif; ?>
            </div>
            <div class="field <?= isset($errors['email']) ? 'field--error' : '' ?>">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" required>
                <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
            </div>
        </div>

        <div class="field <?= isset($errors['message']) ? 'field--error' : '' ?>">
            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="4" required><?= e($data['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><small class="error"><?= e($errors['message']) ?></small><?php endif; ?>
        </div>

        <div class="captcha <?= isset($errors['captcha']) ? 'field--error' : '' ?>">
            <label for="captcha">
                <?= $mode === 'math' ? 'Résolvez le calcul *' : 'Recopiez le code affiché *' ?>
            </label>
            <div class="captcha__box">
                <img id="captcha-img" src="captcha.php?mode=<?= e($mode) ?>&amp;t=<?= time() ?>" alt="Image CAPTCHA" width="240" height="80">
                <button type="button" id="captcha-refresh" class="btn btn--ghost" title="Générer un nouveau défi">↻ Rafraîchir</button>
            </div>
            <input type="text" id="captcha" name="captcha" autocomplete="off" required
                   placeholder="<?= $mode === 'math' ? 'Votre résultat' : 'Code (majuscules/minuscules respectées)' ?>">
            <?php if (isset($errors['captcha'])): ?><small class="error"><?= e($errors['captcha']) ?></small><?php endif; ?>
        </div>

        <div class="form__actions">
            <button type="submit" class="btn btn--primary">Envoyer</button>
        </div>
    </form>
<?php endif; ?>
</main>

<footer class="footer">
    <div class="container">Développement Web Dynamique — PHP &amp; MySQL · TP 02 : CAPTCHA</div>
</footer>

<script>
// Rafraîchit l'image : chaque appel à captcha.php génère un nouveau défi en session
const img = document.getElementById('captcha-img');
const btn = document.getElementById('captcha-refresh');
if (img && btn) {
    btn.addEventListener('click', () => {
        img.src = 'captcha.php?mode=<?= e($mode) ?>&t=' + Date.now();
        document.getElementById('captcha').value = '';
        document.getElementById('captcha').focus();
    });
}
</script>
</body>
</html>
