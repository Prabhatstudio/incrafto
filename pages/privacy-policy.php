<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Privacy Policy | Incrafto";
$meta_description = "Read how Incrafto handles personal information, contact details, and lead data shared through the website.";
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
                <h1>Privacy Policy</h1>
                <p>This policy explains how we collect, use, and protect the details you share with Incrafto.</p>
            </section>

            <div class="static-content">
                <article class="static-card">
                    <h2>Information We Collect</h2>
                    <p>We may collect details you submit through enquiry forms, login forms, registration forms, or direct communication channels such as email and WhatsApp.</p>
                </article>
                <article class="static-card">
                    <h2>How We Use Information</h2>
                    <p>We use submitted information to respond to enquiries, provide course guidance, coordinate placements, and improve the learning experience.</p>
                </article>
                <article class="static-card">
                    <h2>Sharing And Security</h2>
                    <p>Your information is handled carefully and should only be shared with internal team members or service providers when necessary to support your request.</p>
                </article>
                <article class="static-card">
                    <h2>Your Choices</h2>
                    <p>You can request updates or removal of non-essential contact data by reaching out to the team through the contact page.</p>
                </article>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
