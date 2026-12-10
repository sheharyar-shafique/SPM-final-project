<?php
declare(strict_types=1);

// The session carries contact-form errors and old input across the redirect.
session_start();

/**
 * Page sections, in display order. Each one lives in partials/<name>.php
 * with an optional stylesheet in assets/css/sections/<name>.css.
 * A section that has not been built yet is simply skipped.
 */
$sections = ['header', 'hero', 'features', 'pricing', 'contact', 'footer'];

/** Escape a value for safe output in HTML. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function partial_path(string $name): string
{
    return __DIR__ . '/partials/' . $name . '.php';
}

function section_css(string $name): ?string
{
    $relative = 'assets/css/sections/' . $name . '.css';
    return is_file(__DIR__ . '/' . $relative) ? $relative : null;
}

function render_section(string $name): void
{
    $path = partial_path($name);
    if (is_file($path)) {
        require $path;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickPOS | Point of sale that keeps the queue moving</title>
    <meta name="description" content="QuickPOS is a point of sale for shops, cafes and restaurants: fast checkout, live inventory and clear sales reports.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css">
<?php foreach ($sections as $name): ?>
<?php if ($css = section_css($name)): ?>
    <link rel="stylesheet" href="<?= e($css) ?>">
<?php endif; ?>
<?php endforeach; ?>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <?php render_section('header'); ?>

    <main id="main">
<?php foreach (['hero', 'features', 'pricing', 'contact'] as $name): ?>
        <?php render_section($name); ?>
<?php endforeach; ?>
    </main>

    <?php render_section('footer'); ?>
</body>
</html>
