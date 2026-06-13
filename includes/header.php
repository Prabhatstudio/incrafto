<?php
// includes/header.php
$base = '';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= $meta_desc ?? 'Incrafto — India\'s leading career training institute. Learn Full Stack, Data Science, AI, Digital Marketing and get placed faster.' ?>">
<title><?= $page_title ?? 'Incrafto — Craft Your Career' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <div class="container">
    <a href="<?= $base ?>index.php" class="nav-logo">
      <img src="<?= $base ?>assets/images/logo.png" alt="Incrafto" onerror="this.style.display='none'">
      Incra<span>fto</span>
    </a>
    <div class="nav-menu">
      <div class="dropdown">
        <a href="<?= $base ?>pages/courses.php">Programs ▾</a>
        <div class="dropdown-menu">
          <a href="<?= $base ?>pages/course-detail.php?slug=fullstack">Full Stack with AI</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=java">Java Full Stack</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=python">Python Developer</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=data-science">Data Science</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=data-analytics">Data Analytics</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=digital-marketing">Digital Marketing</a>
          <a href="<?= $base ?>pages/course-detail.php?slug=hr">HR Management</a>
        </div>
      </div>
      <a href="<?= $base ?>pages/placement.php">Placements</a>
      <a href="<?= $base ?>pages/corporate.php">Corporate Training</a>
      <a href="<?= $base ?>pages/campus.php">Campus Program</a>
      <div class="dropdown">
        <a href="#">About ▾</a>
        <div class="dropdown-menu">
          <a href="<?= $base ?>pages/about.php">About Us</a>
          <a href="<?= $base ?>pages/contact.php">Contact Us</a>
        </div>
      </div>
    </div>
    <div class="nav-right">
      <button class="nav-search" aria-label="Search">🔍</button>
      <a href="<?= $base ?>pages/login.php" class="nav-login">Login</a>
      <a href="<?= $base ?>pages/contact.php#book-demo" class="nav-book">📅 Book Free Demo</a>
    </div>
    <button class="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<div class="mobile-menu">
  <a href="<?= $base ?>pages/courses.php">Programs</a>
  <a href="<?= $base ?>pages/placement.php">Placements</a>
  <a href="<?= $base ?>pages/corporate.php">Corporate Training</a>
  <a href="<?= $base ?>pages/campus.php">Campus Program</a>
  <a href="<?= $base ?>pages/about.php">About Us</a>
  <a href="<?= $base ?>pages/contact.php">Contact Us</a>
  <a href="<?= $base ?>pages/login.php">Student Login</a>
  <div style="padding:16px 0">
    <a href="<?= $base ?>pages/contact.php#book-demo" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">Book Free Demo</a>
  </div>
</div>
