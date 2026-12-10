<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$submitted = flash_get('contact_submitted');

// Only reachable straight after a successful form submission.
if (!is_array($submitted)) {
    redirect('index.php');
}

$name = trim((string) ($submitted['name'] ?? ''));
$firstName = $name === '' ? 'there' : explode(' ', $name)[0];
$planKey = (string) ($submitted['plan'] ?? '');
$planLabel = ContactForm::PLANS[$planKey] ?? '';

$base = 'index.php';
$pageTitle = 'Thank you | QuickPOS';
$pageDescription = 'Thanks for contacting QuickPOS.';
$styles = ['base', 'header', 'footer', 'thank-you'];
$scripts = ['nav'];
?>
<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/head.php'; ?>
<meta name="robots" content="noindex">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<?php require __DIR__ . '/partials/header.php'; ?>

<main id="main" class="thanks">
  <div class="container">
    <div class="thanks-card">
      <span class="thanks-icon" aria-hidden="true">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
      </span>
      <h1>Thanks, <?= e($firstName) ?>! Your message is in.</h1>
      <p class="thanks-lead">We usually reply within one business day. Here is what you sent us:</p>

      <?php if ($name !== ''): ?>
        <dl class="thanks-summary">
          <div><dt>Name</dt><dd><?= e($name) ?></dd></div>
          <div><dt>Email</dt><dd><?= e((string) ($submitted['email'] ?? '')) ?></dd></div>
          <?php if ($planLabel !== ''): ?>
            <div><dt>Plan</dt><dd><?= e($planLabel) ?></dd></div>
          <?php endif; ?>
          <div><dt>Message</dt><dd class="thanks-message"><?= nl2br(e((string) ($submitted['message'] ?? ''))) ?></dd></div>
        </dl>
      <?php endif; ?>

      <p class="thanks-demo">This is a demo: the form was validated by PHP on the server, but no email was sent and nothing was saved.</p>

      <div class="thanks-actions">
        <a class="btn btn-primary" href="index.php">Back to home</a>
        <a class="btn btn-secondary" href="index.php#pricing">See pricing</a>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
