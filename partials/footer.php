<?php /** Footer: brand, link columns, social placeholders and copyright. */ ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="brand brand-light" href="<?= e($base) ?>#top" aria-label="QuickPOS home">
        <img class="brand-mark" src="assets/img/logo.svg" alt="" width="36" height="36">
        <span class="brand-name">Quick<span>POS</span></span>
      </a>
      <p>Point of sale, inventory and loyalty for shops that move fast.</p>
      <ul class="social-links">
        <li>
          <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="QuickPOS on Facebook">
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.6-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.9v3h2.6V21h3Z"/></svg>
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="QuickPOS on Instagram">
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
        </li>
        <li>
          <a href="https://www.linkedin.com/" target="_blank" rel="noopener" aria-label="QuickPOS on LinkedIn">
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M6.9 8.8H3.6V20h3.3V8.8ZM5.2 3.5a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8ZM20.4 13.6c0-3-1.6-5-4.4-5-1.4 0-2.4.8-2.8 1.5V8.8H10V20h3.3v-5.9c0-1.5.3-2.9 2.1-2.9 1.8 0 1.8 1.7 1.8 3V20h3.3v-6.4Z"/></svg>
          </a>
        </li>
        <li>
          <a href="https://x.com/" target="_blank" rel="noopener" aria-label="QuickPOS on X">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5Z"/></svg>
          </a>
        </li>
      </ul>
    </div>

    <nav class="footer-col" aria-label="Product">
      <h2>Product</h2>
      <ul>
        <li><a href="<?= e($base) ?>#features">Features</a></li>
        <li><a href="<?= e($base) ?>#pricing">Pricing</a></li>
        <li><a href="<?= e($base) ?>#hero">Get started</a></li>
      </ul>
    </nav>

    <nav class="footer-col" aria-label="Company">
      <h2>Company</h2>
      <ul>
        <li><a href="<?= e($base) ?>#top">About QuickPOS</a></li>
        <li><a href="<?= e($base) ?>#contact">Contact sales</a></li>
        <li><a href="<?= e($base) ?>#contact">Careers</a></li>
      </ul>
    </nav>

    <nav class="footer-col" aria-label="Resources">
      <h2>Resources</h2>
      <ul>
        <li><a href="<?= e($base) ?>#contact">Help centre</a></li>
        <li><a href="<?= e($base) ?>#features">Hardware guide</a></li>
        <li><a href="<?= e($base) ?>#pricing">Plan comparison</a></li>
      </ul>
    </nav>
  </div>

  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> QuickPOS. All rights reserved.</p>
    <p>CS4002 Semester Project, Group 19, FAST-NUCES CFD</p>
  </div>
</footer>
