<?php
require_once __DIR__ . '/includes/config.php';
$page_title = "Incrafto | Industry Training & Placement Platform";
$meta_description = "Explore Incrafto's career-focused training programs, placement support, campus initiatives, and corporate learning solutions.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/components/header.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/home.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/components/navbar.php'; ?>
    <?php include __DIR__ . '/pages/home.php'; ?>
    <?php include __DIR__ . '/components/footer.php'; ?>
    
</body>
</html>
