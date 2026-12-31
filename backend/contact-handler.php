<?php
/**
 * Contact form handler.
 *
 * Accepts POST only. Protects against CSRF, bots, and header injection.
 * Responds with JSON when the client asks for it (fetch), otherwise uses
 * the Post/Redirect/Get pattern back to the page that holds the form
 * (index.php or contact.php, selected by the hidden "return_to" field).
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

portfolio_session_start();

/** True when the client expects a JSON response. */
function client_wants_json(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return str_contains($accept, 'application/json');
}

/** Send a response and stop. */
function respond(bool $ok, string $message, array $errors = [], int $status = 200, array $old = []): void
{
    if (client_wants_json()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            ['ok' => $ok, 'message' => $message, 'errors' => array_values($errors)],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        exit;
    }

    if ($ok) {
        flash_set('contact_success', $message);
    } else {
        flash_set('contact_errors', $errors ?: [$message]);
        if ($old) {
            flash_set('contact_old', $old);
        }
    }

    // Only allow the two known pages (no open redirect).
    $returnTo   = (string) ($_POST['return_to'] ?? '');
    $targetPage = $returnTo === 'index.php' ? '../index.php' : '../contact.php';

    header('Location: ' . $targetPage . '#contact', true, 303);
    exit;
}

/** Length helper that works with or without mbstring. */
function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/** Remove control characters from a single-line value. */
function clean_line(string $value, int $maxLength): string
{
    $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = trim(preg_replace('/\s{2,}/u', ' ', $value) ?? '');
    return function_exists('mb_substr') ? mb_substr($value, 0, $maxLength, 'UTF-8') : substr($value, 0, $maxLength);
}

/** Remove control characters from a multi-line value, keeping line breaks. */
function clean_block(string $value, int $maxLength): string
{
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $value) ?? '';
    $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';
    $value = trim($value);
    return function_exists('mb_substr') ? mb_substr($value, 0, $maxLength, 'UTF-8') : substr($value, 0, $maxLength);
}

/* --------------------------------------------------------------------------
 * 1. Method check
 * ------------------------------------------------------------------------ */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    respond(false, 'Method not allowed.', ['This form accepts POST requests only.'], 405);
}

/* --------------------------------------------------------------------------
 * 2. CSRF protection
 * ------------------------------------------------------------------------ */
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    respond(false, 'Your session has expired.', ['Please reload the page and try again.'], 403);
}

/* --------------------------------------------------------------------------
 * 3. Spam protection — honeypot field and signed timestamp
 * ------------------------------------------------------------------------ */
$honeypot = isset($_POST['website']) ? trim((string) $_POST['website']) : '';
if ($honeypot !== '') {
    // A bot filled a field that is hidden from people. Pretend it worked.
    respond(true, 'Thank you. Your message has been sent.');
}

$elapsed = form_timestamp_elapsed($_POST['form_started'] ?? null);
if ($elapsed === null || $elapsed < FORM_MIN_SECONDS || $elapsed > FORM_MAX_SECONDS) {
    // Invalid, too fast, or expired form token. Drop silently.
    respond(true, 'Thank you. Your message has been sent.');
}

/* --------------------------------------------------------------------------
 * 4. Simple session rate limit
 * ------------------------------------------------------------------------ */
if (isset($_SESSION['contact_last_sent']) && (time() - (int) $_SESSION['contact_last_sent']) < RATE_LIMIT_SECONDS) {
    respond(false, 'Please wait a moment.', ['You just sent a message. Please wait a few seconds before sending another one.'], 429);
}

/* --------------------------------------------------------------------------
 * 5. Collect and validate input
 * ------------------------------------------------------------------------ */
$rawName    = isset($_POST['name']) ? (string) $_POST['name'] : '';
$rawEmail   = isset($_POST['email']) ? (string) $_POST['email'] : '';
$rawSubject = isset($_POST['subject']) ? (string) $_POST['subject'] : '';
$rawMessage = isset($_POST['message']) ? (string) $_POST['message'] : '';

$name    = clean_line($rawName, 100);
$email   = clean_line($rawEmail, 254);
$subject = clean_line($rawSubject, 150);
$message = clean_block($rawMessage, 5000);

$old = [
    'name'    => $name,
    'email'   => $email,
    'subject' => $subject,
    'message' => $message,
];

$errors = [];

if (text_length($name) < 2) {
    $errors[] = 'Please enter your full name (at least 2 characters).';
}

if ($email === '') {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
    $errors[] = 'Please enter a valid email address.';
}

if (text_length($subject) < 2) {
    $errors[] = 'Please enter a subject.';
}

if (text_length($message) < 10) {
    $errors[] = 'Please enter a message with at least 10 characters.';
} elseif (text_length($rawMessage) > 5000) {
    $errors[] = 'Your message is too long (5000 characters maximum).';
}

if ($errors) {
    respond(false, 'Please check the form and try again.', $errors, 422, $old);
}

/* --------------------------------------------------------------------------
 * 6. Send the email
 * ------------------------------------------------------------------------ */
$mailSubject = '[Portfolio] ' . $subject;
if (function_exists('mb_encode_mimeheader')) {
    $mailSubject = mb_encode_mimeheader($mailSubject, 'UTF-8', 'B', "\r\n");
}

$mailBody = "New message from the portfolio contact form.\n\n"
    . "Name: {$name}\n"
    . "Email: {$email}\n"
    . "Subject: {$subject}\n\n"
    . "Message:\n{$message}\n\n"
    . "--\n"
    . 'Sent: ' . date('Y-m-d H:i:s T') . "\n"
    . 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";

$headers = [
    'From: ' . SITE_NAME . ' <' . CONTACT_FROM_EMAIL . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
];

$sent = @mail(CONTACT_EMAIL, $mailSubject, $mailBody, implode("\r\n", $headers));

if (!$sent) {
    error_log('[portfolio] contact-handler: mail() failed for a valid form submission.');
    respond(
        false,
        'Your message could not be sent right now.',
        ['Please try again in a moment, or email me directly at ' . CONTACT_EMAIL . '.'],
        500,
        $old
    );
}

$_SESSION['contact_last_sent'] = time();
unset($_SESSION['contact_old']);

respond(true, 'Thank you. Your message has been sent. I will reply as soon as I can.');
