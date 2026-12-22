<?php
declare(strict_types=1);

/**
 * Shared closing scripts + </body></html> partial.
 * Loads authoritative DB-backed PHP endpoints directly (with .htaccess .js aliases preserved).
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
?>
<script>window.ELAN_WHATSAPP = <?= json_encode($waNum, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="assets/menu.js"></script>
<script src="assets/data/resorts.php"></script>
<script src="assets/gallery.js"></script>
<script src="assets/site.js"></script>
<script src="assets/moments.js" defer></script>
<script src="assets/premium.js"></script>
<script src="assets/data/site-settings.php"></script>
<script src="assets/tracking.js"></script>
</body>
</html>
