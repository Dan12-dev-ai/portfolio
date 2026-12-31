<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/content.php';

portfolio_session_start();

$pageTitle       = 'Daniel Degu Demelash — Software Engineer & Technology Entrepreneur';
$pageDescription = 'Portfolio of Daniel Degu Demelash — Software Engineer, Distributed AI Systems Developer, and CEO of ENDOD DIGITAL HEALTH. Exploring distributed systems, agentic AI, and scalable digital infrastructure.';
$activePage      = 'home';

/* Featured project (first item) and filter counts */
$featuredProject = $projects[0];
$filterCounts    = array_fill_keys(array_keys($projectFilters), 0);
foreach ($projects as $project) {
    $filterCounts['all']++;
    foreach ($project['categories'] as $categoryKey) {
        if (isset($filterCounts[$categoryKey])) {
            $filterCounts[$categoryKey]++;
        }
    }
}

/* Expertise cards */
$expertiseCards = [
    [
        'tone'  => 'pink',
        'icon'  => 'monitor',
        'title' => '<span class="marker marker--pink">Software &amp; Systems</span><br>Engineering',
        'sub'   => 'Python · Backend · Linux',
        'text'  => 'Experienced in backend engineering, system design, and distributed architecture, with a focus on reliable and scalable software.',
        'tags'  => ['Python', 'Backend Engineering', 'Distributed Systems', 'API Architecture', 'System Design', 'Database Engineering', 'Linux', 'Software Architecture'],
    ],
    [
        'tone'  => 'blue',
        'icon'  => 'network',
        'title' => '<span class="marker marker--blue">AI &amp; Distributed</span><br>Agent Swarms',
        'sub'   => 'Agentic AI · Orchestration · RAG',
        'text'  => 'Building and exploring agentic AI systems where specialised agents coordinate, share context, and complete complex tasks together.',
        'tags'  => ['Agentic AI', 'Multi-Agent Systems', 'Agent Orchestration', 'Agent Communication', 'Task Decomposition', 'LLM Integration', 'RAG', 'Autonomous Workflows'],
    ],
    [
        'tone'  => 'orange',
        'icon'  => 'layers',
        'title' => '<span class="marker marker--orange">Technology &amp;</span><br>Entrepreneurship',
        'sub'   => 'Full-stack · Product · Leadership',
        'text'  => 'Combining full-stack development with product thinking and technical leadership to turn ideas into working products.',
        'tags'  => ['Full-Stack Web Development', 'HTML5', 'CSS3', 'JavaScript', 'PHP', 'Product Engineering', 'Technical Leadership', 'Startup Development'],
    ],
];

$expertiseIcons = [
    'monitor' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="8" width="38" height="26" rx="3"/><path d="M18 40h12M24 34v6"/><path d="M14 18l5 4-5 4M23 27h8"/></svg>',
    'network' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="24" cy="24" r="5"/><circle cx="9" cy="11" r="3.4"/><circle cx="39" cy="11" r="3.4"/><circle cx="9" cy="37" r="3.4"/><circle cx="39" cy="37" r="3.4"/><path d="M11.6 13.4l8.4 6.8M36.4 13.4L28 20.2M11.6 34.6l8.4-6.8M36.4 34.6L28 27.8"/></svg>',
    'layers'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 6l17 9-17 9L7 15l17-9z"/><path d="M7 24l17 9 17-9M7 33l17 9 17-9"/></svg>',
];

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     01 · Hero
     ====================================================================== -->
<section class="hero" id="home" aria-labelledby="hero-name">
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-grid-lines"></div>
        <div class="hero-orb"></div>
        <div class="hero-shape hero-shape--cube-a"></div>
        <div class="hero-shape hero-shape--cube-b"></div>
        <div class="hero-shape hero-shape--ring"></div>
    </div>

    <div class="hero-inner">
        <div class="hero-portrait">
            <img
                src="assets/images/profile.jpg"
                alt="Portrait of Daniel Degu Demelash"
                width="400"
                height="400"
                fetchpriority="high"
            >
        </div>

        <h1 class="hero-name" id="hero-name">Daniel Degu Demelash</h1>

        <p class="hero-role">Software Engineer, Distributed AI Systems Developer &amp; Technology Entrepreneur</p>

        <p class="hero-quote">
            &ldquo;I engineer software systems, explore distributed intelligence, and build technology that
            solves real-world problems.&rdquo;
        </p>

        <div class="hero-social">
            <a class="social-pill" href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">//</span> LinkedIn <span aria-hidden="true">↗</span>
            </a>
            <a class="social-pill" href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">//</span> GitHub <span aria-hidden="true">↗</span>
            </a>
            <a class="social-pill" href="mailto:<?= e(CONTACT_EMAIL) ?>">
                <span aria-hidden="true">//</span> Email
            </a>
            <a class="social-pill" href="<?= e(COMPANY_URL) ?>" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">//</span> ENDOD <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>

    <a class="scroll-cue" href="#expertise" aria-label="Scroll to expertise">
        <span class="scroll-mouse" aria-hidden="true"><span class="scroll-wheel"></span></span>
    </a>
