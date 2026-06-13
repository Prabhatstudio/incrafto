<?php
require_once __DIR__ . '/../includes/config.php';

$courseSlug = strtolower(trim($_GET['slug'] ?? ($_GET['course'] ?? 'full-stack-development')));

$courseLibrary = [
    'full-stack-development' => [
        'title' => 'Full Stack Development',
        'tag' => 'Placement Focused Program',
        'hero_copy' => 'Master frontend, backend, database design, deployment, and AI-assisted workflows through live projects and mentor-led learning.',
        'duration' => '24 Weeks',
        'level' => 'Beginner to Advanced',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '12+ Projects',
    ],
    'python-development' => [
        'title' => 'Python Development',
        'tag' => 'Industry Ready Program',
        'hero_copy' => 'Learn Python fundamentals, automation, APIs, and practical engineering patterns that companies use every day.',
        'duration' => '20 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '10+ Projects',
    ],
    'java-full-stack' => [
        'title' => 'Java Full Stack',
        'tag' => 'Enterprise Career Track',
        'hero_copy' => 'Build resilient enterprise applications with Java, Spring Boot, databases, testing, and deployment workflows.',
        'duration' => '26 Weeks',
        'level' => 'Intermediate',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '14+ Projects',
    ],
    'data-science' => [
        'title' => 'Data Science',
        'tag' => 'Analytics & AI Track',
        'hero_copy' => 'Explore data cleaning, statistical thinking, machine learning, and analytics storytelling with industry examples.',
        'duration' => '24 Weeks',
        'level' => 'Intermediate',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '11+ Projects',
    ],
    'data-analytics' => [
        'title' => 'Data Analytics',
        'tag' => 'Business Insights Program',
        'hero_copy' => 'Develop practical reporting skills with Excel, SQL, dashboards, BI tools, and decision-making case studies.',
        'duration' => '18 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '9+ Projects',
    ],
    'digital-marketing' => [
        'title' => 'Digital Marketing',
        'tag' => 'Growth Marketing Program',
        'hero_copy' => 'Learn SEO, paid media, analytics, content planning, and campaign strategy with portfolio-ready assignments.',
        'duration' => '16 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '8+ Projects',
    ],
    'hr-management' => [
        'title' => 'HR Management',
        'tag' => 'People Operations Program',
        'hero_copy' => 'Understand recruiting, employee engagement, compliance, HR systems, and workplace communication essentials.',
        'duration' => '16 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '7+ Projects',
    ],
    'ai-machine-learning' => [
        'title' => 'AI & Machine Learning',
        'tag' => 'Future Skills Program',
        'hero_copy' => 'Move from AI fundamentals to model building, evaluation, deployment, and responsible use with hands-on labs.',
        'duration' => '24 Weeks',
        'level' => 'Intermediate',
        'mode' => 'Live + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '10+ Projects',
    ],
    '2d-animation' => [
        'title' => '2D Animation',
        'tag' => 'Creative Career Track',
        'hero_copy' => 'Build storyboards, motion sequences, and animation portfolios that reflect real creative production workflows.',
        'duration' => '18 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Studio + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '8+ Projects',
    ],
    '3d-animation' => [
        'title' => '3D Animation',
        'tag' => 'Creative Production Track',
        'hero_copy' => 'Master modeling, texturing, rigging, lighting, and rendering techniques for modern 3D production pipelines.',
        'duration' => '20 Weeks',
        'level' => 'Intermediate',
        'mode' => 'Studio + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '9+ Projects',
    ],
    'motion-graphics' => [
        'title' => 'Motion Graphics',
        'tag' => 'Creative Media Track',
        'hero_copy' => 'Learn compositing, effects, transitions, and brand storytelling techniques used in digital media production.',
        'duration' => '16 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Studio + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '7+ Projects',
    ],
    'video-editing' => [
        'title' => 'Video Editing',
        'tag' => 'Content Creation Track',
        'hero_copy' => 'Edit engaging video content with professional workflows, storytelling, sound design, and export best practices.',
        'duration' => '14 Weeks',
        'level' => 'Beginner Friendly',
        'mode' => 'Studio + Hybrid',
        'hero_image' => BASE_URL . 'assets/images/hero-about.png',
        'stat_value' => '6+ Projects',
    ],
];

