<?php
require_once __DIR__ . '/../includes/config.php';

$resolvedTitle = isset($page_title) ? $page_title : 'Incrafto | Industry Training & Placement Platform';
$resolvedDescription = isset($meta_description)
    ? $meta_description
    : 'Learn industry-ready skills with live projects, placement support, corporate training and career-focused programs.';
?>
<!-- Meta Tags -->
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?></title>

<!-- SEO Tags -->
<meta name="description" content="<?= htmlspecialchars($resolvedDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta name="keywords" content="Incrafto, placement training, full stack, AI, data analytics, corporate training">
<meta name="author" content="Incrafto">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#1E9BD7">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($resolvedDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="<?= BASE_URL ?>assets/images/logo/black incrafto logo.webp">

<!-- Favicon -->
<link rel="icon" href="<?= BASE_URL ?>assets/images/logo/black incrafto logo.webp" type="image/x-icon">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Sora:wght@500;600&display=swap" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Stylesheets -->
<!-- Shared site styles, including navbar and footer component CSS -->
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/global.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/utilities.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/components.css">