</section>

<!--
     Section 02 "Featured In" is intentionally omitted.
     No verified publications or features are available yet.
-->

<!-- ======================================================================
     03 · My Expertise
     ====================================================================== -->
<section class="section expertise" id="expertise" aria-labelledby="expertise-title">
    <div class="bg-code bg-code--right" aria-hidden="true"><code>&lt;section class="expertise"&gt;
  &lt;h2&gt;My Expertise&lt;/h2&gt;
  &lt;article&gt;software &amp; systems&lt;/article&gt;
  &lt;article&gt;ai &amp; agent swarms&lt;/article&gt;
  &lt;article&gt;technology &amp; entrepreneurship&lt;/article&gt;
&lt;/section&gt;</code></div>

    <div class="container">
        <div class="section-head reveal">
            <h2 class="section-title" id="expertise-title"><span class="weight-light">My</span> Expertise</h2>
        </div>

        <div class="expertise-list">
            <?php foreach ($expertiseCards as $index => $card): ?>
                <article
                    class="expertise-card expertise-card--<?= e($card['tone']) ?> reveal"
                    style="--reveal-delay: <?= number_format($index * 0.08, 2) ?>s"
                >
                    <div class="expertise-top">
                        <span class="expertise-icon"><?= $expertiseIcons[$card['icon']] ?></span>
                        <div>
                            <h3 class="expertise-card-title"><?= $card['title'] ?></h3>
                            <p class="expertise-sub"><?= e($card['sub']) ?></p>
                        </div>
                    </div>

                    <div class="code-note">
                        <span class="code-tag">&lt;h3&gt;</span>
                        <p class="code-note-body"><?= e($card['text']) ?></p>
                        <span class="code-tag">&lt;/h3&gt;</span>
                    </div>

                    <ul class="skill-list" aria-label="Skills">
                        <?php foreach ($card['tags'] as $tag): ?>
                            <li class="skill-chip"><?= e($tag) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================================
     04 · Personal Philosophy
     ====================================================================== -->
<section class="quote-section" id="philosophy" aria-labelledby="philosophy-title">
    <div class="bg-code bg-code--center" aria-hidden="true"><code>&lt;!-- think in systems, build for impact --&gt;
&lt;blockquote&gt;Engineering is the bridge between an idea and its effect on the world.&lt;/blockquote&gt;</code></div>

    <div class="quote-inner reveal">
        <h2 class="visually-hidden" id="philosophy-title">Personal Philosophy</h2>
        <span class="quote-mark" aria-hidden="true">&ldquo;</span>
        <blockquote class="quote-text">
            Think beyond individual components. Engineer systems that create meaningful impact.
        </blockquote>
        <p class="quote-author"><span aria-hidden="true">—</span> Daniel Degu Demelash</p>
    </div>
</section>

<!-- ======================================================================
     05 & 06 · My Work, featured project, filters
     ====================================================================== -->
