<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "About Us | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/about.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>

<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <section class="about-hero" id="main-content">
        <div class="about-container">
            <!-- LEFT CONTENT -->
            <div class="about-left">
                <h1>
                    Building Careers Through
                    <span>Practical Learning.</span>
                </h1>
                <p>
                    At Incrafto, we focus on practical learning,
                    industry mentorship and placement-driven
                    programs that help students become job ready.
                </p>
                <div class="about-btns">
                    <a href="<?= BASE_URL ?>courses" class="primary-btn">
                        Explore Programs
                    </a>
                    <button type="button" class="secondary-btn" data-enquiry-trigger data-enquiry-source="about-hero">
                        Talk To Mentor
                    </button>
                </div>
                <div class="about-stats">
                    <div>
                        <h3>10,000+</h3>
                        <span>Students</span>
                    </div>
                    <div>
                        <h3>150+</h3>
                        <span>Hiring Partners</span>
                    </div>
                    <div>
                        <h3>95%</h3>
                        <span>Placement Support</span>
                    </div>
                </div>
            </div>
            <!-- RIGHT IMAGE -->
            <div class="about-right">
                <div class="floating-card card1">
                    🚀 Career Focused
                </div>
                <div class="floating-card card2">
                    👨‍🏫 Mentors
                </div>
                <img src="<?= BASE_URL ?>assets/images/hero-about.png" alt="About Incrafto" loading="lazy">
                <div class="floating-card card3">
                    💻 Live Projects
                </div>
            </div>
        </div>
    </section>

    <section class="story-section">
        <div class="story-container">
            <div class="story-left">
                <div class="story-year">
                    <h2>2021</h2>
                    <span>Started The Journey</span>
                </div>
            </div>
            <div class="story-line"></div>
            <div class="story-right">
                <span class="story-badge">
                    OUR STORY — ESTD. 2021
                </span>
                <h2> Turning Learning <span>Career Success.</span> </h2>
                <p> Incrafto started with one goal — bridge the gap between traditional education and industry requirements through practical learning and mentorship. </p>
                <div class="story-cards">
                    <div class="story-card">
                        <div class="story-icon">🚀</div>
                        <div>
                            <h4>Started With Vision</h4>
                            <p>Focused on practical education.</p>
                        </div>
                    </div>
                    <div class="story-card">
                        <div class="story-icon">👨‍🎓</div>
                        <div>
                            <h4>Growing Community</h4>
                            <p>Thousands of learners joined.</p>
                        </div>
                    </div>
                    <div class="story-card">
                        <div class="story-icon">🏢</div>
                        <div>
                            <h4>Industry Network</h4>
                            <p>Strong hiring partnerships.</p>
                        </div>
                    </div>
                    <div class="story-card">
                        <div class="story-icon">💼</div>
                        <div>
                            <h4>Placement Driven</h4>
                            <p>Programs focused on outcomes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-section">
        <div class="mission-container">
            <div class="mission-card">
                <span class="mission-tag">
                    OUR MISSION
                </span>
                <h2>
                    Empowering Learners With Practical Skills
                </h2>
                <p>
                    We aim to bridge the gap between education and industry by delivering practical, project-based learning experiences that prepare students for real careers.
                </p>
                <div class="mission-points">
                    <div>✓ Industry Focused Learning</div>
                    <div>✓ Practical Projects</div>
                    <div>✓ Career Support</div>
                </div>
            </div>
            <div class="vision-card">
                <span class="vision-tag">
                    OUR VISION
                </span>
                <h2>
                    Creating Future Ready Professionals
                </h2>
                <p>
                    Our vision is to build a community of skilled professionals who confidently solve real-world problems and grow in their careers.
                </p>
                <div class="vision-points">
                    <div>✓ Innovation Driven</div>
                    <div>✓ Student Success</div>
                    <div>✓ Strong Industry Network</div>
                </div>
            </div>
        </div>
    </section>

    <section class="impact-section">
        <div class="impact-container">
            <div class="impact-left">
                <span class="impact-badge">
                    OUR IMPACT
                </span>
                <h2>
                    Numbers That Reflect
                    <span>Growth & Success.</span>
                </h2>
                <p>
                    Thousands of learners have transformed their careers through practical learning, mentorship and placement-focused programs.
                </p>
            </div>
            <div class="impact-grid">
                <div class="impact-card blue">
                    <h3>10K+</h3>
                    <p>Active Learners</p>
                </div>
                <div class="impact-card orange">
                    <h3>150+</h3>
                    <p>Hiring Partners</p>
                </div>
                <div class="impact-card blue">
                    <h3>95%</h3>
                    <p>Placement Support</p>
                </div>
                <div class="impact-card orange">
                    <h3>17K+</h3>
                    <p>Career Transformations</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mentor-section">
        <div class="mentor-container">
            <div class="mentor-top">
                <span class="mentor-badge">
                    SUCCESS STORIES
                </span>
                <h2>
                    Our Learners Are Building
                    <span>Successful Careers.</span>
                </h2>
                <p>
                    Real learners. Real projects. Real placements. Meet students who transformed skills into opportunities.
                </p>
            </div>
            <div class="mentor-grid">
                <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="<?= BASE_URL ?>assets/images/people/p1.webp" alt="Shivam Arora" loading="lazy">
                    </div>
                    <div class="mentor-content">
                        <h3>Shivam Arora</h3>
                        <span>Software Engineer</span>
                        <p>
                            Placed at Motherson Technology And Services Ltd with strong technical skills and practical project experience.
                        </p>
                        <div class="mentor-tags">
                            <span>8 LPA</span>
                            <span>Motherson</span>
                            <span>Placed</span>
                        </div>
                    </div>
                </div>
                <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="<?= BASE_URL ?>assets/images/people/p2.webp" alt="Bhupendra Tripathi" loading="lazy">
                    </div>
                    <div class="mentor-content">
                        <h3>Bhupendra Tripathi</h3>
                        <span>Software Developer</span>
                        <p>
                            Successfully started his professional journey after gaining practical development skills and mentorship.
                        </p>
                        <div class="mentor-tags">
                            <span>8.5 LPA</span>
                            <span>Accenture</span>
                            <span>Placed</span>
                        </div>
                    </div>
                </div>
                <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="<?= BASE_URL ?>assets/images/people/p3.webp" alt="Fanish Chandra" loading="lazy">
                    </div>
                    <div class="mentor-content">
                        <h3>Fanish Chandra</h3>
                        <span>Software Developer</span>
                        <p>
                            Achieved placement success through project-based learning and structured career guidance.
                        </p>
                        <div class="mentor-tags">
                            <span>17 LPA</span>
                            <span>LTIMindtree</span>
                            <span>Placed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
