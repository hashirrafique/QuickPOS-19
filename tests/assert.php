<?php

declare(strict_types=1);

/** Tiny assertion helpers used by the test files. Each throws on failure. */

final class AssertionFailed extends RuntimeException
{
}

function assert_true(bool $condition, string $message): void
{
    if (!$condition) {
        throw new AssertionFailed($message);
    }
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new AssertionFailed(trim($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.'));
    }
}

/** @param array<string, string> $errors */
function assert_has_error(array $errors, string $field): void
{
    assert_true(isset($errors[$field]), "Expected an error for '{$field}', got none.");
}

/** @param array<string, string> $errors */
function assert_no_error(array $errors, string $field): void
{
    assert_true(!isset($errors[$field]), "Did not expect an error for '{$field}', got: " . ($errors[$field] ?? ''));
}
