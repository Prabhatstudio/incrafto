<?php
require_once __DIR__ . '/../includes/config.php';

$courseCard = $courseCard ?? [];
$courseTitle = $courseCard['title'] ?? 'Course Title';
$courseDescription = $courseCard['description'] ?? 'Program description goes here.';
$courseDuration = $courseCard['duration'] ?? '12 Weeks';
$courseMeta = $courseCard['meta'] ?? [];
$courseIcon = $courseCard['icon'] ?? 'bi-laptop';
$courseBadge = $courseCard['badge'] ?? '';
$courseLink = $courseCard['link'] ?? '';
$courseCategory = $courseCard['category'] ?? '';
$isFeatured = !empty($courseCard['featured']);
?>

<article class="<?= $isFeatured ? 'course-card featured-course' : 'course-card' ?><?= $courseCategory ? ' ' . htmlspecialchars($courseCategory, ENT_QUOTES, 'UTF-8') : '' ?>"<?= $courseCategory ? ' data-course-category="' . htmlspecialchars($courseCategory, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
    <?php if ($courseBadge !== ''): ?>
        <div class="course-badge">
            <?= htmlspecialchars($courseBadge, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="icon">
        <i class="bi <?= htmlspecialchars($courseIcon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
    </div>

    <h3><?= htmlspecialchars($courseTitle, ENT_QUOTES, 'UTF-8') ?></h3>
    <p><?= htmlspecialchars($courseDescription, ENT_QUOTES, 'UTF-8') ?></p>

    <?php if (!empty($courseMeta)): ?>
        <div class="course-tags">
            <?php foreach ($courseMeta as $metaItem): ?>
                <span><?= htmlspecialchars($metaItem, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="course-footer">
        <div class="course-duration">
            <i class="bi bi-clock" aria-hidden="true"></i>
            <?= htmlspecialchars($courseDuration, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <?php if ($courseLink !== ''): ?>
            <a href="<?= htmlspecialchars($courseLink, ENT_QUOTES, 'UTF-8') ?>" class="course-btn">View Program <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <?php endif; ?>
    </div>
</article>
