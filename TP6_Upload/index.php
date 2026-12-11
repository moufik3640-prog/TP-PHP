<?php
session_start();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$messages = [];
$errors = [];

$uploadDir = __DIR__ . '/uploads/';
$maxSize = 5 * 1024 * 1024; // 5 Mo

$allowed = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'gif'  => ['image/gif'],
    'webp' => ['image/webp'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
    'doc'  => ['application/msword', 'application/CDFV2', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document',
               'application/zip', 'application/octet-stream']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Requête invalide. Veuillez actualiser la page.';
    } elseif (!isset($_FILES['fichier'])) {
        $errors[] = 'Aucun fichier reçu.';
    } else {
        $file = $_FILES['fichier'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée par PHP.',
                UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale du formulaire.',
                UPLOAD_ERR_PARTIAL => 'Le fichier a été téléversé partiellement.',
                UPLOAD_ERR_NO_FILE => 'Veuillez sélectionner un fichier.',
                UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire est introuvable sur le serveur.',
                UPLOAD_ERR_CANT_WRITE => 'Impossible d’écrire le fichier sur le serveur.',
                UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu le téléversement.'
            ];
            $errors[] = $errorMessages[$file['error']] ?? 'Une erreur inconnue est survenue.';
        } elseif ($file['size'] <= 0 || $file['size'] > $maxSize) {
            $errors[] = 'La taille du fichier doit être comprise entre 1 octet et 5 Mo.';
        } else {
            $originalName = basename($file['name']);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!array_key_exists($extension, $allowed)) {
                $errors[] = 'Extension non autorisée. Formats acceptés : JPG, PNG, GIF, WEBP, PDF, TXT, DOC et DOCX.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                if (!in_array($mime, $allowed[$extension], true)) {
                    $errors[] = 'Le type réel du fichier ne correspond pas à son extension.';
                } elseif (!is_uploaded_file($file['tmp_name'])) {
                    $errors[] = 'Le fichier reçu n’est pas un téléversement valide.';
                } else {
                    // Nom généré par le serveur : pas d'écrasement et pas de nom fourni par le visiteur.
                    $newName = bin2hex(random_bytes(16)) . '.' . $extension;
                    $destination = $uploadDir . $newName;

                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        $messages[] = 'Fichier téléversé avec succès.';
                    } else {
                        $errors[] = 'Le serveur n’a pas pu enregistrer le fichier.';
                    }
                }
            }
        }
    }
}

// Suppression d'un fichier par requête POST et jeton CSRF.
if (isset($_POST['supprimer'])) {
    $token = $_POST['csrf_token'] ?? '';
    $nom = $_POST['nom_fichier'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Requête de suppression invalide.';
    } elseif (!preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif|webp|pdf|txt|doc|docx)$/', $nom)) {
        $errors[] = 'Nom de fichier invalide.';
    } elseif (is_file($uploadDir . $nom) && unlink($uploadDir . $nom)) {
        $messages[] = 'Fichier supprimé avec succès.';
    } else {
        $errors[] = 'Impossible de supprimer ce fichier.';
    }
}

$filesList = [];
foreach (glob($uploadDir . '*') as $path) {
    if (is_file($path) && !in_array(basename($path), ['.htaccess', 'index.html'], true)) {
        $filesList[] = [
            'name' => basename($path),
            'size' => filesize($path),
            'date' => filemtime($path),
            'extension' => strtolower(pathinfo($path, PATHINFO_EXTENSION))
        ];
    }
}
usort($filesList, fn($a, $b) => $b['date'] <=> $a['date']);

function formatSize($bytes) {
    if ($bytes >= 1024 * 1024) return number_format($bytes / (1024 * 1024), 2) . ' Mo';
    if ($bytes >= 1024) return number_format($bytes / 1024, 1) . ' Ko';
    return $bytes . ' octets';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP06 — Gestion des fichiers</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="page">
    <header class="topbar">
        <a class="brand" href="index.php"><span class="brand-icon">U</span><span>Upload<span class="brand-light">Space</span></span></a>
        <span class="top-label">TP 06 · PHP</span>
    </header>

    <section class="hero">
        <div class="hero-icon">↥</div>
        <p class="eyebrow">Gestionnaire de fichiers</p>
        <h1>Vos fichiers,<br><span>en un seul endroit.</span></h1>
        <p class="intro">Téléversez, consultez et gérez vos documents en toute simplicité.</p>
    </section>

    <section class="upload-card">
        <div class="section-heading">
            <div><h2>Ajouter un fichier</h2><p>Choisissez un document depuis votre appareil.</p></div>
            <span class="limit-badge">Max. 5 Mo</span>
        </div>

        <?php foreach ($messages as $message): ?>
            <div class="notice success"><?= e($message) ?></div>
        <?php endforeach; ?>
        <?php foreach ($errors as $error): ?>
            <div class="notice error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data" class="upload-form">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <label class="file-picker" for="fichier">
                <span class="upload-symbol">＋</span>
                <strong id="file-label">Cliquez pour choisir un fichier</strong>
                <small>JPG, PNG, GIF, WEBP, PDF, TXT, DOC, DOCX</small>
                <input type="file" name="fichier" id="fichier" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.doc,.docx" required>
            </label>
            <button type="submit" class="submit-button">Téléverser le fichier <span>→</span></button>
        </form>
        <p class="security-note"><span>✓</span> Les extensions, le type MIME et la taille sont vérifiés côté serveur.</p>
    </section>

    <section class="files-section">
        <div class="section-heading">
            <div><h2>Fichiers téléversés</h2><p><?= count($filesList) ?> fichier(s) disponible(s)</p></div>
            <span class="folder-icon">▤</span>
        </div>

        <?php if (empty($filesList)): ?>
            <div class="empty-state"><div>▧</div><strong>Aucun fichier pour le moment</strong><p>Les fichiers que vous téléversez apparaîtront ici.</p></div>
        <?php else: ?>
            <div class="file-grid">
                <?php foreach ($filesList as $file): ?>
                    <article class="file-card">
                        <?php if (in_array($file['extension'], ['jpg','jpeg','png','gif','webp'], true)): ?>
                            <a class="preview" href="download.php?file=<?= rawurlencode($file['name']) ?>" target="_blank">
                                <img src="download.php?file=<?= rawurlencode($file['name']) ?>&amp;inline=1" alt="Aperçu de l’image">
                            </a>
                        <?php else: ?>
                            <div class="document-preview"><span><?= e(strtoupper($file['extension'])) ?></span></div>
                        <?php endif; ?>
                        <div class="file-info">
                            <strong><?= e($file['name']) ?></strong>
                            <small><?= e(formatSize($file['size'])) ?> · <?= date('d/m/Y H:i', $file['date']) ?></small>
                        </div>
                        <div class="file-actions">
                            <a href="download.php?file=<?= rawurlencode($file['name']) ?>">Télécharger</a>
                            <form method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce fichier ?');">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="nom_fichier" value="<?= e($file['name']) ?>">
                                <button type="submit" name="supprimer" value="1">Supprimer</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <footer>UploadSpace <span>•</span> Réalisé avec PHP, HTML et CSS</footer>
</main>
<script>
const input = document.getElementById('fichier');
const label = document.getElementById('file-label');
input.addEventListener('change', () => {
    label.textContent = input.files.length ? input.files[0].name : 'Cliquez pour choisir un fichier';
});
</script>
</body>
</html>
