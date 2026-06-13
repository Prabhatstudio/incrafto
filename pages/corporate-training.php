<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Corporate Training | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/corporate.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>

<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
<section class="corporate-hero" id="main-content">
    <div class="corporate-container">
        <div class="corporate-left">
            <span class="corporate-badge">
                Corporate Training Solutions
            </span>
            <h1>
                Transform Teams.
                <span>Build Skills.</span>
                Drive Growth.
            </h1>
            <p>
                Customized training programs designed for startups,
                enterprises and growing teams to improve productivity,
                technical expertise and workforce performance.
            </p>
            <div class="corporate-btns">
                <button type="button" class="primary-btn" data-enquiry-trigger data-enquiry-source="corporate-hero">
                    Book Consultation
                </button>
                <button type="button" class="secondary-btn" data-enquiry-trigger data-enquiry-source="corporate-hero">
                    Download Brochure
                </button>
            </div>
        </div>
        <div class="corporate-right">
            <div class="hero-image-wrap">
                <img src="<?= BASE_URL ?>assets/images/corporate.png" alt="Corporate training">
                <div class="floating-card card1">
                    <h3>500+</h3>
                    <p>Programs Delivered</p>
                </div>
                <div class="floating-card card2">
                    <h3>95%</h3>
                    <p>Satisfaction</p>
                </div>
                <div class="floating-card card3">
                    <h3>150+</h3>
                    <p>Companies</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trusted-section">
    <div class="trusted-head">
        <span class="trusted-badge">
            TRUSTED BY INDUSTRY LEADERS
        </span>
        <h2>
            Helping Teams Learn,
            <span>Grow & Perform Better.</span>
        </h2>
        <p>
            Organizations trust Incrafto for customized workforce training programs and workforce upskilling.
        </p>
    </div>
    <div class="logo-slider">
        <div class="logo-track">
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_1.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_2.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_3.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_4.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_5.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_6.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_1.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_2.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_3.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_4.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_5.webp"></div>
            <div class="logo-card"><img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_6.webp"></div>
        </div>
    </div>
</section>

<section class="mode-section">
    <div class="mode-title-card">
        <span>FLEXIBLE DELIVERY MODELS</span>
        <h2>
            Training Modes
            For Every Team
        </h2>
        <p>
            Choose learning formats that align with workforce needs and business goals.
        </p>
    </div>
    <div class="mode-grid">
        <div class="mode-card">
            <div class="mode-icon">🏢</div>
            <h3>On-Site Training</h3>
            <p>
                Hands-on learning programs delivered directly at your workplace with practical activities and real
                business scenarios.
            </p>
        </div>
        <div class="mode-card">
            <div class="mode-icon">💻</div>
            <h3>Virtual Sessions</h3>
            <p>
                Interactive online training sessions designed for distributed teams with live mentoring and
                collaborative learning.
            </p>
        </div>
        <div class="mode-card">
            <div class="mode-icon">👥</div>
            <h3>Classroom Training</h3>
            <p>
                Structured instructor-led sessions conducted in classrooms with customized curriculum and practical
                exercises.
            </p>
        </div>
        <div class="mode-card">
            <div class="mode-icon">🎯</div>
            <h3>Leadership Programs</h3>
            <p>
                Develop leadership, communication and decision-making skills through practical management focused
                programs.
            </p>
        </div>
        <div class="mode-card">
            <div class="mode-icon">📚</div>
            <h3>E-Learning Programs</h3>
            <p>
                Flexible self-paced learning modules with assessments, recorded sessions and continuous progress
                tracking.
            </p>
        </div>
        <div class="mode-card">
            <div class="mode-icon">🎥</div>
            <h3>Video Training Programs</h3>
            <p>
                Remote training experiences through live workshops, webinars and engaging instructor-led sessions.
            </p>
        </div>
    </div>
</section>

