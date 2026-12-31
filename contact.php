<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/content.php';

portfolio_session_start();

$pageTitle       = 'Contact — ' . SITE_NAME;
$pageDescription = 'Contact Daniel Degu Demelash — Software Engineer, Distributed AI Systems Developer, and CEO of ENDOD DIGITAL HEALTH. Send a message for engineering collaboration, partnerships, or general inquiries.';
$activePage      = 'contact';

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     Page hero
     ====================================================================== -->
<section class="page-hero page-hero--compact" id="top" aria-labelledby="contact-page-title">
    <div class="container">
        <p class="mono-label"><span aria-hidden="true">//</span> get in touch</p>
        <h1 class="page-title" id="contact-page-title"><span class="weight-light">Get in</span> Touch</h1>
        <p class="page-lead">
            Whether it is engineering collaboration, a conversation about distributed AI systems, a partnership
            around digital health, or a simple question — send a message and I will reply as soon as I can.
        </p>
    </div>
</section>

<!-- ======================================================================
     Contact band (same secure form as the homepage)
     ====================================================================== -->
<?php require __DIR__ . '/includes/contact-section.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
