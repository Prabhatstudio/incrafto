<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Register | Incrafto";
$meta_description = "Create an Incrafto learner account to register your interest, explore programs and stay in touch with the admissions team.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/login.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <main class="auth-page">
        <div class="auth-shell">
            <section class="auth-brand">
                <div>
                    <img class="auth-brand__logo" src="<?= BASE_URL ?>assets/images/logo/black incrafto logo.webp" alt="Incrafto">
                    <h1>Start Your <span>Learning Journey</span> With Incrafto</h1>
                    <p>
                        Create your learner account to request guidance, connect with counselors and stay updated on upcoming batches.
                    </p>
                </div>

                <div class="auth-benefits">
                    <div class="auth-benefit">
                        <i class="bi bi-journal-check" aria-hidden="true"></i>
                        <div>
                            <strong>Course interest tracking</strong>
                            <span>Tell us what you want to learn and we’ll guide you.</span>
                        </div>
                    </div>
                    <div class="auth-benefit">
                        <i class="bi bi-chat-dots" aria-hidden="true"></i>
                        <div>
                            <strong>Faster counseling</strong>
                            <span>Our team can respond with course and batch guidance.</span>
                        </div>
                    </div>
                    <div class="auth-benefit">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <div>
                            <strong>Simple learner profile</strong>
                            <span>Keep your contact details and interests in one place.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="auth-panel">
                <span class="auth-panel__eyebrow">Create Account</span>
                <h2>Register Your Interest</h2>
                <p>Share your details and the course you are exploring so we can tailor the next step.</p>

                <form class="auth-form" action="#" method="post">
                    <div class="auth-field">
                        <label for="registerName">Full Name</label>
                        <input type="text" id="registerName" name="full_name" placeholder="Your full name" required>
                    </div>

                    <div class="auth-field">
                        <label for="registerEmail">Email</label>
                        <input type="email" id="registerEmail" name="email" placeholder="you@example.com" required>
                    </div>

                    <div class="auth-field">
                        <label for="registerPhone">Phone</label>
                        <input type="tel" id="registerPhone" name="phone" placeholder="+91 98765 43210" required>
                    </div>

                    <div class="auth-field">
                        <label for="registerCourse">Course Interest</label>
                        <select id="registerCourse" name="course_interest" required>
                            <option value="">Select a course</option>
                            <option>Full Stack Development</option>
                            <option>Python Development</option>
                            <option>Java Full Stack</option>
                            <option>Data Science</option>
                            <option>Data Analytics</option>
                            <option>Digital Marketing</option>
                            <option>HR Management</option>
                            <option>AI &amp; Machine Learning</option>
                            <option>2D Animation</option>
                            <option>3D Animation</option>
                            <option>Motion Graphics</option>
                            <option>Video Editing</option>
                        </select>
                    </div>

                    <div class="auth-field">
                        <label for="registerPassword">Password</label>
                        <input type="password" id="registerPassword" name="password" placeholder="Create a password" required>
                    </div>

                    <button type="submit" class="auth-submit">Create Account</button>
                </form>

                <p class="auth-switch">
                    Already registered?
                    <a href="<?= BASE_URL ?>login">Sign in here</a>
                </p>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
