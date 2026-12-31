<?php
/**
 * Contact band: direct channels on the left, secure contact form on the right.
 *
 * Used by index.php (home) and contact.php. Starts the session itself so flash
 * messages from backend/contact-handler.php can be shown.
 */

declare(strict_types=1);

if (!defined('PORTFOLIO_APP')) {
    require_once __DIR__ . '/../config/config.php';
}

portfolio_session_start();

$csrf        = csrf_token();
$formStarted = form_timestamp_token();
$success     = flash_get('contact_success');
$errors      = flash_get('contact_errors', []);
$old         = flash_get('contact_old', []);
$errors      = is_array($errors) ? $errors : [];
$old         = is_array($old) ? $old : [];

$oldName    = isset($old['name']) ? (string) $old['name'] : '';
$oldEmail   = isset($old['email']) ? (string) $old['email'] : '';
$oldSubject = isset($old['subject']) ? (string) $old['subject'] : '';
$oldMessage = isset($old['message']) ? (string) $old['message'] : '';

$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$returnTo      = in_array($currentScript, ['index.php', 'contact.php'], true) ? $currentScript : 'contact.php';
$fieldSuffix   = str_replace('.', '-', $returnTo);

$subjects = [
    'Engineering collaboration',
    'Distributed AI systems',
    'ENDOD DIGITAL HEALTH',
    'Speaking or partnership',
    'General inquiry',
];
?>
<section class="contact-band" id="contact" aria-labelledby="contact-title">
    <div class="contact-grid">
        <div class="contact-panel reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> contact</p>
            <h2 class="contact-title" id="contact-title">Let&rsquo;s Build Something <span class="text-cyan">Meaningful.</span></h2>
            <p class="contact-text">
                Interested in engineering, distributed intelligence, technology innovation, or strategic
                collaboration? Let&rsquo;s connect.
            </p>

            <a class="contact-email" href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>

            <ul class="contact-links" aria-label="Direct links">
                <li><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><span class="link-slash" aria-hidden="true">//</span> email</a></li>
                <li><a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer"><span class="link-slash" aria-hidden="true">//</span> linkedin <span aria-hidden="true">↗</span></a></li>
                <li><a href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer"><span class="link-slash" aria-hidden="true">//</span> github <span aria-hidden="true">↗</span></a></li>
                <li><a href="<?= e(COMPANY_URL) ?>" target="_blank" rel="noopener noreferrer"><span class="link-slash" aria-hidden="true">//</span> endod-health.com <span aria-hidden="true">↗</span></a></li>
            </ul>

            <p class="contact-availability">
                <span class="status-dot" aria-hidden="true"></span>
                <?= e(AVAILABILITY_TEXT) ?>
            </p>
        </div>

        <div class="contact-tile reveal" style="--reveal-delay: .08s">
            <p class="mono-label mono-label--light"><span aria-hidden="true">//</span> send a message</p>

            <form class="contact-form" action="backend/contact-handler.php" method="post" data-contact-form aria-describedby="form-note">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input type="hidden" name="form_started" value="<?= e($formStarted) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                <!-- Honeypot: hidden from people, catches simple bots -->
                <div class="hp-field" aria-hidden="true">
                    <label for="website-<?= e($fieldSuffix) ?>">Website</label>
                    <input type="text" id="website-<?= e($fieldSuffix) ?>" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="name-<?= e($fieldSuffix) ?>">Full name <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="name-<?= e($fieldSuffix) ?>"
                            name="name"
                            value="<?= e($oldName) ?>"
                            placeholder="Your full name"
                            autocomplete="name"
                            required
                            minlength="2"
                            maxlength="100"
                        >
                    </div>
                    <div class="field">
                        <label for="email-<?= e($fieldSuffix) ?>">Email <span aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="email-<?= e($fieldSuffix) ?>"
                            name="email"
                            value="<?= e($oldEmail) ?>"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            maxlength="254"
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="subject-<?= e($fieldSuffix) ?>">Subject <span aria-hidden="true">*</span></label>
                    <select id="subject-<?= e($fieldSuffix) ?>" name="subject" required>
                        <option value="" disabled <?= $oldSubject === '' ? 'selected' : '' ?>>Choose a topic</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= e($subject) ?>"<?= $oldSubject === $subject ? ' selected' : '' ?>><?= e($subject) ?></option>
                        <?php endforeach; ?>
                        <?php if ($oldSubject !== '' && !in_array($oldSubject, $subjects, true)): ?>
                            <option value="<?= e($oldSubject) ?>" selected><?= e($oldSubject) ?></option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="message-<?= e($fieldSuffix) ?>">Message <span aria-hidden="true">*</span></label>
                    <textarea
                        id="message-<?= e($fieldSuffix) ?>"
                        name="message"
                        rows="4"
                        placeholder="Tell me what you have in mind…"
                        required
                        minlength="10"
                        maxlength="5000"
                    ><?= e($oldMessage) ?></textarea>
                    <span class="field-hint">10 to 5000 characters.</span>
                </div>

                <div class="form-footer">
                    <p class="form-footer-note" id="form-note">Your details are used only to reply to this message.</p>
                    <button class="btn btn--dark" type="submit">
                        Send message <span class="btn-arrow" aria-hidden="true">→</span>
                    </button>
                </div>

                <div
                    class="form-status<?= ($success !== null || $errors) ? ' is-visible ' . ($success !== null ? 'is-success' : 'is-error') : '' ?>"
                    data-form-status
                    role="status"
                    aria-live="polite"
                    tabindex="-1"
                >
                    <?php if ($success !== null): ?>
                        <p><?= e((string) $success) ?></p>
                    <?php elseif ($errors): ?>
                        <p>Please check the form and try again.</p>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e((string) $error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</section>
