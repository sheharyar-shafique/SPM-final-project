<?php
declare(strict_types=1);

/**
 * Validation for the contact form.
 *
 * Kept free of $_POST, sessions and output so the same functions are used by
 * contact.php and by the automated tests in tests/.
 */

const CONTACT_NAME_MIN = 2;
const CONTACT_NAME_MAX = 80;
const CONTACT_EMAIL_MAX = 254;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

/**
 * Trim the three expected fields and ignore anything else that was posted.
 * Non-string values (for example name[]=x) are treated as empty.
 *
 * @param array<mixed> $input
 * @return array{name: string, email: string, message: string}
 */
function clean_contact_input(array $input): array
{
    $clean = [];
    foreach (['name', 'email', 'message'] as $field) {
        $value = $input[$field] ?? '';
        $clean[$field] = is_string($value) ? trim($value) : '';
    }

    return $clean;
}

/**
 * Validate contact-form input.
 *
 * @param array<mixed> $input Raw input, e.g. $_POST.
 * @return array<string, string> Error message per invalid field; empty when the input is valid.
 */
function validate_contact(array $input): array
{
    $data = clean_contact_input($input);
    $errors = [];

    $nameLength = mb_strlen($data['name']);
    if ($nameLength === 0) {
        $errors['name'] = 'Please enter your name.';
    } elseif ($nameLength < CONTACT_NAME_MIN) {
        $errors['name'] = 'Your name must be at least ' . CONTACT_NAME_MIN . ' characters.';
    } elseif ($nameLength > CONTACT_NAME_MAX) {
        $errors['name'] = 'Your name must be ' . CONTACT_NAME_MAX . ' characters or fewer.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (
        mb_strlen($data['email']) > CONTACT_EMAIL_MAX
        || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors['email'] = 'Please enter a valid email address, like name@example.com.';
    }

    $messageLength = mb_strlen($data['message']);
    if ($messageLength === 0) {
        $errors['message'] = 'Please write a message.';
    } elseif ($messageLength < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Your message must be at least ' . CONTACT_MESSAGE_MIN . ' characters.';
    } elseif ($messageLength > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Your message must be ' . CONTACT_MESSAGE_MAX . ' characters or fewer.';
    }

    return $errors;
}
