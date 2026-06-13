<?php
require_once __DIR__ . '/../includes/config.php';
?>

<div class="enquiry-modal" id="enquiryModal" aria-hidden="true">
    <div class="enquiry-modal__backdrop" data-modal-close></div>

    <div class="enquiry-modal__panel" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle" aria-describedby="enquiryModalDescription">
        <div class="enquiry-modal__header">
            <div>
                <span class="enquiry-modal__eyebrow">Speak With Our Team</span>
                <h2 class="enquiry-modal__title" id="enquiryModalTitle">Get Course Guidance And Next Steps</h2>
                <p class="enquiry-modal__description" id="enquiryModalDescription">
                    Share your goals and our counselors will help you choose the right learning path, share program details, and guide you through the next step.
                </p>
            </div>

            <button type="button" class="enquiry-modal__close" aria-label="Close enquiry form" data-modal-close>
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <div class="enquiry-modal__body">
            <form class="enquiry-modal__form" action="#" method="post" data-enquiry-form novalidate>
                <div class="enquiry-modal__grid">
                    <div class="enquiry-modal__field">
                        <label for="enquiryName">Name</label>
                        <input id="enquiryName" name="name" type="text" placeholder="Your full name" required>
                    </div>

                    <div class="enquiry-modal__field">
                        <label for="enquiryEmail">Email</label>
                        <input id="enquiryEmail" name="email" type="email" placeholder="you@example.com" required>
                    </div>

                    <div class="enquiry-modal__field">
                        <label for="enquiryPhone">Phone</label>
                        <input id="enquiryPhone" name="phone" type="tel" placeholder="+91 98765 43210" required>
                    </div>

                    <div class="enquiry-modal__field">
                        <label for="enquiryCourse">Course</label>
                        <select id="enquiryCourse" name="course" required>
                            <option value="">Select a course</option>
                            <option>General Enquiry</option>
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
                            <option>Campus Program</option>
                            <option>Corporate Training</option>
                        </select>
                    </div>
                </div>

                <div class="enquiry-modal__field">
                    <label for="enquiryMessage">Message</label>
                    <textarea id="enquiryMessage" name="message" placeholder="Tell us what you want to learn and when you’d like to start." required></textarea>
                </div>

                <div class="enquiry-modal__notice" data-enquiry-feedback hidden></div>

                <button type="submit" class="enquiry-modal__submit">Request Callback</button>
            </form>

            <aside class="enquiry-modal__aside">
                <div class="enquiry-modal__card">
                    <h3>What You Get</h3>
                    <ul class="enquiry-modal__bullets">
                        <li>Course recommendations based on your goals</li>
                        <li>Guidance on duration, fees, and batch timings</li>
                        <li>Placement and project support overview</li>
                    </ul>
                </div>

                <div class="enquiry-modal__card">
                    <h3>Reach Us Directly</h3>
                    <p>Call <a href="tel:+919211567120">+91 92115 67120</a> or email <a href="mailto:info@incrafto.in">info@incrafto.in</a>.</p>
                </div>
            </aside>
        </div>
    </div>
</div>
