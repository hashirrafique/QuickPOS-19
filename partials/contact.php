<?php
/**
 * Contact section. Posts to contact.php, which validates on the server and
 * sends the visitor back here with messages if something is wrong.
 */
$errors = flash_get('contact_errors', []);
$old = flash_get('contact_old', []);

// A plan picked on a pricing card (?plan=pro) is preselected if nothing was typed yet.
$selectedPlan = (string) ($old['plan'] ?? '');
if ($selectedPlan === '' && isset($_GET['plan']) && is_string($_GET['plan']) && array_key_exists($_GET['plan'], ContactForm::PLANS)) {
    $selectedPlan = $_GET['plan'];
}

$fieldLabels = ['name' => 'Name', 'email' => 'Email', 'message' => 'Message', 'plan' => 'Plan'];

/** aria attributes for a field that may have an error. */
$describe = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . $field . '-error"' : '';
};
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
  <div class="container contact-grid">
    <div class="contact-intro">
      <p class="eyebrow">Contact</p>
      <h2 id="contact-title">Let's get your counter running</h2>
      <p>Tell us about your shop and we will help you pick a plan, import your products and print your first receipt. We usually reply within one business day.</p>

      <ul class="contact-details">
        <li>
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
          <a href="mailto:hello@quickpos.example">hello@quickpos.example</a>
        </li>
        <li>
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
          <a href="tel:+923000000000">+92 300 0000000</a>
        </li>
        <li>
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
          <span>Faisalabad, Pakistan</span>
        </li>
      </ul>
    </div>

    <div class="contact-card">
      <form class="contact-form" method="post" action="contact.php" novalidate>
        <?php if ($errors !== []): ?>
          <div class="form-alert" role="alert" tabindex="-1" id="form-alert">
            <p class="form-alert-title">Please fix the following:</p>
            <ul>
              <?php foreach ($errors as $field => $message): ?>
                <li>
                  <?php if (isset($fieldLabels[$field])): ?>
                    <a href="#<?= e($field) ?>"><?= e($fieldLabels[$field]) ?>:</a>
                  <?php endif; ?>
                  <?= e($message) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="form-hp" aria-hidden="true">
          <label for="website">Leave this field empty</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-row">
          <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" autocomplete="name" maxlength="80"
                   value="<?= e($old['name'] ?? '') ?>"<?= $describe('name') ?>>
            <?php if (isset($errors['name'])): ?>
              <p class="field-error" id="name-error"><?= e($errors['name']) ?></p>
            <?php endif; ?>
          </div>

          <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" inputmode="email" maxlength="254"
                   value="<?= e($old['email'] ?? '') ?>"<?= $describe('email') ?>>
            <?php if (isset($errors['email'])): ?>
              <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="field<?= isset($errors['plan']) ? ' has-error' : '' ?>">
          <label for="plan">Plan you're interested in <span class="optional">(optional)</span></label>
          <select id="plan" name="plan"<?= $describe('plan') ?>>
            <option value="">Choose a plan</option>
            <?php foreach (ContactForm::PLANS as $value => $label): ?>
              <option value="<?= e($value) ?>"<?= $selectedPlan === $value ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['plan'])): ?>
            <p class="field-error" id="plan-error"><?= e($errors['plan']) ?></p>
          <?php endif; ?>
        </div>

        <div class="field<?= isset($errors['message']) ? ' has-error' : '' ?>">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" maxlength="2000"
                    placeholder="For example: I run a pharmacy with two counters and about 1,200 products."<?= $describe('message') ?>><?= e($old['message'] ?? '') ?></textarea>
          <?php if (isset($errors['message'])): ?>
            <p class="field-error" id="message-error"><?= e($errors['message']) ?></p>
          <?php endif; ?>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Send message</button>
        <p class="form-note">Demo form: your message is checked on our server but not emailed or stored.</p>
      </form>
    </div>
  </div>
</section>
