<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

// Section links on this page are plain #anchors.
$base = '';
$pageTitle = 'QuickPOS | Point of sale for shops that move fast';
$pageDescription = 'QuickPOS is a fast, offline-ready point of sale for retailers, cafés and pharmacies: checkout, inventory, analytics and loyalty in one place.';
$styles = ['base', 'header', 'hero', 'features', 'pricing', 'contact', 'footer'];
$scripts = ['nav', 'plan-select', 'contact-form'];
?>
<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/head.php'; ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<?php require __DIR__ . '/partials/header.php'; ?>

<main id="main">
<?php require __DIR__ . '/partials/hero.php'; ?>
<?php require __DIR__ . '/partials/features.php'; ?>
<?php require __DIR__ . '/partials/pricing.php'; ?>
<?php require __DIR__ . '/partials/contact.php'; ?>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
