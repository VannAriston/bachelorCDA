<?php
// views/layout/header.php
// $pageTitle est défini dans chaque vue avant l'inclusion
$pageTitle = $pageTitle ?? 'Bachelor CDA – Scholia';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/Style/Style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
    <nav>
        <a href="/index.php?route=home" class="nav-logo">CDA · SCHOLIA</a>
        <ul>
            <li><a href="/index.php?route=home"         <?= ($route ?? '') === 'home'         ? 'class="active"' : '' ?>>Accueil</a></li>
            <li><a href="/index.php?route=presentation" <?= ($route ?? '') === 'presentation' ? 'class="active"' : '' ?>>Présentation</a></li>
            <li><a href="/index.php?route=etudiants"    <?= ($route ?? '') === 'etudiants'    ? 'class="active"' : '' ?>>Promo</a></li>
            <li><a href="/index.php?route=contact"      <?= ($route ?? '') === 'contact'      ? 'class="active"' : '' ?>>Contact</a></li>
            <li><a href="/index.php?route=etudiants/admin">Administration</a></li>
        </ul>
    </nav>
</header>

<main>
