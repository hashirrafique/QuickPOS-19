<?php

declare(strict_types=1);

/**
 * Handles the contact form POST.
 * Invalid input goes back to the form with messages; valid input goes to
 * the thank-you page. Nothing is emailed or stored: the submission is simulated.
 */

require __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('index.php#contact');
}

// Bots fill every field, people never see this one.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    flash_set('contact_submitted', ['name' => '', 'email' => '', 'plan' => '', 'message' => '']);
    redirect('thank-you.php');
}

$result = ContactForm::validate($_POST);

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    flash_set('contact_errors', ['form' => 'Your session expired. Please check your details and send the form again.']);
    flash_set('contact_old', $result['data']);
    redirect('index.php#contact');
}

if (!ContactForm::isValid($result)) {
    flash_set('contact_errors', $result['errors']);
    flash_set('contact_old', $result['data']);
    redirect('index.php#contact');
}

// Simulated success: a real product would send an email or save a lead here.
unset($_SESSION['csrf_token']);
flash_set('contact_submitted', $result['data']);
redirect('thank-you.php');
