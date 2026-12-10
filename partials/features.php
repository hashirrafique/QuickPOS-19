<?php
/** Features: four cards, one per core POS capability. */
$features = [
    [
        'title' => 'Inventory tracking',
        'text'  => 'Stock goes down with every sale. Get low-stock alerts, record purchases from suppliers and count shelves with your phone camera.',
        'icon'  => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/>',
    ],
    [
        'title' => 'Sales analytics',
        'text'  => 'See today\'s takings, best sellers and busy hours at a glance. Compare branches and export daily reports for your accountant.',
        'icon'  => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    ],
    [
        'title' => 'Customer loyalty',
        'text'  => 'Save regulars by phone number, track what they buy and reward them with points or discounts they actually use.',
        'icon'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M17.5 8.5l1.2 2.4 2.6.4-1.9 1.8.5 2.6-2.4-1.3-2.3 1.3.4-2.6-1.9-1.8 2.6-.4Z"/>',
    ],
    [
        'title' => 'Integrations',
        'text'  => 'Connect card machines, JazzCash and Easypaisa, barcode scanners, receipt printers and your online store without extra setup.',
        'icon'  => '<path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0V7Z"/><path d="M12 16v5"/>',
    ],
];
?>
<section class="section features" id="features" aria-labelledby="features-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Features</p>
      <h2 id="features-title">Everything the counter needs, nothing it doesn't</h2>
      <p>QuickPOS covers the daily work of running a shop, from the first sale in the morning to closing the till at night.</p>
    </div>

    <div class="feature-grid">
      <?php foreach ($features as $feature): ?>
        <article class="feature-card">
          <span class="feature-icon">
            <svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $feature['icon'] ?></svg>
          </span>
          <h3><?= e($feature['title']) ?></h3>
          <p><?= e($feature['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
