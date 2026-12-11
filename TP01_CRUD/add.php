<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config/database.php';

$data = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'filiere' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Requête invalide (jeton CSRF).');
    }
    $data = student_input($_POST);
    $errors = student_validate($pdo, $data);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO etudiants (nom, prenom, email, telephone, filiere)
             VALUES (:nom, :prenom, :email, :telephone, :filiere)'
        );
        $stmt->execute([
            ':nom'       => $data['nom'],
            ':prenom'    => $data['prenom'],
            ':email'     => $data['email'],
            ':telephone' => $data['telephone'] !== '' ? $data['telephone'] : null,
            ':filiere'   => $data['filiere'],
        ]);
        flash_set('success', 'L\'étudiant « ' . $data['prenom'] . ' ' . $data['nom'] . ' » a été ajouté avec succès.');
        redirect('index.php');
    }
}

$pageTitle = 'Ajouter un étudiant';
$submitLabel = 'Enregistrer';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><h1>Ajouter un étudiant</h1></div>
<?php require __DIR__ . '/includes/form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
