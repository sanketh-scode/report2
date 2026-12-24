<?php
/**
 * EnrollFlow - Shared Header & Navigation
 */
$pageTitle  = $pageTitle ?? 'EnrollFlow — Seamless Student Admissions';
$activePage = $activePage ?? 'home';
$appState   = $_SESSION['enrollflow'] ?? [];
$step1Done  = !empty($appState['step1_completed']);
$submitted  = !empty($appState['submitted']);
$hasData    = has_application_progress();
$flash      = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="EnrollFlow — Seamless Student Admissions, Step by Step.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="<?= e($activePage) ?>">
    <header class="ef-header no-print">
        <div class="container ef-header-inner">
            <a href="index.php" class="ef-brand" aria-label="EnrollFlow Home">
                <img src="assets/images/logo.svg" alt="EnrollFlow Logo" width="40" height="40">
                <div>
                    <span class="ef-brand-name">EnrollFlow</span>
                    <span class="ef-brand-sub">University Admissions</span>
                </div>
            </a>

            <button type="button" class="ef-nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mainNav">
                <span></span><span></span><span></span>
            </button>

            <nav class="ef-nav" id="mainNav" aria-label="Primary Navigation">
                <a href="index.php" class="ef-nav-link <?= $activePage === 'home' ? 'is-active' : '' ?>">Overview</a>
                <a href="personal-details.php" class="ef-nav-link <?= $activePage === 'personal' ? 'is-active' : '' ?>">Personal Info</a>
                <a href="academic-details.php" class="ef-nav-link <?= $activePage === 'academic' ? 'is-active' : '' ?> <?= !$step1Done ? 'is-locked' : '' ?>">Academic &amp; Docs</a>
                <a href="confirmation.php" class="ef-nav-link <?= $activePage === 'confirmation' ? 'is-active' : '' ?> <?= !$submitted ? 'is-locked' : '' ?>">Confirmation</a>

                <?php if ($hasData): ?>
                    <form action="reset-session.php" method="POST" class="ef-reset-form">
                        <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                        <button type="submit" class="btn-clear-session">Clear Session</button>
                    </form>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container flash-container no-print">
            <div class="ef-alert ef-alert-<?= e($flash['type']) ?>" role="alert">
                <span><?= e($flash['message']) ?></span>
                <button type="button" class="ef-alert-close" aria-label="Dismiss">&times;</button>
            </div>
        </div>
    <?php endif; ?>
