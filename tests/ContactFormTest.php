<?php

declare(strict_types=1);

/**
 * Tests for ContactForm::validate(), the server-side validation behind contact.php.
 */

/** A submission that passes every rule; tests change one field at a time. */
function valid_input(array $overrides = []): array
{
    return array_merge([
        'name'    => 'Muhammad Hashir',
        'email'   => 'hashir@example.com',
        'message' => 'We run a small grocery store and want to try QuickPOS.',
        'plan'    => 'pro',
    ], $overrides);
}

return [
    // The four required cases from the project brief.

    'empty name is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['name' => '']));
        assert_has_error($result['errors'], 'name');
        assert_same('Please enter your name.', $result['errors']['name']);
        assert_true(!ContactForm::isValid($result), 'Form with an empty name should be invalid.');
    },

    'invalid email is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['email' => 'hashir.example.com']));
        assert_has_error($result['errors'], 'email');
        assert_same('Please enter a valid email address, e.g. name@example.com.', $result['errors']['email']);
    },

    'empty message is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['message' => '']));
        assert_has_error($result['errors'], 'message');
        assert_same('Please enter a message.', $result['errors']['message']);
    },

    'valid input is accepted' => function (): void {
        $result = ContactForm::validate(valid_input());
        assert_same([], $result['errors'], 'Valid input should produce no errors.');
        assert_true(ContactForm::isValid($result), 'Valid input should pass.');
    },

    // Extra edge cases.

    'whitespace-only name counts as empty' => function (): void {
        $result = ContactForm::validate(valid_input(['name' => "   \t  "]));
        assert_same('Please enter your name.', $result['errors']['name'] ?? null);
    },

    'missing fields give three required errors' => function (): void {
        $result = ContactForm::validate([]);
        assert_has_error($result['errors'], 'name');
        assert_has_error($result['errors'], 'email');
        assert_has_error($result['errors'], 'message');
        assert_no_error($result['errors'], 'plan');
    },

    'empty email gets the required message' => function (): void {
        $result = ContactForm::validate(valid_input(['email' => '  ']));
        assert_same('Please enter your email address.', $result['errors']['email'] ?? null);
    },

    'other badly formed emails are rejected' => function (): void {
        foreach (['hashir@', '@example.com', 'has hir@example.com', 'a@@example.com', 'hashir@example..com'] as $email) {
            $result = ContactForm::validate(valid_input(['email' => $email]));
            assert_true(isset($result['errors']['email']), "'{$email}' should be rejected.");
        }
    },

    'short message is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['message' => 'Hi there']));
        assert_has_error($result['errors'], 'message');
    },

    'overlong name is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['name' => str_repeat('a', ContactForm::NAME_MAX + 1)]));
        assert_has_error($result['errors'], 'name');
    },

    'name with digits is rejected' => function (): void {
        $result = ContactForm::validate(valid_input(['name' => 'Agent 47']));
        assert_has_error($result['errors'], 'name');
    },

    'Urdu name and apostrophes are accepted' => function (): void {
        foreach (['محمد علی', "Sana O'Brien", 'Abdul-Rehman Jr.'] as $name) {
            $result = ContactForm::validate(valid_input(['name' => $name]));
            assert_no_error($result['errors'], 'name');
        }
    },

    'input is trimmed and spaces collapsed' => function (): void {
        $result = ContactForm::validate(valid_input([
            'name'  => "  Muhammad    Usman  Bal ",
            'email' => '  usman@example.com ',
        ]));
        assert_same('Muhammad Usman Bal', $result['data']['name']);
        assert_same('usman@example.com', $result['data']['email']);
    },

    'unknown plan is rejected, listed plan is kept' => function (): void {
        $bad = ContactForm::validate(valid_input(['plan' => 'gold']));
        assert_has_error($bad['errors'], 'plan');

        $good = ContactForm::validate(valid_input(['plan' => 'enterprise']));
        assert_no_error($good['errors'], 'plan');
        assert_same('enterprise', $good['data']['plan']);
    },

    'non-string input is treated as empty' => function (): void {
        $result = ContactForm::validate(valid_input(['name' => ['x'], 'message' => ['y']]));
        assert_has_error($result['errors'], 'name');
        assert_has_error($result['errors'], 'message');
    },

    'output escaping neutralises HTML' => function (): void {
        assert_same('&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', e("<script>alert('x')</script>"));
    },
];
