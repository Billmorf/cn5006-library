<?php
/**
 * @var string $base
 * @var bool $useMap
 * @var string[] $scripts
 */
?>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Βιβλιοθήκη Ελευσίνας</p>
    </div>
</footer>

<?php if ( !empty($useMap)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="<?= $base ?>assets/js/map.js"></script>
<?php endif; ?>

<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= $base . $script ?>"></script>
<?php endforeach; ?>

</body>
</html>

