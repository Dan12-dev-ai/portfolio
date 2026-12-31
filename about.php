<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/content.php';

portfolio_session_start();

$pageTitle       = 'About — ' . SITE_NAME;
$pageDescription = 'About Daniel Degu Demelash — Software Engineer, Distributed AI Systems Developer, and CEO of ENDOD DIGITAL HEALTH. Background, technical expertise, engineering philosophy, and vision.';
$activePage      = 'about';

$expertiseAreas = [
    [
        'letter' => 'A',
        'tone'   => 'pink',
        'marker' => 'pink',
        'title'  => 'Artificial Intelligence',
        'text'   => 'Building practical AI features around models, tools, and structured workflows.',
        'tags'   => ['Agentic AI', 'Large Language Model Integration', 'AI Workflow Automation', 'Retrieval-Augmented Generation (RAG)', 'Tool Calling and Function Execution', 'AI Agent Orchestration'],
    ],
    [
        'letter' => 'B',
        'tone'   => 'blue',
        'marker' => 'blue',
        'title'  => 'Distributed Agent Swarm Development',
        'text'   => 'Exploring how specialised agents divide work, share context, and finish tasks together.',
        'tags'   => ['Multi-Agent Systems', 'Distributed Agent Architecture', 'Agent Communication', 'Agent Coordination', 'Task Decomposition', 'Autonomous Agent Workflows', 'Agent Memory Architecture', 'Multi-Agent Collaboration', 'Agent Execution and Orchestration'],
    ],
    [
        'letter' => 'C',
        'tone'   => 'orange',
        'marker' => 'orange',
        'title'  => 'Distributed Systems',
        'text'   => 'Designing services that communicate reliably, run concurrently, and scale.',
        'tags'   => ['Distributed System Architecture', 'Microservices Concepts', 'Asynchronous Processing', 'Event-Driven Architecture', 'API Communication', 'Fault Tolerance', 'System Scalability', 'Concurrent Processing', 'Message Queues'],
    ],
    [
        'letter' => 'D',
        'tone'   => 'cyan',
        'marker' => 'cyan',
        'title'  => 'DevOps and Infrastructure',
        'text'   => 'Shipping and operating applications with reliable tooling and clear visibility.',
        'tags'   => ['Linux', 'Git and GitHub', 'Docker', 'CI/CD Concepts', 'Application Deployment', 'System Monitoring', 'Logging and Observability'],
    ],
    [
        'letter' => 'E',
        'tone'   => 'purple',
        'marker' => 'purple',
        'title'  => 'Entrepreneurship and Leadership',
        'text'   => 'Combining technical depth with business understanding to move products forward.',
        'tags'   => ['Technical Leadership', 'Product Development', 'Startup Management', 'Team Coordination', 'Technology Strategy', 'Business Development', 'Strategic Partnerships'],
        'last'   => true,
    ],
];

$coreCapabilities = [
    'Software Engineering', 'Backend Development', 'System Architecture', 'AI Engineering', 'Multi-Agent Systems',
    'API Development', 'Database Architecture', 'Distributed Systems', 'DevOps and Software Deployment', 'Full-Stack Development',
];

$buildItems = [
    ['index' => '01', 'title' => 'Intelligent software infrastructure', 'text' => 'Scalable backend and full-stack systems that connect models, services, and data into one reliable product.'],
    ['index' => '02', 'title' => 'Distributed AI agent systems', 'text' => 'Architectures where specialised agents coordinate, exchange context, and complete complex workflows together.'],
    ['index' => '03', 'title' => 'Digital health platforms', 'text' => 'Integrated infrastructure through ENDOD DIGITAL HEALTH that links healthcare, fitness, and wellness services.'],
];

$pillars = [
    ['Company vision', 'Setting the direction for a connected health, fitness, and wellness platform.'],
    ['Product development', 'Shaping products from early concept to a usable, reliable service.'],
    ['Technical leadership', 'Guiding architecture and engineering decisions across the company.'],
    ['Digital health innovation', 'Exploring accessible technology for healthcare, fitness, and wellness.'],
    ['Partner ecosystem development', 'Building relationships with organisations that share the mission.'],
    ['Startup execution', 'Turning plans into shipped work with focused, practical steps.'],
    ['Engineering team leadership', 'Coordinating developers and keeping work aligned with the product.'],
];

