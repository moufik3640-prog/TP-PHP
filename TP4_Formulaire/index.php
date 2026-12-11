<?php

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$valeurs = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'telephone' => ''
];

$erreurs = [];
$envoye = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $valeur) {
        $valeurs[$champ] = trim($_POST[$champ] ?? '');
    }

    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Vérification du nom.
    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match("/^[\p{L}\s'-]{2,50}$/u", $valeurs['nom'])) {
        $erreurs['nom'] = 'Le nom doit contenir entre 2 et 50 lettres.';
    }

    // Vérification du prénom.
    if ($valeurs['prenom'] === '') {
        $erreurs['prenom'] = 'Le prénom est obligatoire.';
    } elseif (!preg_match("/^[\p{L}\s'-]{2,50}$/u", $valeurs['prenom'])) {
        $erreurs['prenom'] = 'Le prénom doit contenir entre 2 et 50 lettres.';
    }

    // Vérification de l'adresse e-mail.
    if ($valeurs['email'] === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Veuillez saisir une adresse e-mail valide.";
    }

    // Vérification du téléphone (facultatif).
    if ($valeurs['telephone'] !== '' &&
        !preg_match('/^[0-9+\s().-]{8,20}$/', $valeurs['telephone'])) {
        $erreurs['telephone'] = 'Le numéro de téléphone n’est pas valide.';
    }

    // Mot de passe : au moins 8 caractères, une majuscule,
    // une minuscule et un chiffre.
    if ($password === '') {
        $erreurs['password'] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($password) < 8 ||
              !preg_match('/[A-Z]/', $password) ||
              !preg_match('/[a-z]/', $password) ||
              !preg_match('/[0-9]/', $password)) {
        $erreurs['password'] = '8 caractères minimum avec une majuscule, une minuscule et un chiffre.';
    }

    if ($confirmation === '') {
        $erreurs['confirmation'] = 'Veuillez confirmer votre mot de passe.';
    } elseif ($password !== $confirmation) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (empty($erreurs)) {
        $envoye = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP04 — Formulaire d'inscription</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="page">
    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="brand-icon">F</span>
            <span>Form<span class="brand-light">Plus</span></span>
        </a>
        <span class="top-label">TP 04 · PHP &amp; MySQL</span>
    </header>

    <section class="form-card">
        <div class="card-heading">
            <div class="heading-icon">✦</div>
            <p class="eyebrow">Création de compte</p>
            <h1>Inscription</h1>
            <p class="intro">Remplissez les informations ci-dessous pour créer votre compte.</p>
        </div>

        <?php if ($envoye): ?>
            <div class="success-box">
                <div class="success-icon">✓</div>
                <h2>Inscription validée !</h2>
                <p>Les informations saisies ont été vérifiées avec succès.</p>
            </div>

            <div class="recap">
                <h3>Récapitulatif de vos informations</h3>
                <div class="recap-row"><span>Nom</span><strong><?= e($valeurs['nom']) ?></strong></div>
                <div class="recap-row"><span>Prénom</span><strong><?= e($valeurs['prenom']) ?></strong></div>
                <div class="recap-row"><span>E-mail</span><strong><?= e($valeurs['email']) ?></strong></div>
                <div class="recap-row"><span>Téléphone</span><strong><?= e($valeurs['telephone'] !== '' ? $valeurs['telephone'] : 'Non renseigné') ?></strong></div>
                <div class="safe-note">Pour des raisons de sécurité, le mot de passe n'est jamais affiché.</div>
            </div>
            <a class="secondary-button" href="index.php">Retour au formulaire</a>

        <?php else: ?>
            <?php if (!empty($erreurs)): ?>
                <div class="global-error">Certains champs contiennent des erreurs. Veuillez les corriger.</div>
            <?php endif; ?>

            <form method="POST" action="index.php" novalidate>
                <div class="form-grid">
                    <div class="field">
                        <label for="nom">Nom <span>*</span></label>
                        <input type="text" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>" placeholder="Votre nom" required>
                        <?php if (isset($erreurs['nom'])): ?><small class="error"><?= e($erreurs['nom']) ?></small><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="prenom">Prénom <span>*</span></label>
                        <input type="text" id="prenom" name="prenom" value="<?= e($valeurs['prenom']) ?>" placeholder="Votre prénom" required>
                        <?php if (isset($erreurs['prenom'])): ?><small class="error"><?= e($erreurs['prenom']) ?></small><?php endif; ?>
                    </div>

                    <div class="field full">
                        <label for="email">Adresse e-mail <span>*</span></label>
                        <input type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" placeholder="exemple@email.com" required>
                        <?php if (isset($erreurs['email'])): ?><small class="error"><?= e($erreurs['email']) ?></small><?php endif; ?>
                    </div>

                    <div class="field full">
                        <label for="telephone">Téléphone <small>(facultatif)</small></label>
                        <input type="tel" id="telephone" name="telephone" value="<?= e($valeurs['telephone']) ?>" placeholder="+212 6 00 00 00 00">
                        <?php if (isset($erreurs['telephone'])): ?><small class="error"><?= e($erreurs['telephone']) ?></small><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="password">Mot de passe <span>*</span></label>
                        <input type="password" id="password" name="password" placeholder="8 caractères minimum" required>
                        <?php if (isset($erreurs['password'])): ?><small class="error"><?= e($erreurs['password']) ?></small><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="confirmation">Confirmer le mot de passe <span>*</span></label>
                        <input type="password" id="confirmation" name="confirmation" placeholder="Répétez le mot de passe" required>
                        <?php if (isset($erreurs['confirmation'])): ?><small class="error"><?= e($erreurs['confirmation']) ?></small><?php endif; ?>
                    </div>
                </div>

                <p class="required-note"><span>*</span> Champs obligatoires</p>
                <button type="submit" class="submit-button">Valider l'inscription <span>→</span></button>
            </form>
        <?php endif; ?>
    </section>

    <footer>FormPlus <span>•</span> Réalisé avec PHP, HTML et CSS</footer>
</main>
</body>
</html>
