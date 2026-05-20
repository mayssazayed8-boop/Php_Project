
<?php
$scriptDir = str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME']));
$currentFolder = basename($scriptDir);
$basePath = in_array($currentFolder, ['admin', 'agence', 'client']) ? dirname($scriptDir) : $scriptDir;
$basePath = rtrim($basePath, "/");
?>
<script src="<?= $basePath ?>/js/script.js"></script>
</body>
</html>
