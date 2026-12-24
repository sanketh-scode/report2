<?php
/**
 * EnrollFlow - Core Session, Security & Helper Bootstrap
 * VTU BCSL504 Web Technology Lab - Project 1 (Prashanth P - 1MV24CS148)
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

if (!isset($_SESSION['enrollflow']) || !is_array($_SESSION['enrollflow'])) {
    $_SESSION['enrollflow'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
}

const ENROLLFLOW_GENDERS = [
    'Male',
    'Female',
    'Non-Binary',
    'Prefer not to say',
];

const ENROLLFLOW_COURSES = [
    'B.E. Computer Science & Engineering',
    'B.E. Artificial Intelligence & Machine Learning',
    'B.E. Information Science & Engineering',
    'B.E. Electronics & Communication Engineering',
    'B.E. Mechanical Engineering',
    'Bachelor of Computer Applications (BCA)',
    'Master of Computer Applications (MCA)',
    'M.Tech Computer Science & Engineering',
];

const ENROLLFLOW_QUALIFICATIONS = [
    '10+2 / PUC (Science)',
    '10+2 / Equivalent (Commerce / Arts)',
    'Diploma in Engineering',
    'Bachelor\'s Degree (B.E. / B.Tech / B.Sc / BCA)',
    '10th / SSLC',
];

const ENROLLFLOW_UPLOAD_MAX_BYTES = 2097152; // 2 MB
const ENROLLFLOW_UPLOAD_DIR = __DIR__ . '/../uploads';

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['enrollflow_csrf'])) {
        $_SESSION['enrollflow_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['enrollflow_csrf'];
}

function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['enrollflow_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['enrollflow_csrf'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['enrollflow_flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function consume_flash(): ?array
{
    if (!empty($_SESSION['enrollflow_flash'])) {
        $flash = $_SESSION['enrollflow_flash'];
        unset($_SESSION['enrollflow_flash']);
        return $flash;
    }
    return null;
}

function require_step1(): void
{
    if (empty($_SESSION['enrollflow']['step1_completed'])) {
        set_flash('warning', 'Please complete Step 1 (Personal Details) before accessing Academic Information.');
        header('Location: personal-details.php');
        exit;
    }
}

function require_submitted(): void
{
    if (empty($_SESSION['enrollflow']['submitted'])) {
        if (empty($_SESSION['enrollflow']['step1_completed'])) {
            set_flash('warning', 'Please begin your registration from Step 1 (Personal Details).');
            header('Location: personal-details.php');
        } else {
            set_flash('warning', 'Please complete and submit Step 2 (Academic Details) to view your confirmation.');
            header('Location: academic-details.php');
        }
        exit;
    }
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return $bytes . ' bytes';
}

function has_application_progress(): bool
{
    return !empty($_SESSION['enrollflow']['personal'])
        || !empty($_SESSION['enrollflow']['academic'])
        || !empty($_SESSION['enrollflow']['submitted']);
}
