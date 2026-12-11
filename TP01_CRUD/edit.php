<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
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

$data = [
    'nom'       => $student['nom'],
    'prenom'    => $student['prenom'],
    'email'     => $student['email'],
    'telephone' => (string) $student['telephone'],
    'filiere'   => $student['filiere'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Requête invalide (jeton CSRF).');
    }
    $data = student_input($_POST);
    $errors = student_validate($pdo, $data, $id);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE etudiants
                SET nom = :nom, prenom = :prenom, email = :email,
                    telephone = :telephone, filiere = :filiere
              WHERE id = :id'
        );
        $stmt->execute([
            ':nom'       => $data['nom'],
            ':prenom'    => $data['prenom'],
            ':email'     => $data['email'],
            ':telephone' => $data['telephone'] !== '' ? $data['telephone'] : null,
            ':filiere'   => $data['filiere'],
            ':id'        => $id,
        ]);
        flash_set('success', 'Les informations de l\'étudiant ont été mises à jour.');
        redirect('index.php');
    }
}

$pageTitle = 'Modifier un étudiant';
$submitLabel = 'Mettre à jour';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><h1>Modifier l'étudiant #<?= (int) $id ?></h1></div>
<?php require __DIR__ . '/includes/form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
