<?php
// Plans shown on the landing page. Prices are placeholders; there is no payment processing.
$plans = [
    [
        'name'     => 'Basic',
        'price'    => '0',
        'period'   => 'forever',
        'summary'  => 'For a single counter getting started.',
        'features' => ['1 register', 'Up to 100 products', 'Daily sales summary', 'Email support'],
        'cta'      => 'Start free',
        'featured' => false,
    ],
    [
        'name'     => 'Pro',
        'price'    => '2,900',
        'period'   => 'per month',
        'summary'  => 'For growing shops that track stock closely.',
        'features' => ['Up to 5 registers', 'Unlimited products', 'Low-stock alerts', 'Customer loyalty points', 'Priority support'],
        'cta'      => 'Choose Pro',
        'featured' => true,
    ],
    [
        'name'     => 'Enterprise',
        'price'    => '7,900',
        'period'   => 'per month',
        'summary'  => 'For multi-branch businesses.',
        'features' => ['Unlimited registers', 'Multi-branch reports', 'Accounting integrations', 'Staff roles and permissions', 'Dedicated account manager'],
        'cta'      => 'Talk to sales',
        'featured' => false,
    ],
];
?>
<section class="section pricing" id="pricing">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Pricing</span>
            <h2>Simple plans that grow with your shop</h2>
            <p>Start free, upgrade when you add a second register. No setup fee on any plan.</p>
        </div>

        <ul class="plan-grid">
<?php foreach ($plans as $plan): ?>
            <li class="plan<?= $plan['featured'] ? ' plan-featured' : '' ?>">
<?php if ($plan['featured']): ?>
                <span class="plan-badge">Most popular</span>
<?php endif; ?>
                <h3><?= e($plan['name']) ?></h3>
                <p class="plan-summary"><?= e($plan['summary']) ?></p>
                <p class="plan-price">
                    <span class="plan-currency">Rs</span>
                    <strong><?= e($plan['price']) ?></strong>
                    <span class="plan-period"><?= e($plan['period']) ?></span>
                </p>
                <ul class="plan-features">
<?php foreach ($plan['features'] as $item): ?>
                    <li><?= e($item) ?></li>
<?php endforeach; ?>
                </ul>
                <a class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-outline' ?> btn-block" href="#contact"
                   aria-label="<?= e($plan['cta'] . ' with the ' . $plan['name'] . ' plan') ?>"><?= e($plan['cta']) ?></a>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