<section class="workflow-section">
    <div class="workflow-title">
        <span>OUR PROCESS</span>
        <h2>
            How Corporate Training
            Actually Works
        </h2>
        <p>
            A structured learning journey designed to deliver measurable business outcomes.
        </p>
    </div>
    <div class="workflow-grid">
        <div class="workflow-card">
            <div class="step-number">
                01
            </div>
            <h3>
                Understanding Your Needs
            </h3>
            <p>
                Deep-dive into business challenges, skill gaps and workforce requirements through assessments and
                consultations.
            </p>
        </div>
        <div class="workflow-card">
            <div class="step-number">
                02
            </div>
            <h3>
                Customized Proposal
            </h3>
            <p>
                We design tailored learning solutions aligned with your business goals, team structure and training
                objectives.
            </p>
        </div>
        <div class="workflow-card">
            <div class="step-number">
                03
            </div>
            <h3>
                Training Execution
            </h3>
            <p>
                Deliver training through classroom sessions, virtual learning, workshops or blended delivery models.
            </p>
        </div>
        <div class="workflow-card">
            <div class="step-number">
                04
            </div>
            <h3>
                Impact Evaluation
            </h3>
            <p>
                Receive post-training insights, feedback reports and measurable outcomes for continuous workforce
                growth.
            </p>
        </div>
    </div>
</section>

<section class="advantage-section">
    <div class="advantage-left">
        <span>
            OUR TRAINING ADVANTAGE
        </span>
        <h2>
            Built For
            Workforce Growth.
        </h2>
        <p>
            Programs designed with practical learning,
            industry alignment and measurable outcomes.
        </p>
        <div class="advantage-highlight">
            <h3>
                95% Satisfaction Rate
            </h3>
            <p>
                Organizations trust our structured learning approach for long-term workforce development.
            </p>
        </div>
    </div>
    <div class="advantage-right">
        <div class="adv-card">
            <h3>
                Industry Experts
            </h3>
            <p>
                Learn from professionals with real-world experience.
            </p>
        </div>
        <div class="adv-card">
            <h3>
                Custom Curriculum
            </h3>
            <p>
                Programs aligned to business objectives.
            </p>
        </div>
        <div class="adv-card">
            <h3>
                Flexible Delivery
            </h3>
            <p>
                Online, offline and blended learning options.
            </p>
        </div>
        <div class="adv-card">
            <h3>
                Outcome Driven
            </h3>
            <p>
                Focused on measurable performance improvements.
            </p>
        </div>
    </div>
</section>

<section class="success-section">
    <div class="success-top">
        <div class="success-stats">
            <span>SUCCESS METRICS</span>
            <h2>
                Results That
                Organizations Trust.
            </h2>
            <div class="stats-grid">
                <div>
                    <h3>500+</h3>
                    <p>Programs Delivered</p>
                </div>
                <div>
                    <h3>150+</h3>
                    <p>Companies Served</p>
                </div>
                <div>
                    <h3>95%</h3>
                    <p>Satisfaction Rate</p>
                </div>
                <div>
                    <h3>17K+</h3>
                    <p>Professionals Trained</p>
                </div>
            </div>
        </div>
        <div class="testimonial-box">
            <h3>
                "Training improved team productivity and communication significantly."
            </h3>
            <p>
                The customized sessions aligned perfectly with our workforce goals.
            </p>
            <div class="author">
                <strong>Anshul Kumar</strong>
                <span>HR Manager</span>
            </div>
        </div>
    </div>
    <div class="company-strip">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_2_5.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_2_6.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_1.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_2.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_3.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_5.webp">
        <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_6.webp">
    </div>
</section>

<section class="corporate-cta">
    <div class="cta-content">
        <div class="cta-left">
            <span>
                START BUILDING HIGH PERFORMING TEAMS
            </span>
            <h2>
                Ready To Upskill
                Your Workforce?
            </h2>
            <p>
                Talk with our experts and build customized
                training programs for your teams.
            </p>
        </div>
        <div class="cta-right">
            <button type="button" class="cta-primary" data-enquiry-trigger data-enquiry-source="corporate-cta">
                Book Consultation
            </button>
            <button type="button" class="cta-secondary" data-enquiry-trigger data-enquiry-source="corporate-cta">
                Download Brochure
            </button>
            <div class="cta-points">
                <div>
                    ✓ Customized Programs
                </div>
                <div>
                    ✓ Flexible Delivery
                </div>
                <div>
                    ✓ Industry Experts
                </div>
            </div>
        </div>
    </div>
</section>
    <script>document.querySelectorAll(".floating-card").forEach((card, index) => {

            card.animate([
                { transform: "translateY(0px)" },
                { transform: "translateY(-12px)" },
                { transform: "translateY(0px)" }
            ], {

                duration: 2500 + (index * 400),
                iterations: Infinity

            });

        });
        const track = document.querySelector(".logo-track");

        track.addEventListener("mouseenter", () => {

            track.style.animationPlayState = "paused";

        });

        track.addEventListener("mouseleave", () => {

            track.style.animationPlayState = "running";

        });

    </script>
    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
