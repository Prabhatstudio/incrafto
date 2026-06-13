<?php
require_once __DIR__ . '/../includes/config.php';
?>

<footer class="footer">
    <div class="footer-wrapper">
        <div>
            <div class="footer-logo">
                <img src="<?= BASE_URL ?>assets/images/logo/black incrafto logo.webp" alt="Incrafto" loading="lazy">
            </div>
            <p class="footer-description">
                Incrafto helps learners build practical skills, gain industry exposure and accelerate career growth through job-focused programs.
            </p>
        </div>

        <div>
            <h3 class="footer-title">Quick Links</h3>
            <div class="footer-links">
                <a href="<?= BASE_URL ?>">Home</a>
                <a href="<?= BASE_URL ?>courses">Courses</a>
                <a href="<?= BASE_URL ?>placement">Placements</a>
                <a href="<?= BASE_URL ?>campus-program">Campus Program</a>
                <a href="<?= BASE_URL ?>corporate-training">Corporate Training</a>
            </div>
        </div>

        <div>
            <h3 class="footer-title">Resources</h3>
            <div class="footer-links">
                <a href="<?= BASE_URL ?>about">About Us</a>
                <a href="<?= BASE_URL ?>contact">Contact Us</a>
                <a href="<?= BASE_URL ?>faq">FAQ</a>
                <a href="<?= BASE_URL ?>privacy-policy">Privacy Policy</a>
            </div>
        </div>

        <div>
            <h3 class="footer-title">Contact</h3>

            <div class="contact-item">
                <a
                class="footer-whatsapp"
                href="https://wa.me/919211567120"
                target="_blank"
                rel="noreferrer"
            >
                Join WhatsApp
            </a>    
            </div>

            <div class="contact-item">
                <a class="footer-email" href="mailto:info@incrafto.in">info@incrafto.in</a>
            </div>

           

            <div class="socials">
                <a href="https://www.facebook.com/incraftoindia" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/incraftoindia/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
               <a href="https://www.youtube.com/@incraftoindia" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                
            </div>
        </div>
    </div>

    <div class="footer-divider"></div>

    <div class="footer-bottom">
        <div class="copyright">
            &copy; 2026 Incrafto. All Rights Reserved.
        </div>

        <div class="footer-policy">
            <a href="<?= BASE_URL ?>terms">Terms &amp; Conditions</a>
            <a href="<?= BASE_URL ?>privacy-policy">Privacy Policy</a>
            <a href="<?= BASE_URL ?>refund-policy">Refund Policy</a>
        </div>
    </div>
</footer>

<?php include __DIR__ . '/enquiry-modal.php'; ?>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/popup.js"></script>
<script src="<?= BASE_URL ?>assets/js/course-filter.js"></script>
