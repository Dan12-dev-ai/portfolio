<?php
/**
 * Shared page header and navigation.
 *
 * Pages set these variables before including this file:
 *   $pageTitle, $pageDescription, $activePage
 */

declare(strict_types=1);

if (!defined('PORTFOLIO_APP')) {
    require_once __DIR__ . '/../config/config.php';
}

$pageTitle       = $pageTitle ?? SITE_TITLE_HOME;
$pageDescription = $pageDescription ?? SITE_DESCRIPTION;
$activePage      = $activePage ?? 'home';
$currentFile     = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$canonicalPath   = $currentFile === 'index.php' ? '' : $currentFile;
$canonical       = rtrim(SITE_URL, '/') . '/' . $canonicalPath;
$ogImage         = rtrim(SITE_URL, '/') . '/assets/images/og-image.png';

/* Reference-style navigation: link, number, label, and the page it belongs to. */
$navItems = [
    ['href' => 'index.php#home',       'num' => '01', 'label' => 'home',       'page' => 'home',    'section' => 'home'],
    ['href' => 'about.php',            'num' => '02', 'label' => 'about',      'page' => 'about',   'section' => ''],
    ['href' => 'index.php#expertise',  'num' => '03', 'label' => 'expertise',  'page' => 'home',    'section' => 'expertise'],
    ['href' => 'index.php#work',       'num' => '04', 'label' => 'work',       'page' => 'home',    'section' => 'work'],
    ['href' => 'index.php#experience', 'num' => '05', 'label' => 'experience', 'page' => 'home',    'section' => 'experience'],
    ['href' => 'contact.php',          'num' => '06', 'label' => 'contact',    'page' => 'contact', 'section' => 'contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e(SITE_NAME) ?>">
    <meta name="theme-color" content="#1A191D">
    <link rel="canonical" href="<?= e($canonical) ?>">

    <!-- Open Graph / social -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Roboto+Mono:wght@400;500&display=swap">

    <script>document.documentElement.classList.add('js');</script>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "Daniel Degu Demelash",
        "jobTitle": "Software Engineer | Distributed AI Systems Developer | Technology Entrepreneur",
        "url": <?= json_encode(rtrim(SITE_URL, '/') . '/', JSON_UNESCAPED_SLASHES) ?>,
        "image": <?= json_encode(rtrim(SITE_URL, '/') . '/assets/images/profile.jpg', JSON_UNESCAPED_SLASHES) ?>,
        "worksFor": {
            "@type": "Organization",
            "name": "ENDOD DIGITAL HEALTH",
            "url": "https://endod-health.com/"
        },
        "sameAs": [
            <?= json_encode(LINKEDIN_URL, JSON_UNESCAPED_SLASHES) ?>,
            <?= json_encode(GITHUB_URL, JSON_UNESCAPED_SLASHES) ?>
        ]
    }
    </script>
</head>
<body class="page-<?= e($activePage) ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header" data-site-header>
        <div class="header-inner">
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
                <span class="nav-toggle-lines" aria-hidden="true"></span>
                <span class="visually-hidden">Open menu</span>
            </button>

            <a class="brand" href="index.php" aria-label="<?= e(SITE_NAME) ?> — home">
                DanielDegu<span class="brand-dots" aria-hidden="true">.__</span>
            </a>

            <nav class="site-nav" id="site-nav" data-site-nav aria-label="Primary">
                <ul class="nav-list">
                    <?php foreach ($navItems as $item): ?>
                        <?php
                        $isActive = false;
                        if ($activePage === 'home' && $item['label'] === 'home') {
                            $isActive = true;
                        }
                        if ($activePage === 'about' && $item['page'] === 'about') {
                            $isActive = true;
                        }
                        if ($activePage === 'contact' && $item['page'] === 'contact') {
                            $isActive = true;
                        }
                        ?>
                        <li>
                            <a
                                class="nav-link<?= $isActive ? ' is-active' : '' ?>"
                                href="<?= e($item['href']) ?>"
                                data-nav-section="<?= e($item['section']) ?>"
                                <?= $isActive ? 'aria-current="page"' : '' ?>
                            >
                                <span class="nav-num" aria-hidden="true"><?= e($item['num']) ?></span>
                                <span class="nav-slash" aria-hidden="true">//</span>
                                <span class="nav-label"><?= e($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="nav-backdrop" data-nav-backdrop aria-hidden="true"></div>
        </div>
    </header>

    <main id="main">
