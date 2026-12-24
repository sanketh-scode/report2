<?php
/**
 * EnrollFlow - Clear Application Session Handler
 */
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Security token invalid. Please try again.');
        header('Location: index.php');
        exit;
    }

    $target = ($_POST['redirect'] ?? '') === 'start' ? 'personal-details.php' : 'index.php';

    $_SESSION['enrollflow'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
    unset($_SESSION['enrollflow_csrf']);
    session_regenerate_id(true);

    $msg = ($target === 'personal-details.php')
        ? 'Previous session cleared. Ready to start a fresh application.'
        : 'Application session cleared successfully.';
    set_flash('info', $msg);

    header('Location: ' . $target);
    exit;
}

header('Location: index.php');
exit;
