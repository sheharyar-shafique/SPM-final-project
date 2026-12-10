<?php
declare(strict_types=1);

/**
 * Automated tests for the contact-form validation.
 *
 * Plain PHP, no framework. Run from the project root:
 *
 *     php tests/ContactValidatorTest.php
 *
 * The script exits with code 1 if any assertion fails, which fails the CI job.
 */

require __DIR__ . '/../src/ContactValidator.php';

$passed = 0;
$failures = [];

function check(string $description, bool $condition): void
{
    global $passed, $failures;

    if ($condition) {
        $passed++;
        echo "PASS  {$description}\n";
        return;
    }

    $failures[] = $description;
    echo "FAIL  {$description}\n";
}

/** A fully valid submission; individual tests override one field at a time. */
function valid_input(array $overrides = []): array
{
    return array_merge([
        'name'    => 'Ayesha Khan',
        'email'   => 'ayesha@example.com',
        'message' => 'I would like a demo of QuickPOS for my cafe.',
    ], $overrides);
}

// 1. Valid input is accepted.
check('valid input produces no errors', validate_contact(valid_input()) === []);

// 2. Empty name is rejected, and only the name field is flagged.
$errors = validate_contact(valid_input(['name' => '']));
check('empty name is rejected', isset($errors['name']));
check('empty name flags only the name field', array_keys($errors) === ['name']);

// 3. A name made of spaces counts as empty.
$errors = validate_contact(valid_input(['name' => '    ']));
check('whitespace-only name is rejected', isset($errors['name']));

// 4. Invalid email formats are rejected.
foreach (['not-an-email', 'ayesha@', '@example.com', 'ayesha@example', 'a b@example.com'] as $badEmail) {
    $errors = validate_contact(valid_input(['email' => $badEmail]));
    check("invalid email '{$badEmail}' is rejected", isset($errors['email']));
}

// 5. Empty email gets the "required" message rather than the "format" message.
$errors = validate_contact(valid_input(['email' => '']));
check('empty email is rejected', ($errors['email'] ?? '') === 'Please enter your email address.');

// 6. Empty message is rejected.
$errors = validate_contact(valid_input(['message' => '']));
check('empty message is rejected', isset($errors['message']));

// 7. A message shorter than the minimum is rejected.
$errors = validate_contact(valid_input(['message' => 'Hi']));
check('too-short message is rejected', isset($errors['message']));

// 8. A message longer than the maximum is rejected.
$errors = validate_contact(valid_input(['message' => str_repeat('a', CONTACT_MESSAGE_MAX + 1)]));
check('too-long message is rejected', isset($errors['message']));

// 9. A completely empty submission reports all three fields.
$errors = validate_contact([]);
check('empty submission reports all three fields', array_keys($errors) === ['name', 'email', 'message']);

// 10. Surrounding whitespace is trimmed before validating.
$errors = validate_contact(valid_input(['email' => '  ayesha@example.com  ']));
check('email with surrounding spaces is accepted after trimming', $errors === []);

// 11. Array values (name[]=x) are treated as empty instead of causing an error.
$errors = validate_contact(valid_input(['name' => ['x']]));
check('non-string name is rejected', isset($errors['name']));

// 12. clean_contact_input returns only the three expected, trimmed fields.
$clean = clean_contact_input(['name' => ' Ali ', 'email' => 'ali@example.com', 'message' => 'Hello there', 'extra' => 'x']);
check(
    'clean_contact_input trims and drops unknown fields',
    $clean === ['name' => 'Ali', 'email' => 'ali@example.com', 'message' => 'Hello there']
);

echo "\n{$passed} passed, " . count($failures) . " failed\n";
exit($failures === [] ? 0 : 1);
