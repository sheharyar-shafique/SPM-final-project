<?php
declare(strict_types=1);

session_start();

// Only reachable right after a valid submission; otherwise go back to the form.
$success = $_SESSION['contact_success'] ?? null;
if (!is_array($success)) {
    header('Location: index.php#contact');
    exit;
}
unset($_SESSION['contact_success']);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank you | QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/sections/contact.css">
</head>
<body>
    <main class="thanks">
        <div class="thanks-card">
            <span class="thanks-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </span>
            <h1>Thank you, <?= e((string) ($success['name'] ?? '')) ?>!</h1>
            <p>
                Your message has been received. We will reply to
                <strong><?= e((string) ($success['email'] ?? '')) ?></strong>
                within one working day.
            </p>
            <a class="btn btn-primary btn-lg" href="index.php">Back to home</a>
        </div>
    </main>
</body>
</html>
