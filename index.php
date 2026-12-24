<?php
/**
 * EnrollFlow - Page 1: Welcome / Application Landing Page
 */
require_once __DIR__ . '/includes/init.php';

$pageTitle  = 'EnrollFlow — Seamless Student Admissions';
$activePage = 'home';

$step1Done = !empty($_SESSION['enrollflow']['step1_completed']);
$submitted = !empty($_SESSION['enrollflow']['submitted']);

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Centered Editorial Hero -->
    <section class="ef-hero">
        <div class="container ef-hero-inner">
            <span class="ef-pill">Academic Cycle <?= date('Y') ?>–<?= date('y') + 1 ?> &bull; Online Admissions Open</span>
            <h1>Seamless Student Admissions, <span class="text-terracotta">Step by Step.</span></h1>
            <p class="ef-hero-lead">
                Welcome to <strong>EnrollFlow</strong>. Complete your university registration in three clear, session-protected stages — enter personal details, attach academic records, and print an instant confirmation receipt.
            </p>

            <div class="ef-hero-cta">
                <?php if ($submitted): ?>
                    <a href="confirmation.php" class="btn btn-primary btn-lg">View Confirmation Receipt &rarr;</a>
                    <form action="reset-session.php" method="POST" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                        <input type="hidden" name="redirect" value="start">
                        <button type="submit" class="btn btn-outline btn-lg">Start New Application</button>
                    </form>
                <?php elseif ($step1Done): ?>
                    <a href="academic-details.php" class="btn btn-primary btn-lg">Continue to Step 2 &rarr;</a>
                    <a href="personal-details.php" class="btn btn-outline btn-lg">Edit Step 1</a>
                <?php else: ?>
                    <a href="personal-details.php" class="btn btn-primary btn-lg" id="startApplicationBtn">Start Application &rarr;</a>
                    <a href="#stages" class="btn btn-outline btn-lg">Explore 3-Step Flow</a>
                <?php endif; ?>
            </div>

            <!-- Horizontal 3-Stage Process Ribbon -->
            <div class="ef-ribbon" id="stages">
                <div class="ribbon-item">
                    <span class="ribbon-num">01</span>
                    <div>
                        <h3>Personal Information</h3>
                        <p>Full name, DOB, email, 10-digit Indian mobile, gender &amp; nationality.</p>
                    </div>
                </div>
                <div class="ribbon-item">
                    <span class="ribbon-num">02</span>
                    <div>
                        <h3>Academic &amp; Documents</h3>
                        <p>Program selection, qualification, passing year &amp; 2 MB PDF/JPG/PNG upload.</p>
                    </div>
                </div>
                <div class="ribbon-item">
                    <span class="ribbon-num">03</span>
                    <div>
                        <h3>Instant Confirmation</h3>
                        <p>PHP-generated reference number &amp; clean print-ready summary.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Bento Grid -->
    <section class="ef-section ef-section-muted">
        <div class="container">
            <div class="ef-sec-head">
                <span class="ef-eyebrow">Portal Highlights</span>
                <h2>Why Register Online with EnrollFlow</h2>
            </div>

            <div class="bento-2x2">
                <article class="ef-card">
                    <div class="ef-card-badge">Validation</div>
                    <h3>Server &amp; Client Accuracy</h3>
                    <p>jQuery 3.7.1 checks input formats immediately while PHP 8+ enforces strict server-side validation and preserves entered data on error.</p>
                </article>
                <article class="ef-card">
                    <div class="ef-card-badge">Sessions</div>
                    <h3>Protected Step Sequence</h3>
                    <p>PHP Sessions track your registration state across pages and prevent skipping ahead before required details are verified.</p>
                </article>
                <article class="ef-card">
                    <div class="ef-card-badge">Uploads</div>
                    <h3>MIME-Checked File Vault</h3>
                    <p>Supports optional PDF, JPG, JPEG, and PNG uploads up to 2 MB with randomized filenames and script-blocked <code>uploads/</code> storage.</p>
                </article>
                <article class="ef-card">
                    <div class="ef-card-badge">Receipt</div>
                    <h3>Clean Print Summary</h3>
                    <p>Receive a unique reference ID via Post-Redirect-Get and print a clean, official summary without duplicate form submissions.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Support -->
    <section class="ef-section">
        <div class="container">
            <div class="ef-support-box">
                <div>
                    <span class="ef-eyebrow">Admissions Helpdesk</span>
                    <h2>Questions Before Applying?</h2>
                    <p>Reach our admissions team Monday through Saturday, 9:00 AM – 5:30 PM IST.</p>
                </div>
                <div class="ef-support-details">
                    <div><span>Email</span><strong><a href="mailto:admissions@enrollflow.edu.in">admissions@enrollflow.edu.in</a></strong></div>
                    <div><span>Phone</span><strong>+91 80 4123 9876</strong></div>
                    <div><span>Location</span><strong>Bengaluru, Karnataka</strong></div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
