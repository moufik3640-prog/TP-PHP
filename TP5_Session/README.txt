TP 05 — AUTHENTIFICATION AVEC PHP, SESSIONS ET MYSQL
====================================================

FONCTIONNALITÉS
---------------
- Formulaire de connexion avec adresse e-mail et mot de passe.
- Vérification de l'identifiant et du mot de passe haché.
- Utilisation de password_hash() et password_verify().
- Création d'une session avec session_start().
- Redirection vers le profil après connexion réussie.
- Protection de profil.php : les visiteurs non connectés sont redirigés vers index.php.
- Affichage personnalisé du nom et de l'adresse e-mail.
- Déconnexion avec nettoyage des variables et destruction de la session
  (session_unset équivalent via $_SESSION = [], puis session_destroy()).

