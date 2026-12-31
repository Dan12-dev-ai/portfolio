<?php
/**
 * Shared page footer and floating scroll-to-top control.
 */
declare(strict_types=1);
?>
    </main>

    <footer class="site-footer" aria-label="Footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <a class="brand brand--footer" href="index.php" aria-label="<?= e(SITE_NAME) ?> — home">
                    DanielDegu<span class="brand-dots" aria-hidden="true">.__</span>
                </a>
                <p class="footer-name"><?= e(SITE_NAME) ?></p>
                <p class="footer-role"><?= e(SITE_ROLE) ?></p>
            </div>

            <nav class="footer-nav" aria-label="Footer">
                <p class="footer-heading">// navigate</p>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="index.php#work">Work</a></li>
                    <li><a href="index.php#experience">Experience</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>

            <div class="footer-social">
                <p class="footer-heading">// connect</p>
                <ul>
                    <li><a href="mailto:<?= e(CONTACT_EMAIL) ?>">Email</a></li>
                    <li><a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">LinkedIn <span aria-hidden="true">↗</span></a></li>
                    <li><a href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a></li>
                    <li><a href="<?= e(COMPANY_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(COMPANY_NAME) ?> <span aria-hidden="true">↗</span></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <span class="brand-dots" aria-hidden="true">//</span> <?= e(SITE_NAME) ?>. All rights reserved.</p>
            <p class="footer-built">Built with HTML, CSS, vanilla JavaScript, and PHP.</p>
            <a class="footer-top-link" href="#main" data-scroll-top>Back to top <span aria-hidden="true">↑</span></a>
        </div>
    </footer>

    <button class="scroll-top" type="button" aria-label="Scroll to top" data-scroll-top>
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 19V5M5.5 11.5L12 5l6.5 6.5"/>
        </svg>
    </button>

    <script type="module" src="assets/js/main.js"></script>
</body>
</html>
