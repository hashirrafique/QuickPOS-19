<?php /** Hero: headline, calls to action and the POS product mockup. */ ?>
<section class="hero" id="hero" aria-labelledby="hero-title">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">QuickPOS 2.0 for Pakistani retailers</p>
      <h1 id="hero-title">Sell faster. Count less. <span class="hero-highlight">Know more.</span></h1>
      <p class="hero-sub">
        QuickPOS turns any tablet or laptop into a fast checkout counter. Ring up sales in seconds,
        keep stock accurate on its own, and see how your shop is doing, even when the internet drops.
      </p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= e($base) ?>#pricing">
          Get Started
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a class="btn btn-secondary btn-lg" href="<?= e($base) ?>#contact">Talk to sales</a>
      </div>
      <ul class="hero-trust">
        <li>Works offline</li>
        <li>FBR-ready receipts</li>
        <li>Set up in 15 minutes</li>
      </ul>
    </div>

    <div class="hero-visual">
      <div class="device" role="img" aria-label="QuickPOS checkout screen with a product grid, an order of four items and a Charge Rs 1,071 button">
        <div class="device-screen" aria-hidden="true">
          <div class="pos-topbar">
            <span class="pos-logo">QuickPOS</span>
            <span class="pos-search">Search products or scan barcode</span>
            <span class="pos-user">Counter 1 · Ayesha</span>
          </div>

          <div class="pos-body">
            <div class="pos-catalog">
              <div class="pos-chips">
                <span class="pos-chip is-active">All</span>
                <span class="pos-chip">Bakery</span>
                <span class="pos-chip">Dairy</span>
                <span class="pos-chip">Snacks</span>
              </div>
              <div class="pos-grid">
                <div class="pos-tile"><span class="pos-thumb thumb-tea"></span><span class="pos-name">Doodh Patti</span><span class="pos-price">Rs 80</span></div>
                <div class="pos-tile is-picked"><span class="pos-thumb thumb-samosa"></span><span class="pos-name">Samosa</span><span class="pos-price">Rs 60</span></div>
                <div class="pos-tile"><span class="pos-thumb thumb-bread"></span><span class="pos-name">Bread</span><span class="pos-price">Rs 180</span></div>
                <div class="pos-tile"><span class="pos-thumb thumb-milk"></span><span class="pos-name">Milk 1L</span><span class="pos-price">Rs 220</span></div>
                <div class="pos-tile"><span class="pos-thumb thumb-eggs"></span><span class="pos-name">Eggs (12)</span><span class="pos-price">Rs 420</span></div>
                <div class="pos-tile"><span class="pos-thumb thumb-biscuit"></span><span class="pos-name">Biscuits</span><span class="pos-price">Rs 50</span></div>
              </div>
            </div>

            <div class="pos-cart">
              <p class="pos-cart-title">Current order <span>#1042</span></p>
              <ul class="pos-lines">
                <li><span>Doodh Patti × 2</span><span>160</span></li>
                <li><span>Samosa × 4</span><span>240</span></li>
                <li><span>Bread × 1</span><span>180</span></li>
                <li><span>Milk 1L × 2</span><span>440</span></li>
              </ul>
              <div class="pos-totals">
                <p><span>Subtotal</span><span>Rs 1,020</span></p>
                <p><span>Sales tax 5%</span><span>Rs 51</span></p>
                <p class="pos-total"><span>Total</span><span>Rs 1,071</span></p>
              </div>
              <span class="pos-charge">Charge Rs 1,071</span>
            </div>
          </div>
        </div>
      </div>

      <div class="float-card float-sales" aria-hidden="true">
        <span class="float-label">Today's sales</span>
        <strong>Rs 84,300</strong>
        <span class="float-trend">▲ 12% vs yesterday</span>
        <span class="float-bars"><i style="--h:40%"></i><i style="--h:55%"></i><i style="--h:35%"></i><i style="--h:70%"></i><i style="--h:60%"></i><i style="--h:90%"></i></span>
      </div>

      <div class="float-card float-stock" aria-hidden="true">
        <span class="float-dot"></span>
        <span><strong>Low stock: 3 items</strong><br>Milk 1L, Eggs, Bread</span>
      </div>
    </div>
  </div>
</section>
