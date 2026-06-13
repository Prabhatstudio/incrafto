<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Placement Support | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/placement.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <section class="placement-hero" id="main-content">
        <div class="container">
            <div class="hero-left">
                <span class="hero-tag">PLACEMENT SUPPORT</span>
                <h1>
                    Get Skilled.
                    <br>
                    Get Prepared.
                    <br>
                    <span>Get Placed.</span>
                </h1>
                <p>
                    Industry-focused training, expert mentorship and dedicated placement support to help you land your dream job.
                </p>

                <div class="hero-btns">
                    <button type="button" class="btn-primary" data-enquiry-trigger data-enquiry-source="placement-hero">
                        Explore Placement Support
                    </button>
                    <button type="button" class="btn-outline" data-enquiry-trigger data-enquiry-source="placement-hero">
                        Talk To Placement Expert
                    </button>
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <h3 class="counter" data-target="8500">0</h3>
                        <span>Students Placed</span>
                    </div>
                    <div class="stat">
                        <h3 class="counter" data-target="150">0</h3>
                        <span>Companies Hiring</span>
                    </div>
                    <div class="stat">
                        <h3 class="counter" data-target="95">0</h3>
                        <span>Success Rate</span>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <img src="<?= BASE_URL ?>assets/images/placement.png" alt="Placement support hero" loading="lazy">
                <div class="floating-card card1">📄 Resume Support</div>
                <div class="floating-card card2">🎯 Placement Track</div>
                <div class="floating-card card3">🎤 Mock Interviews</div>
                <div class="floating-card card4">🏢 Hiring Network</div>
            </div>
        </div>
    </section>

    <section class="placement-trust reveal">
        <div class="trust-container">
            <div class="trust-content">
                <span class="section-tag">TRUSTED BY STUDENTS &amp; INDUSTRY</span>
                <h2>
                    Trusted By Students.
                    <br>
                    Recognized By Industry.
                </h2>
                <p>
                    Building a strong bridge between talent and opportunities through practical learning and placement support.
                </p>
            </div>

            <div class="trust-stats">
                <div class="trust-card">
                    <div class="icon"><i class="bi bi-people-fill"></i></div>
                    <h3 class="counter" data-target="8500">0</h3>
                    <p>Students Placed</p>
                </div>
                <div class="trust-card">
                    <div class="icon"><i class="bi bi-building"></i></div>
                    <h3 class="counter" data-target="150">0</h3>
                    <p>Companies Hiring</p>
                </div>
                <div class="trust-card">
                    <div class="icon"><i class="bi bi-award"></i></div>
                    <h3 class="counter" data-target="95">0</h3>
                    <p>Success Rate</p>
                </div>
                <div class="trust-card">
                    <div class="icon"><i class="bi bi-person-workspace"></i></div>
                    <h3 class="counter" data-target="15000">0</h3>
                    <p>Active Learners</p>
                </div>
            </div>
        </div>

        <div class="partner-strip">
            <div class="partner-title">Our Hiring Partners</div>
            <div class="partner-logos">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_1.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_2.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_3.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_4.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_5.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_1_6.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_5.webp" alt="Partner logo" loading="lazy">
                <img src="<?= BASE_URL ?>assets/images/company-logo/logo_3_6.webp" alt="Partner logo" loading="lazy">
            </div>
        </div>
    </section>

    <section class="career-programs">
        <div class="container">
            <div class="section-heading">
                <span class="section-tag">CAREER PROGRAMS</span>
                <h2>
                    Build Skills
                    Companies Actually Hire For
                </h2>
                <p>
                    Learn in-demand technologies with practical projects, mentorship and placement assistance.
                </p>
            </div>

            <div class="program-grid">
                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-code-slash"></i></div>
                    <h3>Full Stack Development</h3>
                    <p>Master frontend, backend and deployment.</p>
                    <a href="<?= BASE_URL ?>course/full-stack-development">Learn More →</a>
                </div>

                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-bar-chart"></i></div>
                    <h3>Data Analytics</h3>
                    <p>Transform data into business insights.</p>
                    <a href="<?= BASE_URL ?>course/data-analytics">Learn More →</a>
                </div>

                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-filetype-py"></i></div>
                    <h3>Python Development</h3>
                    <p>Build automation, APIs and applications.</p>
                    <a href="<?= BASE_URL ?>course/python-development">Learn More →</a>
                </div>

                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-cpu"></i></div>
                    <h3>AI &amp; Machine Learning</h3>
                    <p>Create intelligent systems and models.</p>
                    <a href="<?= BASE_URL ?>course/ai-machine-learning">Learn More →</a>
                </div>

                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-cup-hot"></i></div>
                    <h3>Java Development</h3>
                    <p>Enterprise-grade software development.</p>
                    <a href="<?= BASE_URL ?>course/java-full-stack">Learn More →</a>
                </div>

                <div class="program-card">
                    <div class="program-icon"><i class="bi bi-camera-video"></i></div>
                    <h3>Editing &amp; Animation</h3>
                    <p>Creative skills for digital media careers.</p>
                    <a href="<?= BASE_URL ?>course/video-editing">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <section class="career-journey">
        <div class="container">
            <div class="section-heading">
                <span class="section-tag">CAREER JOURNEY</span>
                <h2>Your Path To Placement Success</h2>
                <p>A structured roadmap designed to transform learners into job-ready professionals.</p>
            </div>

            <div class="journey-wrapper">
                <div class="journey-step">
                    <div class="step-circle">1</div>
                    <h3>Assessment</h3>
                    <p>Evaluate skills and identify career goals.</p>
                </div>
                <div class="journey-step">
                    <div class="step-circle">2</div>
                    <h3>Learning</h3>
                    <p>Industry-focused training and practical sessions.</p>
                </div>
                <div class="journey-step">
                    <div class="step-circle">3</div>
                    <h3>Projects</h3>
                    <p>Build portfolio-ready real-world projects.</p>
                </div>
                <div class="journey-step">
                    <div class="step-circle">4</div>
                    <h3>Mentorship</h3>
                    <p>Guidance from industry professionals.</p>
                </div>
                <div class="journey-step">
                    <div class="step-circle">5</div>
                    <h3>Interview Prep</h3>
                    <p>Mock interviews and placement training.</p>
                </div>
                <div class="journey-step">
                    <div class="step-circle">6</div>
                    <h3>Placement</h3>
                    <p>Connect with hiring partners and recruiters.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="success-stories">
        <div class="section-heading">
            <span>SUCCESS STORIES</span>
            <h2>
                Learners Who Turned
                <span>Skills Into Careers.</span>
            </h2>
            <p>Real learners. Real placements. Real career growth.</p>
        </div>

        <div class="stories-grid">
            <div class="story-card">
                <div class="student-info">
                    <img src="<?= BASE_URL ?>assets/images/people/p1.webp" alt="Rohit Sharma" loading="lazy">
                    <div>
                        <h3>Rohit Sharma</h3>
                        <span>Full Stack Developer</span>
                        <p>TCS</p>
                    </div>
                </div>
                <p class="story-text">
                    "The practical projects, mock interviews, and placement guidance at Incrafto gave me real confidence. After completing the training, I landed a Full Stack Developer role at TCS."
                </p>
                <div class="story-footer">
                    <div class="salary">₹8.5 LPA</div>
                    <div class="placed-badge">Placed</div>
                </div>
            </div>

            <div class="story-card">
                <div class="student-info">
                    <img src="<?= BASE_URL ?>assets/images/people/p2.webp" alt="Priya Verma" loading="lazy">
                    <div>
                        <h3>Priya Verma</h3>
                        <span>Data Analyst</span>
                        <p>Wipro</p>
                    </div>
                </div>
                <p class="story-text">
                    "The Data Analytics program equipped me with industry-ready skills. Real-world projects and expert mentorship made cracking interviews much easier."
                </p>
                <div class="story-footer">
                    <div class="salary">₹6.2 LPA</div>
                    <div class="placed-badge">Placed</div>
                </div>
            </div>

            <div class="story-card">
                <div class="student-info">
                    <img src="<?= BASE_URL ?>assets/images/people/p3.webp" alt="Aman Kumar" loading="lazy">
                    <div>
                        <h3>Aman Kumar</h3>
                        <span>Python Developer</span>
                        <p>Capgemini</p>
                    </div>
                </div>
                <p class="story-text">
                    "From learning to placement, Incrafto supported me at every step. The projects and interview preparation sessions made my entire journey smooth and successful."
                </p>
                <div class="story-footer">
                    <div class="salary">₹7.1 LPA</div>
                    <div class="placed-badge">Placed</div>
                </div>
            </div>
        </div>
    </section>

    <section class="placement-cta">
        <div class="cta-box">
            <div class="cta-content">
                <span class="cta-tag">START YOUR CAREER JOURNEY</span>
                <h2>
                    Ready To Build A Career
                    That Companies Hire For?
                </h2>
                <p>Join industry-focused programs, gain practical experience and get placement support from experts.</p>
            </div>

            <div class="cta-actions">
                <button type="button" class="cta-primary" data-enquiry-trigger data-enquiry-source="placement-cta">
                    Book Free Career Session
                </button>
                <button type="button" class="cta-secondary" data-enquiry-trigger data-enquiry-source="placement-cta">
                    Talk To Placement Expert
                </button>
            </div>

            <div class="cta-stats">
                <div class="stat-chip">🎯 500+ Placements</div>
                <div class="stat-chip">🏢 150+ Hiring Partners</div>
                <div class="stat-chip">🚀 Career Support</div>
            </div>
        </div>
    </section>

    <script>
        const counters = document.querySelectorAll('.counter');
        if (counters.length) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    const counter = entry.target;
                    const target = parseInt(counter.dataset.target, 10);
                    const duration = 2000;
                    const startTime = performance.now();

                    function animate(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const ease = 1 - Math.pow(1 - progress, 3);
                        const value = Math.floor(ease * target);

                        counter.innerText = value.toLocaleString();

                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        } else {
                            counter.innerText = `${target.toLocaleString()}+`;
                        }
                    }

                    requestAnimationFrame(animate);
                    observer.unobserve(counter);
                });
            }, { threshold: .5 });

            counters.forEach((counter) => observer.observe(counter));
        }
    </script>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