$philosophy = [
    'Think in systems, not isolated components.',
    'Engineer for scalability and reliability.',
    'Build solutions around real problems.',
    'Combine technical depth with business understanding.',
    'Continuously explore emerging technologies.',
    'Prioritize execution, quality, and measurable impact.',
];

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     Page hero
     ====================================================================== -->
<section class="page-hero" id="top" aria-labelledby="about-title">
    <div class="container page-hero-grid">
        <div>
            <p class="mono-label"><span aria-hidden="true">//</span> about</p>
            <h1 class="page-title" id="about-title"><span class="weight-light">About</span> Daniel</h1>
            <p class="page-role">Software Engineer · Distributed AI Systems Developer · Technology Entrepreneur</p>
            <p class="page-lead">
                I am Daniel Degu Demelash, a Software Engineer and Technology Entrepreneur with a strong interest
                in building intelligent, distributed, and scalable software systems.
            </p>
            <div class="hero-social hero-social--left">
                <a class="social-pill" href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">//</span> LinkedIn <span aria-hidden="true">↗</span></a>
                <a class="social-pill" href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">//</span> GitHub <span aria-hidden="true">↗</span></a>
                <a class="social-pill" href="mailto:<?= e(CONTACT_EMAIL) ?>"><span aria-hidden="true">//</span> Email</a>
            </div>
        </div>

        <div class="about-portrait">
            <img src="assets/images/profile.jpg" alt="Portrait of Daniel Degu Demelash" width="400" height="400" fetchpriority="high">
        </div>
    </div>
</section>

<!-- ======================================================================
     01 · Professional Introduction
     ====================================================================== -->
<section class="section" id="introduction" aria-labelledby="intro-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 01</p>
            <h2 class="section-title" id="intro-title"><span class="weight-light">Professional</span> Introduction</h2>
        </div>

        <div class="two-col">
            <div class="prose reveal">
                <p>
                    I am Daniel Degu Demelash, a Software Engineer and Technology Entrepreneur with a strong interest
                    in building intelligent, distributed, and scalable software systems.
                </p>
                <p>
                    My technical interests span backend engineering, full-stack web development, artificial
                    intelligence, agentic AI, distributed systems, and multi-agent swarm architectures.
                </p>
                <p>
                    I am particularly interested in the next generation of autonomous software systems —
                    architectures where specialized AI agents collaborate, coordinate tasks, exchange information,
                    and execute complex workflows.
                </p>
                <p>
                    Beyond engineering, I am the CEO of ENDOD DIGITAL HEALTH, where I lead the development of digital
                    infrastructure designed to connect healthcare, fitness, and wellness services.
                </p>
                <p>
                    My approach combines engineering thinking, system-level problem solving, product development,
                    and entrepreneurial leadership.
                </p>
            </div>

            <aside class="fact-card reveal" style="--reveal-delay: .08s" aria-label="Professional summary">
                <div class="fact-list">
                    <div>
                        <p class="fact-label">Name</p>
                        <p class="fact-value">Daniel Degu Demelash</p>
                    </div>
                    <div>
                        <p class="fact-label">Title</p>
                        <p class="fact-value">Software Engineer | Distributed AI Systems Developer | Technology Entrepreneur</p>
                    </div>
                    <div>
                        <p class="fact-label">Current position</p>
                        <p class="fact-value">Chief Executive Officer, <a href="<?= e(COMPANY_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(COMPANY_NAME) ?></a></p>
                    </div>
                    <div>
                        <p class="fact-label">Background</p>
                        <p class="fact-value">Software Engineering. Strong interest in distributed computing, intelligent software architectures, autonomous AI agents, and scalable digital systems.</p>
                    </div>
                    <div>
                        <p class="fact-label">Direction</p>
                        <p class="fact-value">Software engineering, AI infrastructure, distributed systems, and technology entrepreneurship.</p>
                    </div>
                </div>
                <a class="btn btn--purple btn--sm" href="contact.php">Get in touch <span class="btn-arrow" aria-hidden="true">→</span></a>
            </aside>
        </div>
    </div>