$course = $courseLibrary[$courseSlug] ?? $courseLibrary['full-stack-development'];

$highlights = [
    ['title' => 'Mentor-Led Learning', 'text' => 'Get support from trainers who explain concepts with practical examples and guided exercises.'],
    ['title' => 'Project Portfolio', 'text' => 'Build portfolio assets that demonstrate your problem-solving ability to recruiters.'],
    ['title' => 'Placement Support', 'text' => 'Prepare for interviews with resume reviews, mock sessions, and hiring guidance.'],
    ['title' => 'Flexible Delivery', 'text' => 'Choose from live online, offline, or hybrid batches depending on your schedule.'],
];

$outcomes = [
    'Design production-ready workflows instead of just following tutorials.',
    'Ship projects with cleaner structure, reusable components, and maintainable code.',
    'Communicate technical decisions clearly in interviews and team discussions.',
    'Use modern tools, deployment practices, and workflow habits employers expect.',
    'Build confidence with practical assignments, assessments, and revisions.',
    'Leave with a clear roadmap for your next learning or placement milestone.',
];

$curriculum = [
    [
        'phase' => '01',
        'title' => 'Foundation And Setup',
        'duration' => 'Weeks 1-4',
        'points' => ['Core concepts and environment setup', 'Tool onboarding and workflow habits', 'Mini assignments for confidence building'],
    ],
    [
        'phase' => '02',
        'title' => 'Core Skill Development',
        'duration' => 'Weeks 5-10',
        'points' => ['Structured lessons with guided practice', 'Problem solving through real tasks', 'Frequent reviews and mentor feedback'],
    ],
    [
        'phase' => '03',
        'title' => 'Applied Projects',
        'duration' => 'Weeks 11-18',
        'points' => ['Portfolio projects with milestones', 'Team style collaboration exercises', 'Code quality and presentation practice'],
    ],
    [
        'phase' => '04',
        'title' => 'Interview And Placement Prep',
        'duration' => 'Weeks 19-24',
        'points' => ['Mock interviews and resume updates', 'Portfolio review and improvement plan', 'Placement guidance and next steps'],
    ],
];

$projects = [
    ['title' => 'Portfolio Website', 'text' => 'Create a polished personal portfolio to showcase your work, achievements, and skills.', 'label' => 'Beginner Project'],
    ['title' => 'Business Dashboard', 'text' => 'Build a dashboard that highlights metrics, trends, and decision making insights.', 'label' => 'Intermediate Project'],
    ['title' => 'Industry Case Study', 'text' => 'Solve a realistic problem by documenting the process, solution, and outcome clearly.', 'label' => 'Capstone Project'],
];

$tools = ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Git', 'Figma', 'VS Code', 'Bootstrap Icons', 'Chrome DevTools'];

$support = [
    'Resume writing and portfolio polishing',
    'Mock interviews and communication practice',
    'Career roadmap and goal-based mentoring',
    'Job opportunity updates and recruiter readiness',
];

$testimonials = [
    ['name' => 'Anita Verma', 'role' => 'Software Tester', 'quote' => 'The course structure helped me move from learning concepts to building projects that I could confidently show in interviews.'],
    ['name' => 'Shivam Arora', 'role' => 'Software Engineer', 'quote' => 'The practical approach and mentor feedback made the learning process much more effective than the usual tutorial style.'],
    ['name' => 'Priya Sahu', 'role' => 'Data Analyst', 'quote' => 'The placement support and clear curriculum gave me a stronger direction and a much better interview preparation flow.'],
];

$faqs = [
    ['question' => 'Do I need prior experience?', 'answer' => 'No. The program starts with foundations and gradually moves into practical application, so beginners can follow along comfortably.'],
    ['question' => 'Will I get project work?', 'answer' => 'Yes. The learning path includes guided mini tasks, portfolio projects, and a final capstone style assignment.'],
    ['question' => 'Is placement help included?', 'answer' => 'Placement support is part of the experience and includes resume help, mock interviews, and next-step guidance.'],
    ['question' => 'Can I attend in a flexible mode?', 'answer' => 'Yes. Depending on the course and batch availability, students can choose live online, offline, or hybrid delivery.'],
];

