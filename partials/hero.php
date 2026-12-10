<?php
// Demo data for the product mockup. It is illustrative only.
$mockProducts = [
    ['name' => 'Flat White', 'price' => 'Rs 550', 'tone' => 'a'],
    ['name' => 'Iced Latte', 'price' => 'Rs 620', 'tone' => 'b'],
    ['name' => 'Croissant', 'price' => 'Rs 380', 'tone' => 'c'],
    ['name' => 'Club Sandwich', 'price' => 'Rs 890', 'tone' => 'd'],
    ['name' => 'Lemon Tart', 'price' => 'Rs 450', 'tone' => 'b'],
    ['name' => 'Green Tea', 'price' => 'Rs 300', 'tone' => 'a'],
];
$mockOrder = [
    ['qty' => 2, 'name' => 'Flat White', 'total' => '1,100'],
    ['qty' => 1, 'name' => 'Croissant', 'total' => '380'],
    ['qty' => 1, 'name' => 'Club Sandwich', 'total' => '890'],
];
?>
<section class="hero" id="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Point of sale for busy counters</span>
            <h1>Ring up every sale in seconds, not minutes.</h1>
            <p class="hero-sub">
                QuickPOS brings checkout, stock and daily sales reports into one screen,
                so your staff serve customers faster and you always know what sold.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="#pricing">Get Started</a>
                <a class="btn btn-outline btn-lg" href="#features">See features</a>
            </div>
            <ul class="hero-points">
                <li>No card needed to try it</li>
                <li>Works on tablet and desktop</li>
            </ul>
        </div>

        <div class="hero-visual">
            <div class="pos" role="img" aria-label="QuickPOS checkout screen showing a product grid and an order of three items totalling Rs 2,370">
                <div class="pos-bar" aria-hidden="true">
                    <span class="pos-bar-title">QuickPOS &middot; Counter 1</span>
                    <span class="pos-bar-status">Online</span>
                </div>
                <div class="pos-body" aria-hidden="true">
                    <div class="pos-catalog">
                        <div class="pos-tabs">
                            <span class="pos-tab is-active">All</span>
                            <span class="pos-tab">Drinks</span>
                            <span class="pos-tab">Bakery</span>
                            <span class="pos-tab">Meals</span>
                        </div>
                        <div class="pos-products">
<?php foreach ($mockProducts as $product): ?>
                            <div class="pos-product">
                                <span class="pos-thumb pos-thumb-<?= e($product['tone']) ?>"></span>
                                <span class="pos-product-name"><?= e($product['name']) ?></span>
                                <span class="pos-product-price"><?= e($product['price']) ?></span>
                            </div>
<?php endforeach; ?>
                        </div>
                    </div>
                    <div class="pos-ticket">
                        <div class="pos-ticket-head">Order #1042</div>
                        <ul class="pos-lines">
<?php foreach ($mockOrder as $line): ?>
                            <li>
                                <span class="pos-qty"><?= e((string) $line['qty']) ?>&times;</span>
                                <span class="pos-line-name"><?= e($line['name']) ?></span>
                                <span class="pos-line-total"><?= e($line['total']) ?></span>
                            </li>
<?php endforeach; ?>
                        </ul>
                        <div class="pos-total">
                            <span>Total</span>
                            <strong>Rs 2,370</strong>
                        </div>
                        <div class="pos-pay">Charge Rs 2,370</div>
                    </div>
                </div>
            </div>
            <div class="hero-chip" aria-hidden="true">
                <span class="hero-chip-label">Today's sales</span>
                <strong>Rs 84,250</strong>
                <span class="hero-chip-trend">64 orders so far</span>
            </div>
        </div>
    </div>
</section>
