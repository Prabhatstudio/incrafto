<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$isHomePage = $currentPage === 'index.php';
$isAboutPage = $currentPage === 'about.php';
$isCoursesPage = in_array($currentPage, ['courses.php', 'course.php'], true);
$isCorporatePage = $currentPage === 'corporate-training.php';
$isCampusPage = $currentPage === 'campus-program.php';
$isPlacementPage = $currentPage === 'placement.php';
$isContactPage = $currentPage === 'contact.php';
?>

<nav class="navbar" id="navbar" aria-label="Main navigation">
  
    <div class="nav-wrapper">
        <a href="<?= BASE_URL ?>" class="logo" aria-label="Incrafto home">
            <img src="<?= BASE_URL ?>assets/images/logo/black incrafto logo.webp" alt="Incrafto">
        </a>

        <ul class="nav-links" id="primaryNav">
            <li>
                <a href="<?= BASE_URL ?>" class="nav-link<?= $isHomePage ? ' active' : '' ?>">
                    Home
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>about" class="nav-link<?= $isAboutPage ? ' active' : '' ?>">
                    About Us
                </a>
            </li>

            <li class="dropdown" id="coursesDropdown">
                <a href="#" class="nav-trigger<?= $isCoursesPage ? ' active' : '' ?>" id="coursesToggle"
                    aria-expanded="false" aria-controls="coursesMenu">
                    <span>Courses</span>
                    <span class="arrow" aria-hidden="true">&#x2304;</span>
                </a>

                <div class="mega-menu" id="coursesMenu">
                    <div class="mega-left">
                        <h3>Explore Career Programs</h3>
                        <p>
                            Choose industry-focused programs designed for placements and practical learning.
                        </p>
                        <a href="<?= BASE_URL ?>courses" class="mega-cta">View All Courses</a>
                    </div>

                    <div class="mega-column">
                        <a href="<?= BASE_URL ?>course/full-stack-development">Full Stack Development</a>
                        <a href="<?= BASE_URL ?>course/python-development">Python Development</a>
                        <a href="<?= BASE_URL ?>course/java-full-stack">Java Full Stack</a>
                        <a href="<?= BASE_URL ?>course/data-science">Data Science</a>
                        <a href="<?= BASE_URL ?>course/data-analytics">Data Analytics</a>
                    </div>

                    <div class="mega-column">
                        <a href="<?= BASE_URL ?>course/digital-marketing">Digital Marketing</a>
                        <a href="<?= BASE_URL ?>course/hr-management">HR Management</a>
                        <div class="sub-dropdown">
                            <button class="sub-trigger" type="button" aria-expanded="false" aria-controls="animationMenu">
                                Animation
                                <span class="arrow">&#x2304;</span>
                            </button>

                            <div class="sub-menu" id="animationMenu">
                                <a href="<?= BASE_URL ?>course/2d-animation">2D Animation</a>
                                <a href="<?= BASE_URL ?>course/3d-animation">3D Animation</a>
                                <a href="<?= BASE_URL ?>course/motion-graphics">Motion Graphics</a>
                            </div>
                        </div>
                        <!-- Mobile CTA Button -->
                        <a href="<?= BASE_URL ?>courses" class="mega-mobile-cta">View All Courses →</a>
                    </div>
                </div>
            </li>



            <li>
                <a href="<?= BASE_URL ?>corporate-training"
                    class="nav-link<?= $isCorporatePage ? ' active' : '' ?>">
                    Corporate Training
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>campus-program" class="nav-link<?= $isCampusPage ? ' active' : '' ?>">
                    Campus Program
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>placement" class="nav-link<?= $isPlacementPage ? ' active' : '' ?>">
                    Placements
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>contact" class="nav-link<?= $isContactPage ? ' active' : '' ?>">
                    Contact Us
                </a>
            </li>

            <li class="nav-actions-mobile">
                <a href="<?= BASE_URL ?>login" class="student-btn">Student Login</a>
            </li>

            <li class="nav-actions-mobile">
                <button type="button" class="enquire-btn" data-enquiry-trigger data-enquiry-source="navbar">
                    Get Free Counselling
                </button>
            </li>
        </ul>

        <div class="nav-actions">
            <a href="<?= BASE_URL ?>login" class="student-btn">Student Login</a>
            <button type="button" class="enquire-btn" data-enquiry-trigger data-enquiry-source="navbar">
                Get Free Counselling
            </button>
            <button class="menu-btn" id="menuBtn" type="button" aria-expanded="false" aria-controls="primaryNav"
                aria-label="Toggle navigation">
                &#9776;
            </button>
        </div>
    </div>
</nav>

<script src="<?= BASE_URL ?>assets/js/navbar.js"></script>
