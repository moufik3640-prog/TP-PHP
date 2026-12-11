<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash_set('error', 'Identifiant invalide.');
    redirect('index.php');
}

$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = :id');
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();
if (!$student) {
    flash_set('error', 'Étudiant introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Requête invalide (jeton CSRF).');
    }
    $del = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');
    $del->execute([':id' => $id]);
    flash_set('success', 'L\'étudiant « ' . $student['prenom'] . ' ' . $student['nom'] . ' » a été supprimé.');
    redirect('index.php');
}

$pageTitle = 'Confirmer la suppression';
require __DIR__ . '/includes/header.php';
?>
<div class="card confirm">
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'étudiant suivant ? Cette action est <strong>irréversible</strong>.</p>
    <ul class="recap">
        <li><span>Nom complet</span><strong><?= e($student['prenom'] . ' ' . $student['nom']) ?></strong></li>
        <li><span>E-mail</span><strong><?= e($student['email']) ?></strong></li>
        <li><span>Filière</span><strong><?= e($student['filiere']) ?></strong></li>
    </ul>
    <form method="post" class="form__actions">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <a class="btn btn--ghost" href="index.php">Annuler</a>
        <button type="submit" class="btn btn--danger">Oui, supprimer</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
