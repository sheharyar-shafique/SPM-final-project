<?php
// Errors and old input are set by contact.php and shown once.
$contactErrors = $_SESSION['contact_errors'] ?? [];
$contactOld = $_SESSION['contact_old'] ?? [];
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

$contactFields = [
    'name'    => ['label' => 'Name', 'type' => 'text', 'autocomplete' => 'name', 'maxlength' => 80],
    'email'   => ['label' => 'Email', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254],
    'message' => ['label' => 'Message', 'type' => 'textarea', 'autocomplete' => 'off', 'maxlength' => 2000],
];
?>
<section class="section contact" id="contact">
    <div class="container contact-grid">
        <div class="contact-copy">
            <span class="eyebrow">Contact</span>
            <h2>Tell us about your shop</h2>
            <p>
                Send a message and our team will reply within one working day
                with a plan that fits your counter.
            </p>
            <ul class="contact-points">
                <li><strong>Email</strong> hello@quickpos.example</li>
                <li><strong>Hours</strong> Mon to Sat, 9am to 6pm</li>
            </ul>
        </div>

        <!-- novalidate: the server-side PHP validation is the source of truth. -->
        <form class="contact-form" action="contact.php" method="post" novalidate>
<?php if ($contactErrors !== []): ?>
            <div class="form-alert" role="alert">
                Your message was not sent. Please fix the highlighted
                <?= count($contactErrors) === 1 ? 'field' : 'fields' ?> and try again.
            </div>
<?php endif; ?>

<?php foreach ($contactFields as $field => $config): ?>
<?php
    $error = $contactErrors[$field] ?? null;
    $value = (string) ($contactOld[$field] ?? '');
    $describedBy = $error !== null ? ' aria-describedby="' . $field . '-error" aria-invalid="true"' : '';
?>
            <div class="form-field<?= $error !== null ? ' has-error' : '' ?>">
                <label for="contact-<?= e($field) ?>"><?= e($config['label']) ?></label>
<?php if ($config['type'] === 'textarea'): ?>
                <textarea id="contact-<?= e($field) ?>" name="<?= e($field) ?>" rows="5"
                          maxlength="<?= e((string) $config['maxlength']) ?>"<?= $describedBy ?>><?= e($value) ?></textarea>
<?php else: ?>
                <input id="contact-<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e($config['type']) ?>"
                       value="<?= e($value) ?>" autocomplete="<?= e($config['autocomplete']) ?>"
                       maxlength="<?= e((string) $config['maxlength']) ?>"<?= $describedBy ?>>
<?php endif; ?>
<?php if ($error !== null): ?>
                <p class="form-error" id="<?= e($field) ?>-error"><?= e($error) ?></p>
<?php endif; ?>
            </div>
<?php endforeach; ?>

            <button class="btn btn-primary btn-lg btn-block" type="submit">Send message</button>
        </form>
    </div>
</section>
