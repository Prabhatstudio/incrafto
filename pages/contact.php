<?php
require_once __DIR__ . '/../includes/config.php';
$page_title = "Contact | Incrafto";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/contact.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>

<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
   <section class="contact-hero" id="main-content">

    <img src="<?= BASE_URL ?>assets/images/contact.png" alt="Contact Hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <span class="hero-badge">
            CONTACT INCRAFTO
        </span>

        <h1>
            Let's Start A
            <span>Conversation.</span>
        </h1>

        <p>
            Have questions about courses, placements,
            campus programs or corporate training?
            We're here to help.
        </p>

        <div class="hero-btns">

            <a href="tel:+919211567120" class="hero-btn primary">
                <i class="bi bi-telephone-fill"></i>
                Call Now
            </a>

            <a href="#contact-form" class="hero-btn secondary">
                <i class="bi bi-envelope-fill"></i>
                Send Inquiry
            </a>

        </div>

        <div class="hero-stats">

            <div>
                <h3>24h</h3>
                <span>Response Time</span>
            </div>

            <div>
                <h3>100%</h3>
                <span>Support</span>
            </div>

            <div>
                <h3>10K+</h3>
                <span>Learners Helped</span>
            </div>

        </div>

    </div>

</section>

<section class="contact-info-section">

    <div class="section-heading">
        <span>GET IN TOUCH</span>
        <h2>We're Always Ready To Help</h2>
        <p>
            Reach out through your preferred channel and our team
            will get back to you as soon as possible.
        </p>
    </div>

    <div class="contact-info-grid">

        <div class="contact-card">
            <div class="contact-icon">
                <i class="bi bi-telephone-fill"></i>
            </div>

            <h3>Call Us</h3>

            <p>Speak directly with our team.</p>

            <a href="tel:+91 92115 67120">
                +91 92115 67120
            </a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="bi bi-envelope-fill"></i>
            </div>

            <h3>Email Us</h3>

            <p>Get support via email.</p>

            <a href="mailto:info@incrafto.in">
                info@incrafto.in
            </a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </div>

            <h3>Visit Office</h3>

            <p>Meet us in person.</p>

            <span>
                Firozabad, Uttar Pradesh
            </span>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="bi bi-clock-fill"></i>
            </div>

            <h3>Working Hours</h3>

            <p>Monday - Saturday</p>

            <span>
                9:00 AM - 7:00 PM
            </span>
        </div>

    </div>

</section>

<section class="contact-form-section">

    <div class="contact-wrapper">

        <div class="contact-form-box">

            <span class="form-tag">
                SEND MESSAGE
            </span>

            <h2>
                Let's Talk About Your Goals
            </h2>

            <form id="contact-form" method="post" action="#">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" name="full_name" id="fullName" required>
                    </div>

                    <div class="form-group">
                        <label for="phoneNumber">Phone Number</label>
                        <input type="tel" name="phone" id="phoneNumber" required>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="emailAddress">Email Address</label>
                        <input type="email" name="email" id="emailAddress" required>
                    </div>

                    <div class="form-group">
                        <label for="inquiryType">Inquiry Type</label>
                        <select name="inquiry_type" id="inquiryType" required>
                            <option>Course Inquiry</option>
                            <option>Placement Support</option>
                            <option>Campus Program</option>
                            <option>Corporate Training</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                        <textarea rows="6" name="message" id="message" required></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    Send Message
                </button>

            </form>

        </div>

        <div class="office-info">

            <div class="info-card">

                <h3>Visit Our Office</h3>

                <p>
                    Firozabad, Uttar Pradesh
                </p>

            </div>

            <div class="info-card">

                <h3>Email Address</h3>

                <p>
                    info@incrafto.in
                </p>

            </div>

            <div class="info-card">

                <h3>Phone Number</h3>

                <p>
                    +91 92115 67120
                </p>

            </div>

            <div class="info-card">

                <h3>Working Hours</h3>

                <p>
                    Mon - Sat
                    <br>
                    9:00 AM - 7:00 PM
                </p>

            </div>

            <div class="whatsapp-card">

                <h3>
                    Need Instant Help?
                </h3>

                <p>
                    Connect with our support team on WhatsApp.
                </p>

                <a href="https://wa.me/919211567120" target="_blank" rel="noreferrer">
                    Chat On WhatsApp
                </a>

            </div>

        </div>

    </div>

</section>
    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
