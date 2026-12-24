<?php
/**
 * EnrollFlow - Page 3: Academic Information & Document Upload
 */
require_once __DIR__ . '/includes/init.php';

require_step1();

$pageTitle  = 'Step 2: Academic & Documents — EnrollFlow';
$activePage = 'academic';

$saved  = $_SESSION['enrollflow']['academic'] ?? [];
$errors = [];

$formData = [
    'course'          => $saved['course'] ?? '',
    'qualification'   => $saved['qualification'] ?? '',
    'institution'     => $saved['institution'] ?? '',
    'passing_year'    => $saved['passing_year'] ?? '',
    'address'         => $saved['address'] ?? '',
    'additional_info' => $saved['additional_info'] ?? '',
    'declaration'     => !empty($saved['declaration']) ? '1' : '',
    'document'        => $saved['document'] ?? null,
];

$currentYear = (int)date('Y');
$maxPassYear = $currentYear + 1;
$minPassYear = 1970;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token invalid or expired. Please submit again.';
    } else {
        $formData['course']          = trim((string)($_POST['course'] ?? ''));
        $formData['qualification']   = trim((string)($_POST['qualification'] ?? ''));
        $formData['institution']     = trim((string)($_POST['institution'] ?? ''));
        $formData['passing_year']    = trim((string)($_POST['passing_year'] ?? ''));
        $formData['address']         = trim((string)($_POST['address'] ?? ''));
        $formData['additional_info'] = trim((string)($_POST['additional_info'] ?? ''));
        $formData['declaration']     = (isset($_POST['declaration']) && $_POST['declaration'] === '1') ? '1' : '';

        if (!empty($_POST['remove_existing_doc'])) {
            $formData['document'] = null;
        }

        if ($formData['course'] === '' || !in_array($formData['course'], ENROLLFLOW_COURSES, true)) {
            $errors['course'] = 'Please select a valid course.';
        }

        if ($formData['qualification'] === '' || !in_array($formData['qualification'], ENROLLFLOW_QUALIFICATIONS, true)) {
            $errors['qualification'] = 'Please select your highest qualification.';
        }

        if ($formData['institution'] === '' || mb_strlen($formData['institution']) < 3 || mb_strlen($formData['institution']) > 150) {
            $errors['institution'] = 'Enter your school or college name (3–150 characters).';
        }

        if ($formData['passing_year'] === '' || !preg_match('/^\d{4}$/', $formData['passing_year'])) {
            $errors['passing_year'] = 'Enter a valid 4-digit passing year.';
        } else {
            $yr = (int)$formData['passing_year'];
            if ($yr < $minPassYear || $yr > $maxPassYear) {
                $errors['passing_year'] = "Passing year must be between {$minPassYear} and {$maxPassYear}.";
            }
        }

        if ($formData['address'] === '' || mb_strlen($formData['address']) < 10 || mb_strlen($formData['address']) > 500) {
            $errors['address'] = 'Enter a complete residential address (10–500 characters).';
        }

        if (mb_strlen($formData['additional_info']) > 500) {
            $errors['additional_info'] = 'Additional information cannot exceed 500 characters.';
        }

        if ($formData['declaration'] !== '1') {
            $errors['declaration'] = 'You must accept the declaration to submit.';
        }

        $pendingUpload = null;
        if (isset($_FILES['supporting_doc']) && $_FILES['supporting_doc']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['supporting_doc'];
            $errCode = (int)$file['error'];

            if ($errCode !== UPLOAD_ERR_OK) {
                $errors['supporting_doc'] = 'File upload failed (max 2 MB allowed). Please try again.';
            } elseif (!is_uploaded_file($file['tmp_name'])) {
                $errors['supporting_doc'] = 'Invalid upload source detected.';
            } elseif ((int)$file['size'] <= 0) {
                $errors['supporting_doc'] = 'Uploaded file is empty.';
            } elseif ((int)$file['size'] > ENROLLFLOW_UPLOAD_MAX_BYTES) {
                $errors['supporting_doc'] = 'File size must not exceed 2 MB.';
            } else {
                $originalName = basename((string)$file['name']);
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];

                if (!in_array($ext, $allowedExts, true)) {
                    $errors['supporting_doc'] = 'Only PDF, JPG, JPEG, and PNG files are allowed.';
                } else {
                    $mimeType = '';
                    if (function_exists('finfo_open')) {
                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        if ($finfo !== false) {
                            $mimeType = (string)finfo_file($finfo, $file['tmp_name']);
                            finfo_close($finfo);
                        }
                    } elseif (function_exists('mime_content_type')) {
                        $mimeType = (string)mime_content_type($file['tmp_name']);
                    }

                    $mimeMap = [
                        'application/pdf' => ['pdf'],
                        'image/jpeg'      => ['jpg', 'jpeg'],
                        'image/pjpeg'     => ['jpg', 'jpeg'],
                        'image/png'       => ['png'],
                    ];

                    if (!isset($mimeMap[$mimeType]) || !in_array($ext, $mimeMap[$mimeType], true)) {
                        $errors['supporting_doc'] = 'File content does not match a valid PDF, JPG, JPEG, or PNG document.';
                    } else {
                        $pendingUpload = [
                            'tmp_name'      => $file['tmp_name'],
                            'original_name' => $originalName,
                            'size_bytes'    => (int)$file['size'],
                            'mime_type'     => $mimeType,
                            'ext'           => $ext,
                        ];
                    }
                }
            }
        }

        if (empty($errors) && $pendingUpload !== null) {
            if (!is_dir(ENROLLFLOW_UPLOAD_DIR)) {
                mkdir(ENROLLFLOW_UPLOAD_DIR, 0755, true);
            }
            $storedName = 'doc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $pendingUpload['ext'];
            $dest = ENROLLFLOW_UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;

            if (!move_uploaded_file($pendingUpload['tmp_name'], $dest)) {
                $errors['supporting_doc'] = 'Could not save uploaded document.';
            } else {
                $formData['document'] = [
                    'original_name' => $pendingUpload['original_name'],
                    'stored_name'   => $storedName,
                    'size_bytes'    => $pendingUpload['size_bytes'],
                    'mime_type'     => $pendingUpload['mime_type'],
                ];
            }
        }

        if (empty($errors)) {
            $_SESSION['enrollflow']['academic'] = [
                'course'          => $formData['course'],
                'qualification'   => $formData['qualification'],
                'institution'     => $formData['institution'],
                'passing_year'    => $formData['passing_year'],
                'address'         => $formData['address'],
                'additional_info' => $formData['additional_info'],
                'declaration'     => true,
                'document'        => $formData['document'],
            ];

            if (empty($_SESSION['enrollflow']['reference_number'])) {
                $_SESSION['enrollflow']['reference_number'] = 'EF-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3))) . '-' . random_int(100, 999);
            }
            $_SESSION['enrollflow']['submitted_at'] = date('d M Y, h:i A');
            $_SESSION['enrollflow']['submitted']    = true;

            header('Location: confirmation.php', true, 303);
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="workspace-main">
    <div class="container workspace-wrap">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ef-panel" aria-labelledby="step2Title">
            <div class="ef-panel-head">
                <span class="ef-eyebrow">Step 2 of 3</span>
                <h1 id="step2Title">Academic Information &amp; Supporting Document</h1>
                <p>Specify your desired program, academic record, and optionally attach a supporting document (PDF, JPG, JPEG, or PNG up to 2 MB).</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="ef-alert ef-alert-error" role="alert">
                    <div>
                        <strong>Please review the highlighted fields below:</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?= e($errors['general']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form id="academicForm" action="academic-details.php" method="POST" enctype="multipart/form-data" novalidate class="ef-form">
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                <input type="hidden" name="MAX_FILE_SIZE" value="<?= ENROLLFLOW_UPLOAD_MAX_BYTES ?>">

                <div class="ef-grid">
                    <div class="ef-field col-2 <?= isset($errors['course']) ? 'has-error' : '' ?>">
                        <label for="course">Course Applying For <span class="req">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">-- Select Program --</option>
                            <?php foreach (ENROLLFLOW_COURSES as $c): ?>
                                <option value="<?= e($c) ?>" <?= $formData['course'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="ef-err" id="err_course"><?= e($errors['course'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['qualification']) ? 'has-error' : '' ?>">
                        <label for="qualification">Highest Qualification <span class="req">*</span></label>
                        <select id="qualification" name="qualification" required>
                            <option value="">-- Select Qualification --</option>
                            <?php foreach (ENROLLFLOW_QUALIFICATIONS as $q): ?>
                                <option value="<?= e($q) ?>" <?= $formData['qualification'] === $q ? 'selected' : '' ?>><?= e($q) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="ef-err" id="err_qualification"><?= e($errors['qualification'] ?? '') ?></span>
                    </div>

                    <div class="ef-field <?= isset($errors['passing_year']) ? 'has-error' : '' ?>">
                        <label for="passing_year">Year of Passing <span class="req">*</span></label>
                        <input type="number" id="passing_year" name="passing_year" value="<?= e($formData['passing_year']) ?>" placeholder="<?= e((string)$currentYear) ?>" min="<?= $minPassYear ?>" max="<?= $maxPassYear ?>" required>
                        <span class="ef-err" id="err_passing_year"><?= e($errors['passing_year'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['institution']) ? 'has-error' : '' ?>">
                        <label for="institution">School / College Name <span class="req">*</span></label>
                        <input type="text" id="institution" name="institution" value="<?= e($formData['institution']) ?>" placeholder="e.g., Sir MVIT, Bengaluru" maxlength="150" required>
                        <span class="ef-err" id="err_institution"><?= e($errors['institution'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['address']) ? 'has-error' : '' ?>">
                        <label for="address">Residential Address <span class="req">*</span></label>
                        <textarea id="address" name="address" rows="3" maxlength="500" placeholder="House No., Street, City, State, PIN Code" required><?= e($formData['address']) ?></textarea>
                        <span class="ef-err" id="err_address"><?= e($errors['address'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['additional_info']) ? 'has-error' : '' ?>">
                        <label for="additional_info">Additional Information <span class="opt">(Optional)</span></label>
                        <textarea id="additional_info" name="additional_info" rows="2" maxlength="500" placeholder="Academic notes, entrance rank, or remarks"><?= e($formData['additional_info']) ?></textarea>
                        <span class="ef-err" id="err_additional_info"><?= e($errors['additional_info'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['supporting_doc']) ? 'has-error' : '' ?>">
                        <label for="supporting_doc">Supporting Document <span class="opt">(Optional &bull; PDF, JPG, JPEG, PNG &bull; Max 2 MB)</span></label>

                        <?php if (!empty($formData['document'])): ?>
                            <div class="existing-doc">
                                <span>Uploaded: <strong><?= e($formData['document']['original_name']) ?></strong> (<?= e(format_bytes((int)$formData['document']['size_bytes'])) ?>)</span>
                                <label><input type="checkbox" name="remove_existing_doc" value="1"> Remove</label>
                            </div>
                        <?php endif; ?>

                        <div class="ef-dropzone" id="uploadDropzone">
                            <input type="file" id="supporting_doc" name="supporting_doc" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="ef-file-input">
                            <div class="ef-drop-copy">
                                <strong>Choose a file or drag &amp; drop here</strong>
                                <small>Allowed: PDF, JPG, JPEG, PNG (Max 2 MB)</small>
                            </div>
                            <div class="ef-file-pill" id="selectedFileDisplay" hidden>
                                <span id="selectedFileName"></span>
                                <button type="button" id="clearSelectedFile" aria-label="Remove selected file">&times;</button>
                            </div>
                        </div>
                        <span class="ef-err" id="err_supporting_doc"><?= e($errors['supporting_doc'] ?? '') ?></span>
                    </div>

                    <div class="ef-field col-2 <?= isset($errors['declaration']) ? 'has-error' : '' ?>">
                        <label class="ef-declaration" for="declaration">
                            <input type="checkbox" id="declaration" name="declaration" value="1" <?= $formData['declaration'] === '1' ? 'checked' : '' ?> required>
                            <span><strong>Declaration <span class="req">*</span>:</strong> I declare that all details submitted in this application are true and accurate.</span>
                        </label>
                        <span class="ef-err" id="err_declaration"><?= e($errors['declaration'] ?? '') ?></span>
                    </div>
                </div>

                <div class="ef-actions">
                    <a href="personal-details.php" class="btn btn-outline">&larr; Back</a>
                    <button type="submit" class="btn btn-primary">Submit Application &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
