<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'TP 01 - CRUD') ?> | TP 01 CRUD</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="index.php">TP 01 · CRUD PHP / MySQL</a>
        <nav>
            <a href="index.php">Liste</a>
            <a class="btn btn--primary btn--sm" href="add.php">+ Ajouter</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash = flash_get()): ?>
    <div class="alert alert--<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
<?php endif; ?>
