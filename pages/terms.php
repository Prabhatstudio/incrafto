<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Terms & Conditions | Incrafto";
$meta_description = "Review the terms that apply when using the Incrafto website, forms, and learning support services.";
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
                <h1>Terms &amp; Conditions</h1>
                <p>These terms apply to the use of the Incrafto website, forms, and related information shared on the platform.</p>
            </section>

            <div class="static-content">
                <article class="static-card">
                    <h2>Use Of Website</h2>
                    <p>Content on this site is intended for informational and marketing purposes. Please contact our team for the latest course or program details.</p>
                </article>
                <article class="static-card">
                    <h2>Lead Submission</h2>
                    <p>When you submit a form, you agree that the team may contact you using the details you provide for support, counseling, or follow-up.</p>
                </article>
                <article class="static-card">
                    <h2>Content Updates</h2>
                    <p>Course structure, support features, and partner details can change over time as the organization updates its offerings.</p>
                </article>
                <article class="static-card">
                    <h2>Contact</h2>
                    <p>If you have questions about these terms, please use the contact page or speak with the admissions team directly.</p>
                </article>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
