<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Campus Programs | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/campus.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <section class="hero-content" id="main-content">
        <div class="campus-hero">
            <div class="campus-left">
                <span class="hero-tag">CAMPUS PROGRAMS</span>
                <h1>
                    Build Careers
                    <span>Beyond</span>
                    The Classroom.
                </h1>
                <p>
                    Empowering colleges and universities with industry-focused programs that prepare students for placements, internships and real-world careers.
                </p>

                <div class="hero-btns">
                    <button type="button" class="primary-btn" data-enquiry-trigger data-enquiry-source="campus-hero">Partner With Us</button>
                    <a href="<?= BASE_URL ?>courses" class="secondary-btn">Explore Programs</a>
                </div>

                <div class="hero-mini-stats">
                    <div>
                        <h3>100+</h3>
                        <p>Colleges</p>
                    </div>
                    <div>
                        <h3>10K+</h3>
                        <p>Students</p>
                    </div>
                    <div>
                        <h3>150+</h3>
                        <p>Partners</p>
                    </div>
                </div>
            </div>

            <div class="campus-right">
                <img src="<?= BASE_URL ?>assets/images/ChatGPT Image Jun 7, 2026, 12_28_34 PM.png" alt="Campus program visual">
                <div class="floating-box box1">🎓 Industry Sessions</div>
                <div class="floating-box box2">💼 Placement Support</div>
                <div class="floating-box box3">🏫 Campus Training</div>
            </div>
        </div>
    </section>

    <section class="campus-about">
        <div class="campus-stats">
            <div class="stat-item">
                <h3>15K+</h3>
                <p>Students Placed</p>
            </div>
            <div class="stat-item">
                <h3>200+</h3>
                <p>Team Members</p>
            </div>
            <div class="stat-item">
                <h3>10K+</h3>
                <p>Registered Users</p>
            </div>
            <div class="stat-item">
                <h3>100+</h3>
                <p>Partner Colleges</p>
            </div>
        </div>

        <div class="about-campus">
            <span>ABOUT CAMPUS PROGRAM</span>
            <h2>
                Helping Colleges Create
                Career Ready Students
            </h2>
            <p>
                Incrafto Campus Program bridges academics with industry needs through practical learning, mentorship and placement focused training.
            </p>
            <div class="campus-points">
                <div>✓ Industry Sessions</div>
                <div>✓ Internship Support</div>
                <div>✓ Placement Readiness</div>
                <div>✓ Expert Mentors</div>
            </div>
        </div>
    </section>

    <section class="container-benefits">
        <div class="campus-benefits">
            <div class="section-head">
                <span>WHY STUDENTS LOVE IT</span>
                <h2>Benefits For College Students</h2>
            </div>

            <div class="benefit-row">
                <div class="benefit-image">
                    <img src="<?= BASE_URL ?>assets/images/internship.png" alt="Internship opportunities">
                </div>
                <div class="benefit-content">
                    <h3>Internship Opportunities</h3>
                    <p>Gain practical experience with real projects, internships and industry exposure.</p>
                </div>
            </div>

            <div class="benefit-row reverse">
                <div class="benefit-image">
                    <img src="<?= BASE_URL ?>assets/images/industry.png" alt="Industry mentorship">
                </div>
                <div class="benefit-content">
                    <h3>Industry Mentorship</h3>
                    <p>Learn from experts and get guidance from professionals working in the field.</p>
                </div>
            </div>

            <div class="benefit-row">
                <div class="benefit-image">
                    <img src="<?= BASE_URL ?>assets/images/placement.png" alt="Placement readiness">
                </div>
                <div class="benefit-content">
                    <h3>Placement Readiness</h3>
                    <p>Resume building, aptitude preparation and mock interviews.</p>
                </div>
            </div>

            <div class="benefit-row reverse">
                <div class="benefit-image">
                    <img src="<?= BASE_URL ?>assets/images/prectical.png" alt="Practical learning">
                </div>
                <div class="benefit-content">
                    <h3>Practical Learning</h3>
                    <p>Hands-on projects and practical exposure beyond classroom learning.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="join-process">
        <div class="process-left">
            <span>JOIN PROCESS</span>
            <h2>
                Steps For Colleges /
                Universities To Join
            </h2>
            <p>
                Simple onboarding process for institutions to collaborate and start training programs.
            </p>
        </div>

        <div class="process-grid">
            <div class="process-card">
                <div class="step-no">1</div>
                <h3>Fill Registration Form</h3>
            </div>
            <div class="process-card">
                <div class="step-no">2</div>
                <h3>Product Demo To College</h3>
            </div>
            <div class="process-card">
                <div class="step-no">3</div>
                <h3>Execute The MOU</h3>
            </div>
            <div class="process-card">
                <div class="step-no">4</div>
                <h3>Engagement Starts</h3>
            </div>
        </div>
    </section>

    <section class="impact-section">
        <div class="impact-head">
            <span>OUR IMPACT</span>
            <h2>
                Creating Career Ready
                Campuses Across India
            </h2>
            <p>Helping institutions improve employability through industry aligned learning.</p>
        </div>

        <div class="impact-row">
            <div class="impact-card">
                <h3>100+</h3>
                <p>Partner Colleges</p>
            </div>
            <div class="impact-card featured">
                <h3>10K+</h3>
                <p>Students Trained</p>
            </div>
            <div class="impact-card">
                <h3>150+</h3>
                <p>Hiring Partners</p>
            </div>
            <div class="impact-card">
                <h3>95%</h3>
                <p>Satisfaction Rate</p>
            </div>
        </div>
    </section>

    <section class="campus-cta">
        <div class="cta-box">
            <div class="cta-left">
                <span>START YOUR CAMPUS JOURNEY</span>
                <h2>
                    Bring Industry Learning
                    To Your Campus
                </h2>
                <p>
                    Partner with Incrafto and help students become industry ready through practical learning programs.
                </p>
            </div>

            <div class="cta-center">
                <button type="button" class="cta-btn-primary" data-enquiry-trigger data-enquiry-source="campus-cta">Partner With Us</button>
                <a href="<?= BASE_URL ?>courses" class="cta-btn-secondary">Explore Programs</a>
            </div>

            <div class="cta-right">
                <div class="chip">100+ Colleges</div>
                <div class="chip">10K+ Students</div>
                <div class="chip">Placement Support</div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
