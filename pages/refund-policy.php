<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Refund Policy | Incrafto";
$meta_description = "Understand the refund and cancellation guidance for Incrafto training programs.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/static-pages.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <main class="static-page">
        <div class="static-shell">
            <section class="static-hero">
                <span class="static-hero__eyebrow">Legal</span>
                <h1>Refund Policy</h1>
                <p>This page provides a simple policy placeholder for program refund or cancellation conversations.</p>
            </section>

            <div class="static-content">
                <article class="static-card">
                    <h2>Program Fees</h2>
                    <p>Fees, batch availability, and payment terms may vary by program. Please confirm final details with the counseling team before enrollment.</p>
                </article>
                <article class="static-card">
                    <h2>Refund Requests</h2>
                    <p>Refund eligibility, if any, should be discussed with the admissions team and handled according to the applicable enrollment terms.</p>
                </article>
                <article class="static-card">
                    <h2>Processing Timeline</h2>
                    <p>Any approved refund or adjustment is processed after the relevant internal review and verification steps are completed.</p>
                </article>
                <article class="static-card">
                    <h2>Need Help?</h2>
                    <p>Please contact the team through the contact page or use the enquiry modal if you want to discuss fees before joining a program.</p>
                </article>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
