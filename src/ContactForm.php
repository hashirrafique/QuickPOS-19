<?php

declare(strict_types=1);

/**
 * Server-side validation for the QuickPOS contact form.
 *
 * Pure logic: no $_POST, no sessions, no output. contact.php passes the
 * submitted fields in, and the tests in tests/ call it the same way.
 */
final class ContactForm
{
    public const PLANS = [
        'basic'      => 'Basic',
        'pro'        => 'Pro',
        'enterprise' => 'Enterprise',
        'not-sure'   => 'Not sure yet',
    ];

    public const NAME_MIN = 2;
    public const NAME_MAX = 80;
    public const EMAIL_MAX = 254;
    public const MESSAGE_MIN = 10;
    public const MESSAGE_MAX = 2000;

    /**
     * Clean and validate the submitted fields.
     *
     * @param array<string, mixed> $input
     * @return array{data: array<string, string>, errors: array<string, string>}
     */
    public static function validate(array $input): array
    {
        $data = [
            'name'    => self::cleanLine($input['name'] ?? ''),
            'email'   => self::cleanLine($input['email'] ?? ''),
            'message' => self::cleanMessage($input['message'] ?? ''),
            'plan'    => self::cleanLine($input['plan'] ?? ''),
        ];

        $errors = [];

        $nameLength = mb_strlen($data['name']);
        if ($data['name'] === '') {
            $errors['name'] = 'Please enter your name.';
        } elseif ($nameLength < self::NAME_MIN) {
            $errors['name'] = 'Your name should be at least ' . self::NAME_MIN . ' characters long.';
        } elseif ($nameLength > self::NAME_MAX) {
            $errors['name'] = 'Your name can be at most ' . self::NAME_MAX . ' characters long.';
        } elseif (preg_match("/^\p{L}[\p{L}\p{M} .'\-]*$/u", $data['name']) !== 1) {
            $errors['name'] = 'Name can only contain letters, spaces, apostrophes, periods and hyphens.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (
            strlen($data['email']) > self::EMAIL_MAX
            || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false
        ) {
            $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
        }

        $messageLength = mb_strlen($data['message']);
        if ($data['message'] === '') {
            $errors['message'] = 'Please enter a message.';
        } elseif ($messageLength < self::MESSAGE_MIN) {
            $errors['message'] = 'Your message should be at least ' . self::MESSAGE_MIN . ' characters long.';
        } elseif ($messageLength > self::MESSAGE_MAX) {
            $errors['message'] = 'Your message can be at most ' . self::MESSAGE_MAX . ' characters long.';
        }

        if ($data['plan'] !== '' && !array_key_exists($data['plan'], self::PLANS)) {
            $errors['plan'] = 'Please choose one of the listed plans.';
        }

        return ['data' => $data, 'errors' => $errors];
    }

    /** @param array{errors: array<string, string>} $result */
    public static function isValid(array $result): bool
    {
        return $result['errors'] === [];
    }

    /** Single-line fields: trim and collapse runs of whitespace to one space. */
    private static function cleanLine(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        $value = trim((string) $value);

        return preg_replace('/\s+/u', ' ', $value) ?? $value;
    }

    /** Message field: keep line breaks but normalise them and trim the ends. */
    private static function cleanMessage(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        return trim(str_replace(["\r\n", "\r"], "\n", (string) $value));
    }
}
