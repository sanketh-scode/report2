<?php
/**
 * EnrollFlow - Page 2: Personal Information
 */
require_once __DIR__ . '/includes/init.php';

$pageTitle  = 'Step 1: Personal Details — EnrollFlow';
$activePage = 'personal';

$saved  = $_SESSION['enrollflow']['personal'] ?? [];
$errors = [];

$formData = [
    'full_name'   => $saved['full_name'] ?? '',
    'dob'         => $saved['dob'] ?? '',
    'email'       => $saved['email'] ?? '',
    'mobile'      => $saved['mobile'] ?? '',
    'gender'      => $saved['gender'] ?? '',
    'nationality' => $saved['nationality'] ?? 'Indian',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token invalid or expired. Please submit again.';
    } else {
        $formData['full_name']   = trim((string)($_POST['full_name'] ?? ''));
        $formData['dob']         = trim((string)($_POST['dob'] ?? ''));
        $formData['email']       = trim((string)($_POST['email'] ?? ''));
        $formData['mobile']      = trim((string)($_POST['mobile'] ?? ''));
        $formData['gender']      = trim((string)($_POST['gender'] ?? ''));
        $formData['nationality'] = trim((string)($_POST['nationality'] ?? ''));

        if ($formData['full_name'] === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (mb_strlen($formData['full_name']) < 2 || mb_strlen($formData['full_name']) > 100) {
            $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
        } elseif (!preg_match("/^[a-zA-Z\s.'-]+$/u", $formData['full_name'])) {
            $errors['full_name'] = 'Use only letters, spaces, periods, hyphens, and apostrophes.';
        }

        if ($formData['dob'] === '') {
            $errors['dob'] = 'Date of birth is required.';
        } else {
            $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $formData['dob']);
            $dobErr = DateTimeImmutable::getLastErrors();
            $badParse = $dobErr !== false && ($dobErr['warning_count'] > 0 || $dobErr['error_count'] > 0);
            if (!$dobObj || $badParse || $dobObj->format('Y-m-d') !== $formData['dob']) {
                $errors['dob'] = 'Enter a valid date of birth (YYYY-MM-DD).';
            } else {
                $today = new DateTimeImmutable('today');
                if ($dobObj >= $today) {
                    $errors['dob'] = 'Date of birth must be in the past.';
                } else {
                    $age = $dobObj->diff($today)->y;
                    if ($age < 14 || $age > 85) {
                        $errors['dob'] = 'Applicant age must be between 14 and 85 years.';
                    }
                }
            }
        }

        if ($formData['email'] === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (mb_strlen($formData['email']) > 150 || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($formData['mobile'] === '') {
            $errors['mobile'] = 'Mobile number is required.';
        } elseif (!preg_match('/^\d{10}$/', $formData['mobile']) || $formData['mobile'] === '0000000000') {
            $errors['mobile'] = 'Enter exactly 10 digits for an Indian mobile number.';
        }

        if ($formData['gender'] === '') {
            $errors['gender'] = 'Please select your gender.';
        } elseif (!in_array($formData['gender'], ENROLLFLOW_GENDERS, true)) {
            $errors['gender'] = 'Invalid gender selection.';
        }

        if ($formData['nationality'] === '') {
            $errors['nationality'] = 'Nationality is required.';
        } elseif (mb_strlen($formData['nationality']) < 2 || mb_strlen($formData['nationality']) > 60 || !preg_match("/^[a-zA-Z\s\/()-]+$/u", $formData['nationality'])) {
            $errors['nationality'] = 'Enter a valid nationality.';
        }

        if (empty($errors)) {
            $_SESSION['enrollflow']['personal']        = $formData;
            $_SESSION['enrollflow']['step1_completed'] = true;

            header('Location: academic-details.php', true, 303);
            exit;
        }
    }
}

$maxDob = (new DateTimeImmutable('-14 years'))->format('Y-m-d');
$minDob = (new DateTimeImmutable('-85 years'))->format('Y-m-d');

require_once __DIR__ . '/includes/header.php';
?>

<main class="workspace-main">
    <div class="container workspace-wrap">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ef-panel" aria-labelledby="step1Title">
            <div class="ef-panel-head">
                <span class="ef-eyebrow">Step 1 of 3</span>
                <h1 id="step1Title">Personal Details</h1>
                <p>Enter your official contact and identity particulars. Fields marked with <span class="req">*</span> are mandatory.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="ef-alert ef-alert-error" role="alert">
                    <div>
                        <strong>Please correct the highlighted fields:</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?= e($errors['general']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form id="personalForm" action="personal-details.php" method="POST" novalidate class="ef-form">
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">

                <div class="ef-grid">
                    <div class="ef-field col-2 <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input type="text" id="full_name" name="full_name" value="<?= e($formData['full_name']) ?>" placeholder="e.g., Prashanth P" maxlength="100" required>
                        <span class="ef-err" id="err_full_name"><?= e($errors['full_name'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['dob']) ? 'has-error' : '' ?>">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input type="date" id="dob" name="dob" value="<?= e($formData['dob']) ?>" min="<?= e($minDob) ?>" max="<?= e($maxDob) ?>" required>
                        <span class="ef-err" id="err_dob"><?= e($errors['dob'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['nationality']) ? 'has-error' : '' ?>">
                        <label for="nationality">Nationality <span class="req">*</span></label>
                        <input type="text" id="nationality" name="nationality" list="natList" value="<?= e($formData['nationality']) ?>" placeholder="Indian" maxlength="60" required>
                        <datalist id="natList">
                            <option value="Indian">
                            <option value="NRI / OCI">
                            <option value="International">
                        </datalist>
                        <span class="ef-err" id="err_nationality"><?= e($errors['nationality'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email" id="email" name="email" value="<?= e($formData['email']) ?>" placeholder="applicant@example.com" maxlength="150" required>
                        <span class="ef-err" id="err_email"><?= e($errors['email'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['mobile']) ? 'has-error' : '' ?>">
                        <label for="mobile">Indian Mobile Number <span class="req">*</span></label>
                        <div class="phone-group">
                            <span>+91</span>
                            <input type="tel" id="mobile" name="mobile" value="<?= e($formData['mobile']) ?>" placeholder="9876543210" maxlength="10" inputmode="numeric" required>
                        </div>
                        <span class="ef-err" id="err_mobile"><?= e($errors['mobile'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['gender']) ? 'has-error' : '' ?>">
                        <label>Gender <span class="req">*</span></label>
                        <div class="gender-chips" role="radiogroup" aria-label="Gender">
                            <?php foreach (ENROLLFLOW_GENDERS as $g): ?>
                                <label class="g-chip">
                                    <input type="radio" name="gender" value="<?= e($g) ?>" <?= $formData['gender'] === $g ? 'checked' : '' ?>>
                                    <span><?= e($g) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <span class="ef-err" id="err_gender"><?= e($errors['gender'] ?? '') ?></span>
                    </div>
                </div>

                <div class="ef-actions">
                    <a href="index.php" class="btn btn-outline">&larr; Back to Overview</a>
                    <button type="submit" class="btn btn-primary">Save &amp; Continue &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
