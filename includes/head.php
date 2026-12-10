<?php
/**
 * Shared <head> contents.
 *
 * @var string   $pageTitle
 * @var string   $pageDescription
 * @var string[] $styles   CSS files from assets/css (without .css)
 * @var string[] $scripts  JS files from assets/js (without .js)
 */
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="theme-color" content="#0B1324">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
<?php foreach ($styles as $sheet): ?>
<link rel="stylesheet" href="assets/css/<?= e($sheet) ?>.css">
<?php endforeach; ?>
<script>document.documentElement.classList.add('js');</script>
<?php foreach ($scripts as $script): ?>
<script src="assets/js/<?= e($script) ?>.js" defer></script>
<?php endforeach; ?>