$page_title = $course['title'] . ' | Incrafto';
$meta_description = $course['hero_copy'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/course.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <section class="course-hero" id="main-content">
        <div class="course-hero__content">
            <span class="course-badge">
                <i class="bi bi-stars" aria-hidden="true"></i>
                <?= htmlspecialchars($course['tag'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <h1>
                <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>
                <span>Career Path</span>
            </h1>

            <p>
                <?= htmlspecialchars($course['hero_copy'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="hero-features">
                <div><i class="bi bi-clock" aria-hidden="true"></i> <?= htmlspecialchars($course['duration'], ENT_QUOTES, 'UTF-8') ?></div>
                <div><i class="bi bi-award" aria-hidden="true"></i> Certificate Included</div>
                <div><i class="bi bi-briefcase" aria-hidden="true"></i> Placement Support</div>
                <div><i class="bi bi-laptop" aria-hidden="true"></i> <?= htmlspecialchars($course['mode'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="hero-buttons">
                <button type="button" class="hero-btn primary-btn" data-enquiry-trigger data-course="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>">Enroll Now</button>
                <button type="button" class="hero-btn secondary-btn" data-enquiry-trigger data-course="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>" data-enquiry-message="Please share the brochure and fee details for <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>.">Download Brochure</button>
            </div>

            <div class="course-hero__stats">
                <div class="stat-pill">
                    <strong><?= htmlspecialchars($course['stat_value'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Project Milestones</span>
                </div>
                <div class="stat-pill">
                    <strong><?= htmlspecialchars($course['level'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Learning Level</span>
                </div>
                <div class="stat-pill">
                    <strong>1:1</strong>
                    <span>Mentor Feedback</span>
                </div>
            </div>
        </div>

        <div class="course-hero__visual">
            <img src="<?= htmlspecialchars($course['hero_image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?> preview">
            <div class="floating-card card-1">⭐ 4.9 Learner Rating</div>
            <div class="floating-card card-2"><?= htmlspecialchars($course['stat_value'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="floating-card card-3">💼 Placement Support</div>
        </div>
    </section>

    <section class="course-overview section-shell">
        <div class="section-heading">
            <span>COURSE OVERVIEW</span>
            <h2>Everything You Need To Move From Learning To Outcomes</h2>
            <p>
                This track is structured to help you understand the foundations, apply them through guided practice, and finish with a clear placement-ready portfolio.
            </p>
        </div>

        <div class="overview-grid">
            <article class="overview-card overview-card--accent">
                <h3>Program Snapshot</h3>
                <p>
                    The curriculum balances theory, hands-on labs, mentor reviews, and interview preparation so learners can build practical confidence week by week.
                </p>
                <ul>
                    <li>Live instruction with practical examples</li>
                    <li>Assignment-based evaluation checkpoints</li>
                    <li>Portfolio focused final outcomes</li>
                </ul>
            </article>

            <div class="overview-stats">
                <div class="overview-stat">
                    <strong><?= htmlspecialchars($course['duration'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Program Length</span>
                </div>
                <div class="overview-stat">
                    <strong><?= htmlspecialchars($course['level'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Difficulty</span>
                </div>
                <div class="overview-stat">
                    <strong><?= htmlspecialchars($course['mode'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Delivery Mode</span>
                </div>
                <div class="overview-stat">
                    <strong><?= htmlspecialchars($course['stat_value'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Projects</span>
                </div>
            </div>
        </div>
    </section>

    <section class="highlights section-shell">
        <div class="section-heading">
            <span>HIGHLIGHTS</span>
            <h2>Why Learners Choose This Track</h2>
        </div>

        <div class="card-grid card-grid--four">
            <?php foreach ($highlights as $highlight): ?>
                <article class="info-card">
                    <h3><?= htmlspecialchars($highlight['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($highlight['text'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="outcomes section-shell">
        <div class="section-heading">
            <span>LEARNING OUTCOMES</span>
            <h2>What You Will Be Able To Do By The End</h2>
        </div>

        <div class="outcome-grid">
            <?php foreach ($outcomes as $index => $outcome): ?>
                <article class="outcome-card">
                    <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p><?= htmlspecialchars($outcome, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="curriculum section-shell">
        <div class="section-heading">
            <span>CURRICULUM TIMELINE</span>
            <h2>Step-By-Step Learning Journey</h2>
        </div>

        <div class="timeline">
            <?php foreach ($curriculum as $module): ?>
                <article class="timeline-card">
                    <div class="timeline-card__meta">
                        <span><?= htmlspecialchars($module['phase'], ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars($module['duration'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <div class="timeline-card__content">
                        <h3><?= htmlspecialchars($module['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <ul>
                            <?php foreach ($module['points'] as $point): ?>
                                <li><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="projects section-shell">
        <div class="section-heading">
            <span>PROJECTS</span>
            <h2>Build A Portfolio That Feels Job Ready</h2>
        </div>

        <div class="card-grid card-grid--three">
            <?php foreach ($projects as $project): ?>
                <article class="project-card">
                    <span class="project-card__badge"><?= htmlspecialchars($project['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($project['text'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tools section-shell">
        <div class="section-heading">
            <span>TOOLS</span>
            <h2>Tools And Platforms You Will Use</h2>
        </div>

        <div class="tools-grid">
            <?php foreach ($tools as $tool): ?>
                <span class="tool-chip"><?= htmlspecialchars($tool, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="placement-support section-shell">
        <div class="placement-support__content">
            <div class="section-heading section-heading--left">
                <span>PLACEMENT SUPPORT</span>
                <h2>Support That Continues Beyond The Classroom</h2>
                <p>
                    We help learners prepare for interviews, improve presentation confidence, and stay ready for opportunities after the course.
                </p>
            </div>

            <div class="support-list">
                <?php foreach ($support as $item): ?>
                    <div class="support-list__item">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                        <span><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="placement-support__card">
            <span>Placement Focus</span>
            <h3>Interview Ready Guidance</h3>
            <p>
                The goal is not just completion. It is confidence, clarity, and the ability to communicate your work in a way employers trust.
            </p>
            <div class="placement-support__points">
                <div><strong>1:1</strong><span>Mentor Reviews</span></div>
                <div><strong>Weekly</strong><span>Progress Check-ins</span></div>
                <div><strong>Mock</strong><span>Interview Practice</span></div>
            </div>
        </aside>
    </section>

    <section class="testimonials section-shell">
        <div class="section-heading">
            <span>STUDENT TESTIMONIALS</span>
            <h2>What Learners Say After The Program</h2>
        </div>

        <div class="card-grid card-grid--three">
            <?php foreach ($testimonials as $testimonial): ?>
                <article class="testimonial-card">
                    <div class="testimonial-card__quote">“</div>
                    <p><?= htmlspecialchars($testimonial['quote'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="testimonial-card__author">
                        <strong><?= htmlspecialchars($testimonial['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars($testimonial['role'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="faq-section section-shell">
        <div class="section-heading">
            <span>FAQ</span>
            <h2>Common Questions About This Program</h2>
        </div>

        <div class="faq-wrapper">
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item<?= $index === 0 ? ' active' : '' ?>">
                    <button class="faq-question" type="button">
                        <span><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer">
                        <?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="course-final-cta section-shell">
        <div class="course-final-cta__panel">
            <div>
                <span class="cta-badge">READY TO START?</span>
                <h2>Talk To A Counselor And Choose Your Next Move</h2>
                <p>
                    Whether you want to enroll, compare batches, or ask about the brochure, the same team can help you get the details you need.
                </p>
            </div>

            <div class="course-final-cta__actions">
                <button type="button" class="cta-primary" data-enquiry-trigger data-course="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>">Get Started</button>
                <button type="button" class="cta-secondary" data-enquiry-trigger data-course="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>" data-enquiry-message="I want to talk to a counselor about <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>.">Talk To Counselor</button>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
