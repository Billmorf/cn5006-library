<?php
/**
@var string $pageTitle
@var string $base
@var bool $useMap
*/
$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Βιβλιοθήκη Ελευσίνας') ?></title>

    <?php if ( !empty($useMap)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= $base ?>index.php" class="logo">Βιβλιοθήκη Ελευσίνας</a>
        <nav class="main-nav">
            <a href="<?= $base ?>login.php">Σύνδεση</a>
            <a href="<?= $base ?>register.php" class="btn">Εγγραφή</a>
        </nav>
    </div>
</header>
