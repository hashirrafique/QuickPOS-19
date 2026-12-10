<?php

declare(strict_types=1);

/**
 * Minimal test runner (no PHPUnit needed).
 *
 * Every tests/*Test.php file returns an array of 'test name' => closure.
 * A test passes if its closure finishes without throwing.
 * Exit code is 1 when any test fails, so CI marks the job as failed.
 *
 * Run locally:  php tests/run-tests.php
 */

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../src/ContactForm.php';
require_once __DIR__ . '/assert.php';

$files = glob(__DIR__ . '/*Test.php') ?: [];
sort($files);

$total = 0;
$failed = 0;

foreach ($files as $file) {
    $tests = require $file;
    echo basename($file) . PHP_EOL;

    foreach ($tests as $name => $test) {
        $total++;
        try {
            $test();
            echo "  PASS  {$name}" . PHP_EOL;
        } catch (Throwable $error) {
            $failed++;
            echo "  FAIL  {$name}" . PHP_EOL;
            echo '        ' . $error->getMessage() . PHP_EOL;
        }
    }
}

echo PHP_EOL . "{$total} tests, " . ($total - $failed) . " passed, {$failed} failed." . PHP_EOL;

exit($failed > 0 ? 1 : 0);
