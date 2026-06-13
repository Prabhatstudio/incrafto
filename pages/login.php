<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Student Login | Incrafto";
$meta_description = "Login to your Incrafto learner account to continue your learning journey and access program support.";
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
                    <h1>Welcome Back To Your <span>Learning Dashboard</span></h1>
                    <p>
                        Continue where you left off, check program updates, and stay connected with your course journey.
                    </p>
                </div>

                <div class="auth-benefits">
                    <div class="auth-benefit">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Track your progress</strong>
                            <span>Review your current stage and next learning steps.</span>
                        </div>
                    </div>
                    <div class="auth-benefit">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <div>
                            <strong>Stay connected</strong>
                            <span>Receive guidance from the support team and mentors.</span>
                        </div>
                    </div>
                    <div class="auth-benefit">
                        <i class="bi bi-briefcase" aria-hidden="true"></i>
                        <div>
                            <strong>Keep career-ready</strong>
                            <span>Access resources that support your placement goals.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="auth-panel">
                <span class="auth-panel__eyebrow">Student Access</span>
                <h2>Sign In To Continue</h2>
                <p>Use your learner credentials to access course updates and support information.</p>

                <form class="auth-form" action="#" method="post">
                    <div class="auth-field">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" name="email" placeholder="you@example.com" required>
                    </div>

                    <div class="auth-field">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" name="password" placeholder="Your password" required>
                    </div>

                    <div class="auth-row">
                        <label>
                            <input type="checkbox" name="remember_me">
                            Remember me
                        </label>
                        <a href="<?= BASE_URL ?>contact">Need help?</a>
                    </div>

                    <button type="submit" class="auth-submit">Sign In</button>
                </form>

                <p class="auth-switch">
                    New here?
                    <a href="<?= BASE_URL ?>register">Create your account</a>
                </p>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
