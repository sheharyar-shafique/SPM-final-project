<?php
$footerLinks = [
    'Product' => [
        'Features' => '#features',
        'Pricing'  => '#pricing',
        'Get started' => '#pricing',
    ],
    'Company' => [
        'Contact us' => '#contact',
        'Back to top' => '#top',
    ],
];

// Social profiles are placeholders for the fictional product.
$socialLinks = [
    'Facebook'  => '<path d="M14 9V7c0-1 .5-1.5 1.5-1.5H17V2.5h-2.5C11.5 2.5 10.5 4.5 10.5 7v2H8v3h2.5v9.5H14V12h2.5l.5-3H14z"/>',
    'Instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17" cy="7" r="0.6"/>',
    'LinkedIn'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V17M8 7.5v.01M12 17v-3.5c0-1.5 1-2.5 2.25-2.5S16.5 12 16.5 13.5V17M12 10.5V17"/>',
];
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="footer-logo" href="#top">Quick<strong>POS</strong></a>
            <p>Point of sale for shops, cafes and restaurants that want a shorter queue and clearer numbers.</p>
        </div>

<?php foreach ($footerLinks as $heading => $links): ?>
        <nav class="footer-col" aria-label="<?= e($heading) ?>">
            <h3><?= e($heading) ?></h3>
            <ul>
<?php foreach ($links as $label => $href): ?>
                <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>
<?php endforeach; ?>

        <div class="footer-col">
            <h3>Follow us</h3>
            <ul class="footer-social">
<?php foreach ($socialLinks as $network => $icon): ?>
                <li>
                    <a href="#top" aria-label="QuickPOS on <?= e($network) ?> (placeholder link)" title="<?= e($network) ?>">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icon ?></svg>
                    </a>
                </li>
<?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> QuickPOS. All rights reserved.</p>
        <p>A fictional product built for the CS4002 semester project.</p>
    </div>
</footer>
