<?php
// Feature cards. The icon value is the inner markup of a 24x24 stroked SVG.
$features = [
    [
        'title' => 'Inventory',
        'text'  => 'Stock counts drop with every sale. Get a low-stock alert before a best seller runs out.',
        'icon'  => '<path d="M3 8l9-5 9 5v8l-9 5-9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
    ],
    [
        'title' => 'Analytics',
        'text'  => 'See sales by hour, item and staff member, and compare today with the same day last week.',
        'icon'  => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    ],
    [
        'title' => 'Customers',
        'text'  => 'Save regulars at the counter, track their visits and reward them with loyalty points.',
        'icon'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18.5 14.9c1.7.8 2.7 2.5 3 5.1"/>',
    ],
    [
        'title' => 'Integration',
        'text'  => 'Connect receipt printers, barcode scanners and your accounting tool without extra setup.',
        'icon'  => '<path d="M9 7V3M15 7V3M7 7h10v5a5 5 0 01-10 0V7zM12 17v4"/>',
    ],
];
?>
<section class="section features" id="features">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Features</span>
            <h2>Everything the counter needs, in one place</h2>
            <p>Four tools that replace the notebook, the spreadsheet and the end-of-day guesswork.</p>
        </div>

        <ul class="feature-grid">
<?php foreach ($features as $feature): ?>
            <li class="feature-card">
                <span class="feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $feature['icon'] ?></svg>
                </span>
                <h3><?= e($feature['title']) ?></h3>
                <p><?= e($feature['text']) ?></p>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