</section>

<!-- ======================================================================
     02 · My Engineering Journey
     ====================================================================== -->
<section class="section section--line" id="journey" aria-labelledby="journey-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 02</p>
            <h2 class="section-title" id="journey-title"><span class="weight-light">My</span> Engineering Journey</h2>
        </div>

        <div class="two-col two-col--center">
            <div class="prose prose-lead reveal">
                <p>
                    My background is in Software Engineering. Over time my technical interest has moved toward
                    distributed computing, intelligent software architectures, autonomous AI agents, and scalable
                    digital systems.
                </p>
                <p>
                    I am interested in the engineering of distributed agent swarms, where multiple specialized
                    autonomous agents coordinate, communicate, reason, and execute complex tasks through structured
                    system architectures. This interest sits at the meeting point of AI engineering and distributed
                    systems design.
                </p>
                <p>
                    Today my professional direction combines software engineering, AI infrastructure, distributed
                    systems, and technology entrepreneurship. As CEO of <?= e(COMPANY_NAME) ?>, I lead a technology
                    company that develops integrated digital infrastructure for healthcare, fitness, and wellness
                    services.
                </p>
            </div>

            <aside class="info-card reveal" style="--reveal-delay: .08s" aria-label="Journey focus">
                <p class="info-index">// focus</p>
                <h3 class="info-card-title">Where engineering and entrepreneurship meet.</h3>
                <p class="info-card-text">
                    The same system thinking applies to software and to companies: clear structure, reliable parts,
                    and a result that works for people.
                </p>
                <div class="skill-list">
                    <span class="skill-chip">Distributed computing</span>
                    <span class="skill-chip">Intelligent architectures</span>
                    <span class="skill-chip">Autonomous agents</span>
                    <span class="skill-chip">Scalable systems</span>
                    <span class="skill-chip">Digital health</span>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- ======================================================================
     03 · Technical Expertise
     ====================================================================== -->
<section class="section section--line" id="expertise" aria-labelledby="expertise-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 03</p>
            <h2 class="section-title" id="expertise-title"><span class="weight-light">Technical</span> Expertise</h2>
            <p class="section-lead">
                These are the areas I work in and study. They describe focus, not a claim of mastery in every item.
            </p>
        </div>

        <div class="expertise-full">
            <?php foreach ($expertiseAreas as $index => $area): ?>
                <article
                    class="expertise-block<?= !empty($area['last']) ? ' expertise-block--last' : '' ?> reveal"
                    style="--card-accent: var(--<?= e($area['marker']) ?>); --reveal-delay: <?= number_format(($index % 2) * 0.07, 2) ?>s"
                >
                    <div class="expertise-head">
                        <span class="expertise-letter" aria-hidden="true"><?= e($area['letter']) ?></span>
                        <h3 class="expertise-block-title">
                            <span class="marker marker--<?= e($area['marker']) ?>"><?= e($area['title']) ?></span>
                        </h3>
                    </div>
                    <p class="expertise-block-text"><?= e($area['text']) ?></p>
                    <ul class="skill-list" aria-label="<?= e($area['title']) ?> skills">
                        <?php foreach ($area['tags'] as $tag): ?>
                            <li class="skill-chip"><?= e($tag) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="core-capabilities reveal">
            <p class="core-capabilities-title">// core capabilities</p>
            <ul class="skill-list" aria-label="Core capabilities">
                <?php foreach ($coreCapabilities as $capability): ?>
                    <li class="skill-chip"><?= e($capability) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ======================================================================
     04 · What I Build
     ====================================================================== -->
