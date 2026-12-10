<?php

declare(strict_types=1);

/**
 * Small helper functions shared by the pages.
 * Kept free of side effects so the tests can load this file directly.
 */

/** Escape a value before printing it into HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Return the CSRF token for this session, creating one if needed. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Check a submitted CSRF token against the one stored in the session. */
function verify_csrf(mixed $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Store a value that should survive exactly one redirect. */
function flash_set(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

/** Read a flashed value once, then forget it. */
function flash_get(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['_flash']) || !array_key_exists($key, $_SESSION['_flash'])) {
        return $default;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);

    return $value;
}

/** Send a 303 redirect (safe after a POST) and stop the script. */
function redirect(string $location): never
{
    header('Location: ' . $location, true, 303);
    exit;
}
