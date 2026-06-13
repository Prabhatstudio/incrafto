<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "FAQ | Incrafto";
$meta_description = "Find quick answers to common questions about courses, placement support, campus programs and corporate training.";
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
                <span class="static-hero__eyebrow">Support Center</span>
                <h1>Frequently Asked Questions</h1>
                <p>Quick answers to the most common questions learners ask before joining an Incrafto program.</p>
            </section>

            <div class="static-content faq-grid">
                <?php
                $faqs = [
                    ['question' => 'Do you provide placement support?', 'answer' => 'Yes. Our programs include resume guidance, mock interviews, and placement preparation support to help learners move toward job opportunities.'],
                    ['question' => 'Are classes online or offline?', 'answer' => 'Depending on the program and batch availability, we offer live online, offline, and hybrid learning options.'],
                    ['question' => 'Do courses include projects?', 'answer' => 'Yes. Every major track includes practical assignments and guided projects so you can build a portfolio while learning.'],
                    ['question' => 'Will I get a certificate?', 'answer' => 'Learners receive a completion certificate after successfully finishing the program requirements.'],
                    ['question' => 'How can I speak to a counselor?', 'answer' => 'Use any Enquire Now, Get Started, or Talk To Counselor button on the site to open the shared enquiry modal.'],
                    ['question' => 'Can colleges and companies partner with you?', 'answer' => 'Yes. We support campus programs and corporate training partnerships with tailored learning delivery options.'],
                ];
                ?>

                <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item">
                        <button class="faq-question" type="button">
                            <span><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span aria-hidden="true">+</span>
                        </button>
                        <div class="faq-answer">
                            <?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
