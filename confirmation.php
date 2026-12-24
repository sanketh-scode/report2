<?php
/**
 * EnrollFlow - Page 4: Application Success / Confirmation
 */
require_once __DIR__ . '/includes/init.php';

require_submitted();

$pageTitle  = 'Confirmation Receipt — EnrollFlow';
$activePage = 'confirmation';

$app      = $_SESSION['enrollflow'];
$personal = $app['personal'] ?? [];
$academic = $app['academic'] ?? [];
$document = $academic['document'] ?? null;

require_once __DIR__ . '/includes/header.php';
?>

<main class="workspace-main">
    <div class="container workspace-wrap">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ef-panel" id="printableApplication" aria-labelledby="confirmTitle">
            <div class="print-banner">
                <div>
                    <h2>EnrollFlow — Official Application Receipt</h2>
                    <p>VTU BCSL504 Online Student Application Portal</p>
                </div>
                <div>
                    <span>Reference No:</span>
                    <strong><?= e($app['reference_number']) ?></strong>
                </div>
            </div>

            <div class="ef-success-head">
                <div class="ef-check-badge" aria-hidden="true">&#10003;</div>
                <div>
                    <span class="ef-eyebrow">Step 3 of 3 &bull; Submission Recorded</span>
                    <h1 id="confirmTitle">Application Submitted Successfully!</h1>
                    <p>Thank you, <strong><?= e($personal['full_name'] ?? 'Applicant') ?></strong>. Keep your generated reference number below for your records.</p>
                </div>
            </div>

            <div class="ef-ref-grid">
                <div>
                    <span>Reference Number</span>
                    <strong class="ref-code"><?= e($app['reference_number']) ?></strong>
                </div>
                <div>
                    <span>Submitted On</span>
                    <strong><?= e($app['submitted_at']) ?></strong>
                </div>
                <div>
                    <span>Status</span>
                    <strong class="status-ok">Confirmed (Session Active)</strong>
                </div>
            </div>

            <div class="ef-session-note no-print">
                <strong>Session-Only Storage Notice:</strong> As required by the VTU BCSL504 lab assignment, this portal stores applicant data temporarily in PHP <code>$_SESSION</code> rather than a permanent database. Print or save a PDF before ending your session.
            </div>

            <div class="summary-block">
                <h2>Personal Information</h2>
                <dl class="summary-dl">
                    <div><dt>Full Name</dt><dd><?= e($personal['full_name'] ?? '') ?></dd></div>
                    <div><dt>Date of Birth</dt><dd><?= e($personal['dob'] ?? '') ?></dd></div>
                    <div><dt>Email Address</dt><dd><?= e($personal['email'] ?? '') ?></dd></div>
                    <div><dt>Mobile Number</dt><dd>+91 <?= e($personal['mobile'] ?? '') ?></dd></div>
                    <div><dt>Gender</dt><dd><?= e($personal['gender'] ?? '') ?></dd></div>
                    <div><dt>Nationality</dt><dd><?= e($personal['nationality'] ?? '') ?></dd></div>
                </dl>
            </div>

            <div class="summary-block">
                <h2>Academic &amp; Document Details</h2>
                <dl class="summary-dl">
                    <div class="col-2"><dt>Course Applying For</dt><dd><?= e($academic['course'] ?? '') ?></dd></div>
                    <div><dt>Highest Qualification</dt><dd><?= e($academic['qualification'] ?? '') ?></dd></div>
                    <div><dt>Year of Passing</dt><dd><?= e($academic['passing_year'] ?? '') ?></dd></div>
                    <div class="col-2"><dt>School / College Name</dt><dd><?= e($academic['institution'] ?? '') ?></dd></div>
                    <div class="col-2"><dt>Residential Address</dt><dd><?= nl2br(e($academic['address'] ?? '')) ?></dd></div>
                    <div class="col-2"><dt>Additional Information</dt><dd><?= !empty($academic['additional_info']) ? nl2br(e($academic['additional_info'])) : '<em>Not provided</em>' ?></dd></div>
                    <div class="col-2">
                        <dt>Supporting Document</dt>
                        <dd>
                            <?php if (!empty($document['original_name'])): ?>
                                <?= e($document['original_name']) ?> (<?= e(format_bytes((int)($document['size_bytes'] ?? 0))) ?> &bull; Stored as <?= e($document['stored_name']) ?>)
                            <?php else: ?>
                                <em>No document uploaded</em>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="ef-actions no-print">
                <div class="left-btns">
                    <button type="button" id="printApplicationBtn" class="btn btn-primary">Print Application</button>
                    <a href="academic-details.php" class="btn btn-outline">&larr; Back to Academic Details</a>
                </div>

                <form action="reset-session.php" method="POST" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                    <input type="hidden" name="redirect" value="start">
                    <button type="submit" class="btn btn-amber">Start New Application</button>
                </form>
            </div>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
