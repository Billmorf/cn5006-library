<?php
/**
 * Ανοίγει το layout του dashboard: header, μενού ανά ρόλο, περιοχή περιεχομένου.
 * Κλείνει με το dashboard_bottom.php.
 *
 * @var string $base
 * @var string $pageTitle
 */
$bodyClass = 'dashboard';
require __DIR__ . '/header.php';

$menuItems = getMenuItems($_SESSION['role_id']);
?>

<div class="container section dashboard-layout">
    <nav class="dashboard-nav" aria-label="Μενού dashboard">
        <?php foreach ($menuItems as $item): ?>
            <?php $isActive = str_ends_with($_SERVER['SCRIPT_NAME'], '/' . $item['url']); ?>
            <a href="<?= $base . $item['url'] ?>" class="<?= $isActive ? 'active' : '' ?>">
                <span class="nav-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                <span class="nav-label"><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <main class="dashboard-content">