<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Courses | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/courses.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>

<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <section class="courses" id="main-content">
        <div class="courses-hero">
            <div class="courses-hero-content">

                <span class="hero-badge">
                    EXPLORE INCRAFTO PROGRAMS
                </span>

                <h1>
                    Learn Skills That
                    <span>Companies Actually Hire For.</span>
                </h1>

                <p>
                    Master industry-ready skills through practical learning,
                    live projects, expert mentorship and placement support.
                </p>

                <div class="hero-btns">

                    <a href="#courses" class="hero-btn primary-btn">
                        Explore Courses
                    </a>

                    <button type="button" class="hero-btn secondary-btn" data-enquiry-trigger
                        data-enquiry-source="courses-hero">
                        Free Career Guidance
                    </button>

                </div>

                <div class="hero-stats">

                    <div class="stat-box">
                        <h3>10K+</h3>
                        <p>Students</p>
                    </div>

                    <div class="stat-box">
                        <h3>50+</h3>
                        <p>Programs</p>
                    </div>

                    <div class="stat-box">
                        <h3>150+</h3>
                        <p>Hiring Partners</p>
                    </div>

                </div>

            </div>

            <div class="hero-visual">

                <div class="course-chip chip-1">
                    💻 Full Stack Development
                </div>

                <div class="course-chip chip-2">
                    🐍 Python Programming
                </div>

                <div class="course-chip chip-3">
                    📊 Data Analytics
                </div>

                <div class="course-chip chip-4">
                    🤖 Artificial Intelligence
                </div>

            </div>

        </div>
        
    </section>

    <section class="featured-programs">

        <div class="section-heading">

            <span>FEATURED PROGRAMS</span>

            <h2>
                Most Popular Career Tracks
            </h2>

            <p>
                Industry-focused programs designed to help learners
                build skills, projects and careers.
            </p>

        </div>

        <div class="featured-grid">

            <a href="<?= BASE_URL ?>course/full-stack-development" class="featured-card">

                <div class="card-icon">💻</div>

                <h3>Full Stack Development</h3>

                <p>
                    React, Node.js, MongoDB and modern web technologies.
                </p>

                <div class="card-meta">
                    <span>12 Weeks</span>
                    <span>Placement Support</span>
                </div>

            </a>

            <a href="<?= BASE_URL ?>course/data-analytics" class="featured-card">

                <div class="card-icon">📊</div>

                <h3>Data Analytics</h3>

                <p>
                    Excel, Power BI, SQL and business intelligence.
                </p>

                <div class="card-meta">
                    <span>10 Weeks</span>
                    <span>Certificate</span>
                </div>

            </a>

            <a href="<?= BASE_URL ?>course/python-development" class="featured-card">

                <div class="card-icon">🐍</div>

                <h3>Python Development</h3>

                <p>
                    Learn Python from fundamentals to advanced projects.
                </p>

                <div class="card-meta">
                    <span>8 Weeks</span>
                    <span>Projects</span>
                </div>

            </a>

            <a href="<?= BASE_URL ?>course/java-full-stack" class="featured-card">

                <div class="card-icon">☕</div>

                <h3>Java Full Stack</h3>

                <p>
                    Build enterprise applications using Java ecosystem.
                </p>

                <div class="card-meta">
                    <span>14 Weeks</span>
                    <span>Placement Support</span>
                </div>

            </a>

        </div>

    </section>

    <section class="career-programs-section">

        <div class="section-heading">
            <span>EXPLORE PROGRAMS</span>

            <h2>
                Explore Our
                <span>Career Programs</span>
            </h2>

            <p>
                Industry-focused programs designed to help learners
                build practical skills and launch successful careers.
            </p>
        </div>

        <div class="course-filters">

            <button class="filter-btn active" data-course-filter="all" aria-pressed="true" type="button">
                All Programs
            </button>

            <button class="filter-btn" data-course-filter="development" aria-pressed="false" type="button">
                Development
            </button>

            <button class="filter-btn" data-course-filter="data" aria-pressed="false" type="button">
                Data
            </button>

            <button class="filter-btn" data-course-filter="business" aria-pressed="false" type="button">
                Business
            </button>

            <button class="filter-btn" data-course-filter="creative" aria-pressed="false" type="button">
                Creative
            </button>

        </div>

        <div class="courses-grid">

            <!-- Featured Course -->

            <div class="course-card featured-course development" data-course-category="development">

                <div class="course-badge">
                    Most Popular
                </div>

                <div class="course-level">
                    Beginner Friendly
                </div>

                <h3>Full Stack Development</h3>

                <p>
                    Learn React, Node.js, MongoDB and build modern web applications.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        12 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/full-stack-development" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Python -->

            <div class="course-card development" data-course-category="development">

                <div class="icon">
                    <i class="bi bi-filetype-py"></i>
                </div>

                <div class="course-level">
                    Beginner Friendly
                </div>

                <h4>Python Development</h4>

                <p>
                    Learn Python programming, automation and real-world projects.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        12 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/python-development" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Java -->

            <div class="course-card development" data-course-category="development">

                <div class="icon">
                    <i class="bi bi-cup-hot"></i>
                </div>

                <div class="course-level">
                    Intermediate
                </div>

                <h4>Java Full Stack</h4>

                <p>
                    Build enterprise-grade web applications using Java ecosystem.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        14 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/java-full-stack" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Data Analytics -->

            <div class="course-card data" data-course-category="data">

                <div class="icon">
                    <i class="bi bi-bar-chart"></i>
                </div>

                <div class="course-level">
                    High Demand
                </div>

                <h4>Data Analytics</h4>

                <p>
                    Master Excel, SQL and Power BI for business intelligence.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        10 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/data-analytics" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Data Science -->

            <div class="course-card data" data-course-category="data">

                <div class="icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div class="course-level">
                    Trending
                </div>

                <h4>Data Science</h4>

                <p>
                    Learn Machine Learning, AI concepts and predictive analytics.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        12 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/data-science" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Digital Marketing -->

            <div class="course-card business" data-course-category="business">

                <div class="icon">
                    <i class="bi bi-megaphone"></i>
                </div>

                <div class="course-level">
                    Marketing
                </div>

                <h4>Digital Marketing</h4>

                <p>
                    SEO, Social Media Marketing, Ads and Branding strategies.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        8 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/digital-marketing" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>



            </div>
            <!-- HR Management -->

            <div class="course-card business" data-course-category="business">

                <div class="icon">
                    <i class="bi bi-briefcase"></i>
                </div>

                <div class="course-level">
                    Career Growth
                </div>

                <h4>HR Management</h4>

                <p>
                    Learn recruitment, employee engagement and HR operations.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        8 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/hr-management" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- AI & Machine Learning -->

            <div class="course-card data" data-course-category="data">

                <div class="icon">
                    <i class="bi bi-robot"></i>
                </div>

                <div class="course-level">
                    Trending
                </div>

                <h4>AI & Machine Learning</h4>

                <p>
                    Build intelligent systems using AI, ML and predictive models.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Placement</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        14 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/ai-machine-learning" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- 2D Animation -->

            <div class="course-card creative" data-course-category="creative">

                <div class="icon">
                    <i class="bi bi-camera-reels"></i>
                </div>

                <div class="course-level">
                    Creative
                </div>

                <h4>2D Animation</h4>

                <p>
                    Learn character animation and storytelling from scratch.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Portfolio</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        10 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/2d-animation" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- 3D Animation -->

            <div class="course-card creative" data-course-category="creative">

                <div class="icon">
                    <i class="bi bi-box"></i>
                </div>

                <div class="course-level">
                    Creative
                </div>

                <h4>3D Animation</h4>

                <p>
                    Master modeling, texturing, rigging and rendering workflows.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Portfolio</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        12 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/3d-animation" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Motion Graphics -->

            <div class="course-card creative" data-course-category="creative">

                <div class="icon">
                    <i class="bi bi-film"></i>
                </div>

                <div class="course-level">
                    Creative
                </div>

                <h4>Motion Graphics</h4>

                <p>
                    Create engaging visual effects and animated content.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Portfolio</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        10 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/motion-graphics" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- Video Editing -->

            <div class="course-card creative" data-course-category="creative">

                <div class="icon">
                    <i class="bi bi-play-btn"></i>
                </div>

                <div class="course-level">
                    Popular
                </div>

                <h4>Video Editing</h4>

                <p>
                    Learn Premiere Pro, After Effects and professional editing.
                </p>

                <div class="course-tags">
                    <span>Projects</span>
                    <span>Certificate</span>
                    <span>Portfolio</span>
                </div>

                <div class="course-footer">

                    <div class="course-duration">
                        <i class="bi bi-clock"></i>
                        8 Weeks
                    </div>

                    <a href="<?= BASE_URL ?>course/video-editing" class="course-btn">
                        View Program
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>
        </div>


    </section>

    <section class="why-incrafto">

        <div class="section-heading">

            <span>WHY INCRAFTO</span>

            <h2>
                Why Students Choose
                <span>Incrafto</span>
            </h2>

            <p>
                Learn through practical experiences, expert guidance
                and career-focused programs.
            </p>

        </div>

        <div class="benefits-grid">

            <div class="benefit-card">
                <i class="bi bi-camera-video"></i>
                <h3>Live Classes</h3>
                <p>Interactive sessions with industry experts.</p>
            </div>

            <div class="benefit-card">
                <i class="bi bi-kanban"></i>
                <h3>Real Projects</h3>
                <p>Build portfolio-ready practical projects.</p>
            </div>

            <div class="benefit-card">
                <i class="bi bi-person-workspace"></i>
                <h3>Industry Mentors</h3>
                <p>Learn directly from experienced professionals.</p>
            </div>

            <div class="benefit-card">
                <i class="bi bi-award"></i>
                <h3>Certification</h3>
                <p>Industry-recognized certificates.</p>
            </div>

            <div class="benefit-card">
                <i class="bi bi-briefcase"></i>
                <h3>Placement Support</h3>
                <p>Resume building and interview preparation.</p>
            </div>

            <div class="benefit-card">
                <i class="bi bi-compass"></i>
                <h3>Career Guidance</h3>
                <p>One-to-one career counselling sessions.</p>
            </div>

        </div>

    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>

</html>