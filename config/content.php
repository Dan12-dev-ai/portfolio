<?php
/**
 * Editable content data: projects, experience, and testimonials.
 *
 * Keep this file honest. Mark unbuilt work as in progress or as research.
 * Add real testimonials only when you have permission from the author.
 */

declare(strict_types=1);

if (!defined('PORTFOLIO_APP')) {
    require_once __DIR__ . '/config.php';
}

/* ---------------------------------------------------------------------------
 * Project filters (keys match the "categories" arrays below).
 * ------------------------------------------------------------------------ */
$projectFilters = [
    'all'         => 'All',
    'ai'          => 'AI & Agent Systems',
    'distributed' => 'Distributed Systems',
    'web'         => 'Web Development',
    'software'    => 'Software Engineering',
];

/* ---------------------------------------------------------------------------
 * Projects
 *
 * status:      short honest state shown on the card (for example "In progress")
 * link:        external URL, or null when the project has no public page
 * link_label:  text for the main action on the detail dialog
 * ------------------------------------------------------------------------ */
$projects = [
    [
        'id'          => 'endod-digital-health',
        'name'        => 'ENDOD DIGITAL HEALTH',
        'featured'    => true,
        'category'    => 'Web Development',
        'categories'  => ['web', 'software'],
        'status'      => 'Live platform',
        'role'        => 'Founder / Chief Executive Officer',
        'description' => 'Leading the development of integrated digital infrastructure connecting healthcare, fitness, and wellness services.',
        'details'     => 'ENDOD DIGITAL HEALTH is a technology company building integrated digital infrastructure that connects healthcare, fitness, and wellness services. As Founder and Chief Executive Officer, Daniel leads company vision, product development, technical direction, and partner relationships.',
        'stack'       => ['Digital Health Infrastructure', 'Web Platform', 'API Integration', 'Technical Leadership'],
        'image'       => 'assets/images/work/cover-endod.svg',
        'link'        => COMPANY_URL,
        'link_label'  => 'Visit endod-health.com',
    ],
    [
        'id'          => 'agent-swarm-architecture',
        'name'        => 'Distributed Agent Swarm Architecture',
        'featured'    => false,
        'category'    => 'AI & Agent Systems',
        'categories'  => ['ai', 'distributed'],
        'status'      => 'Research & exploration — in progress',
        'role'        => 'Architecture design and research',
        'description' => 'A system concept for specialised AI agents that coordinate, share context, and complete complex workflows together.',
        'details'     => 'An ongoing architecture study of distributed agent swarms. The concept covers specialised agents (orchestrator, planning, research, coding, execution, memory, and evaluation), how they exchange context, and how work is split and merged. This is a research and design direction in progress. It is not a deployed product.',
        'stack'       => ['Multi-Agent Systems', 'Agent Coordination', 'Task Decomposition', 'Distributed Architecture'],
        'image'       => 'assets/images/work/cover-swarm.svg',
        'link'        => null,
        'link_label'  => '',
    ],
    [
        'id'          => 'agent-orchestration-systems',
        'name'        => 'AI Agent Orchestration Systems',
        'featured'    => false,
        'category'    => 'AI & Agent Systems',
        'categories'  => ['ai'],
        'status'      => 'In progress',
        'role'        => 'Engineering exploration',
        'description' => 'Exploring orchestration patterns for planning, tool use, memory, and evaluation across autonomous agents.',
        'details'     => 'An engineering exploration of agent orchestration: how a coordinator assigns tasks to agents, how tools are called safely, how memory is shared, and how results are evaluated. The work is in progress and will be published when it is ready.',
        'stack'       => ['Agentic AI', 'LLM Integration', 'RAG', 'Tool Calling'],
        'image'       => 'assets/images/work/cover-orchestration.svg',
        'link'        => null,
        'link_label'  => '',
    ],
    [
        'id'          => 'backend-api-engineering',
        'name'        => 'Backend and API Engineering',
        'featured'    => false,
        'category'    => 'Software Engineering',
        'categories'  => ['software', 'distributed', 'web'],
        'status'      => 'Ongoing work',
        'role'        => 'Backend engineering',
        'description' => 'Designing reliable backend services and clean APIs with a focus on validation, security, and clear structure.',
        'details'     => 'Backend engineering work focused on server-side validation, secure request handling, clean data flow, and API structure. The contact backend on this website is a small, live example: it validates input, checks a CSRF token, limits spam, and sends mail with PHP.',
        'stack'       => ['PHP', 'REST APIs', 'Database Design', 'Linux'],
        'image'       => 'assets/images/work/cover-backend.svg',
        'link'        => null,
        'link_label'  => '',
    ],
    [
        'id'          => 'full-stack-applications',
        'name'        => 'Full-Stack Applications',
        'featured'    => false,
        'category'    => 'Web Development',
        'categories'  => ['web', 'software'],
        'status'      => 'Ongoing work',
        'role'        => 'Full-stack development',
        'description' => 'Building responsive, accessible web applications from database to interface, including this portfolio.',
        'details'     => 'Full-stack application work with clean HTML5, modern CSS3, vanilla JavaScript, and PHP. This portfolio is a live example: three visible pages, project filtering, modals, a testimonial carousel, and a secure contact backend.',
        'stack'       => ['HTML5', 'CSS3', 'JavaScript', 'PHP'],
        'image'       => 'assets/images/work/cover-fullstack.svg',
        'link'        => null,
        'link_label'  => '',
    ],
];

/* ---------------------------------------------------------------------------
 * Professional experience
 *
 * Only verified roles belong here. Do not invent dates or employers.
 * Use "Present" only for current roles, and real dates for past roles.
 * ------------------------------------------------------------------------ */
$experience = [
    [
        'role'    => 'Chief Executive Officer',
        'company' => 'ENDOD DIGITAL HEALTH',
        'url'     => COMPANY_URL,
        'period'  => 'Present',
        'summary' => 'Leading ENDOD DIGITAL HEALTH as Founder and Chief Executive Officer, building integrated digital infrastructure that connects healthcare, fitness, and wellness services.',
        'focus'   => [
            'Technology entrepreneurship',
            'Product strategy',
            'Engineering leadership',
            'Digital infrastructure',
            'Partnership development',
            'Company execution',
        ],
        'stack'   => ['Technical Leadership', 'Product Development', 'Digital Health', 'Partnerships'],
    ],
    [
        'role'    => 'AI Engineer',
        'company' => 'Dedan AI',
        'url'     => null,
        'period'  => 'June 2026 – September 2026',
        'summary' => 'Worked as an AI Engineer at Dedan AI, building AI systems and software.',
        'focus'   => [
            'AI engineering',
            'AI system development',
            'Software engineering',
            'Backend and API development',
        ],
        'stack'   => ['AI Engineering', 'Python', 'FastAPI', 'Software Development'],
    ],
];

/* ---------------------------------------------------------------------------
 * Testimonials — OPTIONAL PLACEHOLDER
 *
 * The testimonials section is hidden until this array has entries.
 * Only add real quotes with permission. Example shape:
 *
 * [
 *     'quote'  => 'Words from the person here.',
 *     'name'   => 'Full Name',
 *     'role'   => 'Title, Company',
 *     'tone'   => 'purple', // purple | blue | violet
 * ]
 * ------------------------------------------------------------------------ */
$testimonials = [];
