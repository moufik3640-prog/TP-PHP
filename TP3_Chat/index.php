<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['choisir_pseudo'])) {
    $pseudo = trim($_POST['pseudo'] ?? '');

    if ($pseudo !== '' && mb_strlen($pseudo) <= 30) {
        $_SESSION['pseudo'] = $pseudo;
        header('Location: index.php');
        exit;
    }

    $erreur_pseudo = "Le pseudonyme est obligatoire et ne doit pas dépasser 30 caractères.";
}

$pseudoActuel = $_SESSION['pseudo'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP03 — Mini Chat</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page">
        <header class="topbar">
            <a class="brand" href="index.php">
                <span class="brand-icon">C</span>
                <span>Mini<span class="brand-light">Chat</span></span>
            </a>
            <span class="top-label">TP 03 · PHP &amp; MySQL</span>
        </header>

        <?php if ($pseudoActuel === ''): ?>
            <section class="welcome-card">
                <div class="welcome-symbol">✦</div>
                <p class="eyebrow">Bienvenue dans le salon</p>
                <h1>La discussion<br><span>commence ici.</span></h1>
                <p class="intro">Choisissez un pseudonyme pour rejoindre la conversation et échanger avec les autres participants.</p>

                <?php if (!empty($erreur_pseudo)): ?>
                    <div class="alert"><?= e($erreur_pseudo) ?></div>
                <?php endif; ?>

                <form method="POST" class="pseudo-form">
                    <label for="pseudo">Votre pseudonyme</label>
                    <input type="text" id="pseudo" name="pseudo" maxlength="30" placeholder="Ex. : Maroua" required autofocus>
                    <button type="submit" name="choisir_pseudo" value="1">Entrer dans le salon <span>→</span></button>
                </form>
                <p class="small-note">Votre pseudonyme sera conservé pendant votre session.</p>
            </section>
        <?php else: ?>
            <section class="chat-layout">
                <div class="chat-heading">
                    <div>
                        <p class="eyebrow">Espace de discussion</p>
                        <h1>Salon général<span class="online-dot"></span></h1>
                        <p class="subtitle">Échangez vos idées en temps réel.</p>
                    </div>
                    <div class="user-chip">
                        <span class="avatar"><?= e(mb_strtoupper(mb_substr($pseudoActuel, 0, 1))) ?></span>
                        <span><small>Connecté en tant que</small><strong><?= e($pseudoActuel) ?></strong></span>
                        <a href="quitter.php" class="change-user" title="Changer de pseudonyme">↗</a>
                    </div>
                </div>

                <div class="chat-card">
                    <div class="messages-header">
                        <div><span class="live-indicator"></span><strong>Messages</strong><small id="message-count">Chargement…</small></div>
                        <button type="button" id="refresh-button" class="refresh-button">↻ <span>Actualiser</span></button>
                    </div>

                    <div id="messages" class="messages" aria-live="polite">
                        <div class="loading-state">Chargement de la conversation…</div>
                    </div>

                    <form id="message-form" class="message-form">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <label class="sr-only" for="contenu">Votre message</label>
                        <input type="text" id="contenu" name="contenu" maxlength="1000" placeholder="Écrivez votre message…" autocomplete="off" required>
                        <button type="submit" id="send-button">Envoyer <span>➤</span></button>
                    </form>
                    <div class="chat-footer"><span>Entrée pour envoyer</span><span>Actualisation automatique · toutes les 3 secondes</span></div>
                </div>
                <p class="bottom-note">Les 50 messages les plus récents sont affichés.</p>
            </section>
        <?php endif; ?>
        <footer>MiniChat <span>•</span> Réalisé avec PHP, MySQL et CSS</footer>
    </main>

<?php if ($pseudoActuel !== ''): ?>
<script>
const messagesContainer = document.getElementById('messages');
const messageForm = document.getElementById('message-form');
const messageInput = document.getElementById('contenu');
const sendButton = document.getElementById('send-button');
const messageCount = document.getElementById('message-count');

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
        return {'&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'}[char];
    });
}

async function loadMessages() {
    try {
        const response = await fetch('api/messages.php', {cache: 'no-store'});
        if (!response.ok) throw new Error('Chargement impossible');
        const data = await response.json();

        if (!data.success) throw new Error(data.message || 'Erreur');
        messageCount.textContent = data.messages.length + ' / 50';

        if (data.messages.length === 0) {
            messagesContainer.innerHTML = '<div class="empty-state"><div>☁</div><strong>La conversation est encore vide</strong><p>Soyez le premier à envoyer un message !</p></div>';
            return;
        }

        const wasNearBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop - messagesContainer.clientHeight < 100;
        messagesContainer.innerHTML = data.messages.map(message => `
            <article class="message">
                <div class="message-avatar">${escapeHtml(message.pseudo.charAt(0).toUpperCase())}</div>
                <div class="message-content">
                    <div class="message-meta"><strong>${escapeHtml(message.pseudo)}</strong><time>${escapeHtml(message.date_formatee)}</time></div>
                    <p>${escapeHtml(message.contenu)}</p>
                </div>
            </article>
        `).join('');

        if (wasNearBottom) messagesContainer.scrollTop = messagesContainer.scrollHeight;
    } catch (error) {
        messagesContainer.innerHTML = '<div class="error-state">Impossible de charger les messages. Vérifiez votre connexion au serveur.</div>';
    }
}

messageForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    const contenu = messageInput.value.trim();
    if (!contenu) return;

    sendButton.disabled = true;
    try {
        const formData = new FormData(messageForm);
        const response = await fetch('api/send.php', {method: 'POST', body: formData});
        const data = await response.json();

        if (!response.ok || !data.success) {
            alert(data.message || 'Le message n’a pas pu être envoyé.');
            return;
        }

        messageInput.value = '';
        await loadMessages();
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        messageInput.focus();
    } catch (error) {
        alert('Erreur lors de l’envoi du message. Réessayez.');
    } finally {
        sendButton.disabled = false;
    }
});

document.getElementById('refresh-button').addEventListener('click', loadMessages);
loadMessages();
setInterval(loadMessages, 3000);
</script>
<?php endif; ?>
</body>
</html>