<section class="section work" id="work" aria-labelledby="work-title">
    <div class="container">
        <div class="work-grid">
            <div class="work-intro reveal">
                <h2 class="work-title" id="work-title"><span class="weight-light">My</span><br>Work</h2>
                <p class="work-lead">
                    I build digital products, explore intelligent system architectures, and develop software
                    infrastructure that addresses real-world challenges.
                </p>
            </div>

            <article class="featured-project reveal" style="--reveal-delay: .08s" aria-labelledby="featured-title">
                <div class="featured-media">
                    <img
                        src="<?= e($featuredProject['image']) ?>"
                        alt="<?= e($featuredProject['name']) ?> cover image"
                        width="1200"
                        height="750"
                        loading="lazy"
                    >
                </div>
                <div class="featured-meta">
                    <p class="mono-label"><span aria-hidden="true">//</span> featured project</p>
                    <h3 class="featured-title" id="featured-title"><?= e($featuredProject['name']) ?></h3>
                    <p class="featured-role"><?= e($featuredProject['role']) ?></p>
                    <p class="featured-desc"><?= e($featuredProject['description']) ?></p>
                    <div class="featured-actions">
                        <?php if (!empty($featuredProject['link'])): ?>
                            <a class="btn btn--purple" href="<?= e($featuredProject['link']) ?>" target="_blank" rel="noopener noreferrer">
                                View Project <span class="btn-arrow" aria-hidden="true">↗</span>
                            </a>
                        <?php endif; ?>
                        <button class="btn btn--outline" type="button" data-project-open="<?= e($featuredProject['id']) ?>">
                            Project details
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <div class="work-filters reveal" role="group" aria-label="Filter projects">
            <span class="filter-label">Filter by</span>
            <?php foreach ($projectFilters as $key => $label): ?>
                <button
                    class="filter-btn<?= $key === 'all' ? ' is-active' : '' ?>"
                    type="button"
                    data-filter="<?= e($key) ?>"
                    aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"
                >
                    <?= e($label) ?><sup class="filter-count"><?= str_pad((string) $filterCounts[$key], 2, '0', STR_PAD_LEFT) ?></sup>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <article
                    class="project-card"
                    data-project-card
                    data-categories="<?= e(implode(' ', $project['categories'])) ?>"
                >
                    <button
                        class="project-cover"
                        type="button"
                        data-project-open="<?= e($project['id']) ?>"
                        aria-label="View details for <?= e($project['name']) ?>"
                    >
                        <img
                            src="<?= e($project['image']) ?>"
                            alt="<?= e($project['name']) ?> cover image"
                            width="1200"
                            height="750"
                            loading="lazy"
                        >
                        <span class="project-cover-hint" aria-hidden="true">View details <span aria-hidden="true">↗</span></span>
                    </button>

                    <div class="project-body">
                        <div class="project-meta">
                            <span class="project-cat"><?= e($project['category']) ?></span>
                            <span class="project-status"><?= e($project['status']) ?></span>
                        </div>
                        <h3 class="project-name"><?= e($project['name']) ?></h3>
                        <p class="project-desc"><?= e($project['description']) ?></p>

                        <ul class="project-stack" aria-label="Technology stack">
                            <?php foreach ($project['stack'] as $item): ?>
                                <li class="skill-chip"><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="project-actions">
                            <button class="link-arrow" type="button" data-project-open="<?= e($project['id']) ?>">
                                View details <span aria-hidden="true">→</span>
                            </button>
                            <?php if (!empty($project['link'])): ?>
                                <a class="link-arrow" href="<?= e($project['link']) ?>" target="_blank" rel="noopener noreferrer">
                                    Visit website <span aria-hidden="true">↗</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="project-empty" data-projects-empty hidden>No projects match this filter.</p>
    </div>
</section>

<!-- ======================================================================
     07 · Professional Experience
     ====================================================================== -->
