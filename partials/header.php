<?php
/** @var string $base  '' on the landing page, 'index.php' on other pages */
?>
<header class="site-header" id="top">
  <nav class="container nav" aria-label="Main">
    <a class="brand" href="<?= e($base) ?>#top" aria-label="QuickPOS home">
      <img class="brand-mark" src="assets/img/logo.svg" alt="" width="36" height="36">
      <span class="brand-name">Quick<span>POS</span></span>
    </a>

    <button class="nav-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" aria-label="Open menu">
      <span class="nav-toggle-bar"></span>
      <span class="nav-toggle-bar"></span>
      <span class="nav-toggle-bar"></span>
    </button>

    <div class="nav-menu" id="primary-menu">
      <ul class="nav-links">
        <li><a href="<?= e($base) ?>#features">Features</a></li>
        <li><a href="<?= e($base) ?>#pricing">Pricing</a></li>
        <li><a href="<?= e($base) ?>#contact">Contact</a></li>
      </ul>
      <a class="btn btn-primary nav-cta" href="<?= e($base) ?>#pricing">Sign Up</a>
    </div>
  </nav>
</header>
