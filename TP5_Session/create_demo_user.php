<?php
// À exécuter une seule fois après avoir importé database.sql.
// Supprimez ce fichier après la création du compte de démonstration.
require_once __DIR__ . '/config/database.php';

$nom = 'Utilisateur Démo';
$email = 'demo@exemple.com';
$motDePasse = 'Demo@1234';
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO utilisateurs (nom, email, mot_de_passe)
     VALUES (:nom, :email, :mot_de_passe)
     ON DUPLICATE KEY UPDATE nom = VALUES(nom), mot_de_passe = VALUES(mot_de_passe)'
);
$stmt->execute([
    ':nom' => $nom,
    ':email' => $email,
    ':mot_de_passe' => $hash
]);

echo 'Compte de démonstration créé avec succès. Pour votre sécurité, supprimez maintenant create_demo_user.php.';
