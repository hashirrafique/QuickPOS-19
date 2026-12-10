<?php
/** Pricing: three plans. The buttons lead to the contact form; no payment is taken. */
$plans = [
    [
        'id'       => 'basic',
        'name'     => 'Basic',
        'price'    => 'Rs 2,499',
        'period'   => '/month',
        'summary'  => 'For a single counter that wants to stop using a notebook.',
        'features' => ['1 register', 'Up to 500 products', 'Daily sales report', 'Printed and SMS receipts', 'Email support'],
        'cta'      => 'Start free trial',
        'featured' => false,
    ],
    [
        'id'       => 'pro',
        'name'     => 'Pro',
        'price'    => 'Rs 5,999',
        'period'   => '/month',
        'summary'  => 'For busy shops that need stock control and real numbers.',
        'features' => ['Up to 3 registers', 'Unlimited products', 'Analytics dashboard', 'Low-stock alerts', 'Customer loyalty points', 'Priority support'],
        'cta'      => 'Start free trial',
        'featured' => true,
    ],
    [
        'id'       => 'enterprise',
        'name'     => 'Enterprise',
        'price'    => 'Custom',
        'period'   => '',
        'summary'  => 'For chains and franchises with several branches.',
        'features' => ['Unlimited registers', 'Multi-branch stock transfers', 'API access', 'Custom reports', 'Dedicated account manager'],
        'cta'      => 'Contact sales',
        'featured' => false,
    ],
];
?>
<section class="section pricing" id="pricing" aria-labelledby="pricing-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Pricing</p>
      <h2 id="pricing-title">Simple plans that grow with your shop</h2>
      <p>Every plan includes free setup help and a 14-day trial. Upgrade or cancel whenever you like.</p>
    </div>

    <div class="plan-grid">
      <?php foreach ($plans as $plan): ?>
        <article class="plan-card<?= $plan['featured'] ? ' is-featured' : '' ?>" aria-labelledby="plan-<?= e($plan['id']) ?>">
          <?php if ($plan['featured']): ?>
            <p class="plan-badge">Most popular</p>
          <?php endif; ?>
          <h3 id="plan-<?= e($plan['id']) ?>"><?= e($plan['name']) ?></h3>
          <p class="plan-summary"><?= e($plan['summary']) ?></p>
          <p class="plan-price">
            <strong><?= e($plan['price']) ?></strong>
            <?php if ($plan['period'] !== ''): ?><span><?= e($plan['period']) ?></span><?php endif; ?>
          </p>
          <ul class="plan-features">
            <?php foreach ($plan['features'] as $item): ?>
              <li>
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <?= e($item) ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <a class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-secondary' ?> btn-block"
             href="index.php?plan=<?= e($plan['id']) ?>#contact"
             data-plan="<?= e($plan['id']) ?>">
            <?= e($plan['cta']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="plan-note">Prices exclude GST. This is a demo site: no payment is taken here.</p>
  </div>
</section>