<section class="section section--line" id="what-i-build" aria-labelledby="build-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 04</p>
            <h2 class="section-title" id="build-title"><span class="weight-light">What I</span> Build</h2>
        </div>

        <div class="build-grid">
            <?php foreach ($buildItems as $item): ?>
                <article class="info-card reveal" style="--reveal-delay: <?= number_format(((int) $item['index'] - 1) * 0.07, 2) ?>s">
                    <span class="info-index">// <?= e($item['index']) ?></span>
                    <h3 class="info-card-title"><?= e($item['title']) ?></h3>
                    <p class="info-card-text"><?= e($item['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================================
     05 · Leadership and Entrepreneurship
     ====================================================================== -->
<section class="section section--line" id="leadership" aria-labelledby="leadership-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 05</p>
            <h2 class="section-title" id="leadership-title"><span class="weight-light">Leadership &amp;</span> Entrepreneurship</h2>
            <p class="section-lead">
                <?= e(COMPANY_NAME) ?> is a central part of my professional journey. I lead the company as Chief
                Executive Officer.
            </p>
        </div>

        <div class="company-panel reveal">
            <div>
                <div class="company-mark">
                    <span class="company-mark-badge" aria-hidden="true">ED</span>
                    <span class="company-mark-text"><?= e(COMPANY_NAME) ?></span>
                </div>
                <h3 class="company-title">Integrated digital infrastructure for health, fitness, and wellness.</h3>
                <p class="company-role">Position · Chief Executive Officer</p>
                <p class="company-mission">
                    Building integrated digital infrastructure that connects healthcare, fitness, and wellness
                    services through accessible technology.
                </p>
                <div class="company-actions">
                    <a class="btn btn--purple" href="<?= e(COMPANY_URL) ?>" target="_blank" rel="noopener noreferrer">
                        Visit <?= e(COMPANY_NAME) ?> <span class="btn-arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="btn btn--outline" href="index.php#work">See selected work</a>
                </div>
            </div>

            <div class="pillars">
                <?php foreach ($pillars as $index => $pillar): ?>
                    <div class="pillar">
                        <h4 class="pillar-title"><span class="pillar-index" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span> <?= e($pillar[0]) ?></h4>
                        <p class="pillar-text"><?= e($pillar[1]) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     06 · Engineering Philosophy
     ====================================================================== -->
<section class="section section--line" id="philosophy" aria-labelledby="philosophy-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="mono-label"><span aria-hidden="true">//</span> 06</p>
            <h2 class="section-title" id="philosophy-title"><span class="weight-light">Engineering</span> Philosophy</h2>
            <p class="section-lead">How I approach the work.</p>
        </div>

        <div class="philosophy-grid">
            <?php foreach ($philosophy as $index => $statement): ?>
                <div class="philosophy-item reveal" style="--reveal-delay: <?= number_format(($index % 3) * 0.06, 2) ?>s">
                    <span class="philosophy-index" aria-hidden="true">// <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p class="philosophy-text"><?= e($statement) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================================
     07 · Future Vision
     ====================================================================== -->
<section class="quote-section" id="vision" aria-labelledby="vision-title">
    <div class="quote-inner reveal">
        <p class="mono-label"><span aria-hidden="true">//</span> 07 · future vision</p>
        <h2 class="visually-hidden" id="vision-title">Future Vision</h2>
        <blockquote class="vision-quote">
            &ldquo;My long-term vision is to contribute to the development of intelligent software infrastructure and
            advanced distributed AI systems that solve meaningful real-world problems.&rdquo;
        </blockquote>
        <p class="vision-text">
            The direction is clear: keep learning, keep building, and keep connecting engineering depth with
            real-world needs. I am open to collaborations and conversations that move this work forward.
        </p>
        <div class="vision-actions">
            <a class="btn btn--purple" href="contact.php">Start a conversation <span class="btn-arrow" aria-hidden="true">→</span></a>
            <a class="btn btn--outline" href="index.php#work">See selected work</a>
        </div>
    </div>
</section>

<!-- ======================================================================
     Contact band
     ====================================================================== -->
<?php require __DIR__ . '/includes/contact-section.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
