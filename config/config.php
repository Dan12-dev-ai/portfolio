<?php
/**
 * Global configuration and small shared helpers.
 *
 * Edit the values below to customise the website.
 * Do not commit real secrets to source control.
 */

declare(strict_types=1);

if (!defined('PORTFOLIO_APP')) {
    define('PORTFOLIO_APP', true);
}

/* ---------------------------------------------------------------------------
 * Site identity
 * ------------------------------------------------------------------------ */
define('SITE_NAME', 'Daniel Degu Demelash');
define('SITE_ROLE', 'Software Engineer | Distributed AI Systems Developer | Technology Entrepreneur');
define('SITE_TITLE_HOME', 'Daniel Degu Demelash — Software Engineer & Technology Entrepreneur');
define('SITE_DESCRIPTION', 'Portfolio of Daniel Degu Demelash — Software Engineer, Distributed AI Systems Developer, and CEO of ENDOD DIGITAL HEALTH. Exploring intelligent, distributed, and scalable software systems.');
define('SITE_URL', 'https://danid.vercel.app'); // No trailing slash. Used for canonical and Open Graph URLs.

/* ---------------------------------------------------------------------------
 * Contact details (placeholders — replace with real values)
 * ------------------------------------------------------------------------ */
define('CONTACT_EMAIL', 'danieldegu909@gmail.com');          // Where contact form messages are sent
define('CONTACT_FROM_EMAIL', 'no-reply@danid.vercel.app');  // Envelope/From address for PHP mail()
define('LINKEDIN_URL', 'https://www.linkedin.com/in/daniel-degu-0a086b3b3');
define('GITHUB_URL', 'https://github.com/Dan12-dev-ai');

/* ---------------------------------------------------------------------------
 * Availability indicator (shown in the navigation bar)
 * ------------------------------------------------------------------------ */
define('AVAILABILITY_TEXT', 'Available for select projects');

/* ---------------------------------------------------------------------------
 * Company
 * ------------------------------------------------------------------------ */
define('COMPANY_NAME', 'ENDOD DIGITAL HEALTH');
define('COMPANY_URL', 'https://endod-health.com/');

/* ---------------------------------------------------------------------------
 * Sessions and security
 * ------------------------------------------------------------------------ */
define('SESSION_NAME', 'dd_portfolio_session');
/* Change this to a long random string on your server. Used to sign form timestamps. */
define('APP_SECRET', '1f44c2a43116d7fad8d11f415e9a216d186c58cd913e3758dd9c872140e22784');
define('FORM_MIN_SECONDS', 3);   // A human should need at least this long to fill the form
define('FORM_MAX_SECONDS', 7200); // Reject very old form tokens (2 hours)
define('RATE_LIMIT_SECONDS', 15); // Minimum gap between two messages from one session

/* ---------------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------------ */

/** Escape a value for safe HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Start the PHP session with secure cookie settings. */
function portfolio_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSION_NAME);
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Return (and create, if needed) the CSRF token for this session. */
function csrf_token(): string
{
    portfolio_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Constant-time CSRF check. */
function csrf_is_valid(?string $token): bool
{
    portfolio_session_start();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Build a signed timestamp token to detect instant (bot) form submits. */
function form_timestamp_token(): string
{
    $time = (string) time();
    return $time . '.' . hash_hmac('sha256', $time, APP_SECRET);
}

/** Validate the signed timestamp token. Returns elapsed seconds, or null if invalid. */
function form_timestamp_elapsed(?string $token): ?int
{
    if (!is_string($token) || !str_contains($token, '.')) {
        return null;
    }
    [$time, $signature] = explode('.', $token, 2);
    if (!ctype_digit($time)) {
        return null;
    }
    $expected = hash_hmac('sha256', $time, APP_SECRET);
    if (!hash_equals($expected, $signature)) {
        return null;
    }
    return time() - (int) $time;
}

/** Store a one-time flash value in the session. */
function flash_set(string $key, mixed $value): void
{
    portfolio_session_start();
    $_SESSION['flash'][$key] = $value;
}

/** Read and remove a flash value. */
function flash_get(string $key, mixed $default = null): mixed
{
    portfolio_session_start();
    if (!isset($_SESSION['flash'][$key])) {
        return $default;
    }
    $value = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $value;
}

/** True when the current script is the given page name (for nav highlighting). */
function is_active_page(string $page): bool
{
    global $activePage;
    return isset($activePage) && $activePage === $page;
}
