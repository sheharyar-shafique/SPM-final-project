<?php
declare(strict_types=1);

/**
 * Contact form handler.
 *
 * Invalid input: store the errors and what was typed, go back to the form.
 * Valid input: simulate a successful submission and go to the thank-you page.
 * Nothing is emailed or stored in a database.
 */

require __DIR__ . '/src/ContactValidator.php';

session_start();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$data = clean_contact_input($_POST);
$errors = validate_contact($_POST);

if ($errors !== []) {
    $_SESSION['contact_errors'] = $errors;
    $_SESSION['contact_old'] = $data;
    header('Location: index.php#contact');
    exit;
}

unset($_SESSION['contact_errors'], $_SESSION['contact_old']);
$_SESSION['contact_success'] = [
    'name'  => $data['name'],
    'email' => $data['email'],
];

header('Location: thank-you.php');
exit;