<section class="section section--line" id="experience" aria-labelledby="experience-title">
    <div class="container">
        <div class="section-head reveal">
            <h2 class="section-title" id="experience-title"><span class="weight-light">Professional</span><br>Experience</h2>
        </div>

        <div class="experience-list">
            <?php foreach ($experience as $index => $job): ?>
                <?php
                $isOpen   = $index === 0;
                $panelId  = 'exp-panel-' . $index;
                $buttonId = 'exp-trigger-' . $index;
                ?>
                <article class="exp-item reveal<?= $isOpen ? ' is-open' : '' ?>" style="--reveal-delay: <?= number_format($index * 0.07, 2) ?>s">
                    <h3>
                        <button
                            class="exp-trigger"
                            type="button"
                            id="<?= e($buttonId) ?>"
                            aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                            aria-controls="<?= e($panelId) ?>"
                            data-exp-toggle
                        >
                            <span class="exp-role">
                                <?= e($job['role']) ?> <span class="exp-at">@</span> <?= e($job['company']) ?>
                            </span>
                            <span class="exp-side">
                                <span class="exp-period"><?= e($job['period']) ?></span>
                                <span class="exp-toggle-icon" aria-hidden="true"></span>
                            </span>
                        </button>
                    </h3>

                    <div class="exp-panel" id="<?= e($panelId) ?>" role="region" aria-labelledby="<?= e($buttonId) ?>">
                        <div class="exp-panel-inner"<?= $isOpen ? '' : ' inert' ?>>
                            <div class="exp-panel-content">
                                <p><?= e($job['summary']) ?></p>

                                <p class="exp-focus-label">// focus</p>
                                <ul class="exp-focus">
                                    <?php foreach ($job['focus'] as $focus): ?>
                                        <li><?= e($focus) ?></li>
                                    <?php endforeach; ?>
                                </ul>

                                <div class="exp-stack" aria-label="Areas of work">
                                    <?php foreach ($job['stack'] as $item): ?>
                                        <span class="skill-chip"><?= e($item) ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <?php if (!empty($job['url'])): ?>
                                    <a class="exp-link" href="<?= e($job['url']) ?>" target="_blank" rel="noopener noreferrer">
                                        Visit endod-health.com <span aria-hidden="true">&nbsp;↗</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="experience-note">More roles will be listed here when verified details are available.</p>
    </div>
</section>

<!-- ======================================================================
     Optional testimonials — hidden until real quotes exist in config/content.php
     ====================================================================== -->
<?php if (!empty($testimonials)): ?>
    <section class="section testimonials" id="testimonials" aria-labelledby="testimonials-title">
        <div class="container">
            <div class="section-head reveal">
                <p class="mono-label"><span aria-hidden="true">//</span> testimonials</p>
                <h2 class="section-title" id="testimonials-title"><span class="weight-light">Kind</span> Words</h2>
            </div>

            <div class="testimonial-controls">
                <button class="carousel-btn" type="button" data-testimonial-prev aria-label="Previous testimonial">
                    <span aria-hidden="true">←</span>
                </button>
                <button class="carousel-btn" type="button" data-testimonial-next aria-label="Next testimonial">
                    <span aria-hidden="true">→</span>
                </button>
            </div>

            <div class="testimonial-track" data-testimonial-track>
                <?php foreach ($testimonials as $testimonial): ?>
                    <article class="testimonial-tile testimonial-tile--<?= e($testimonial['tone'] ?? 'purple') ?>">
                        <svg class="testimonial-quote-icon" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true">
                            <path d="M20 10c-7 3-12 9-12 17v11h15V23h-7c0-4 2-7 6-9l-2-4zm22 0c-7 3-12 9-12 17v11h15V23h-7c0-4 2-7 6-9l-2-4z"/>
                        </svg>
                        <p class="testimonial-text"><?= e($testimonial['quote']) ?></p>
                        <p class="testimonial-name">— <?= e($testimonial['name']) ?></p>
                        <p class="testimonial-role"><?= e($testimonial['role']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ======================================================================
     08 · Contact
     ====================================================================== -->
<?php require __DIR__ . '/includes/contact-section.php'; ?>

<!-- ======================================================================
     Project detail dialog + data
     ====================================================================== -->
<dialog class="project-modal" data-project-modal aria-labelledby="project-modal-title">
    <div class="modal-scroll">
        <div class="modal-cover">
            <img data-modal-cover src="" alt="">
            <button class="modal-close" type="button" data-modal-close aria-label="Close project details">×</button>
        </div>
        <div class="modal-body">
            <p class="modal-meta">
                <span class="project-cat" data-modal-category></span>
                <span class="project-status" data-modal-status></span>
            </p>
            <h2 class="modal-title" id="project-modal-title" data-modal-title></h2>
            <p class="modal-role" data-modal-role></p>
            <p class="modal-details" data-modal-details></p>
            <div class="modal-stack">
                <p class="modal-stack-title">// stack &amp; focus</p>
                <div class="skill-list" data-modal-stack></div>
            </div>
            <div class="modal-actions" data-modal-actions></div>
            <div class="modal-actions">
                <button class="btn btn--outline btn--sm" type="button" data-modal-close>Close</button>
            </div>
        </div>
    </div>
</dialog>

<script type="application/json" id="projects-data"><?= json_encode($projects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
