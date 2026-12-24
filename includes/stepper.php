<?php
/**
 * EnrollFlow - Horizontal Milestone Stepper Bar (Distinctive Top Stepper Layout)
 */
$appState  = $_SESSION['enrollflow'] ?? [];
$personal  = $appState['personal'] ?? [];
$step1Done = !empty($appState['step1_completed']);
$submitted = !empty($appState['submitted']);

$pct = 33;
if ($activePage === 'academic') $pct = 67;
elseif ($activePage === 'confirmation') $pct = 100;

$milestones = [
    ['key' => 'personal', 'num' => '1', 'label' => 'Personal Details', 'href' => 'personal-details.php', 'open' => true, 'done' => $step1Done && $activePage !== 'personal'],
    ['key' => 'academic', 'num' => '2', 'label' => 'Academic & Upload', 'href' => 'academic-details.php', 'open' => $step1Done, 'done' => $submitted && $activePage !== 'academic'],
    ['key' => 'confirmation', 'num' => '3', 'label' => 'Receipt & Print', 'href' => 'confirmation.php', 'open' => $submitted, 'done' => $activePage === 'confirmation'],
];
?>
<div class="milestone-bar no-print" aria-label="Application Progress">
    <div class="milestone-top">
        <div class="milestone-meta">
            <strong>Application Progress</strong>
            <?php if (!empty($personal['full_name'])): ?>
                <span>&bull; Applicant: <strong><?= e($personal['full_name']) ?></strong></span>
            <?php endif; ?>
        </div>
        <span class="milestone-pct"><?= $pct ?>% Complete</span>
    </div>
    <div class="milestone-track">
        <div class="milestone-fill" style="width: <?= $pct ?>%;"></div>
    </div>
    <div class="milestone-steps">
        <?php foreach ($milestones as $m):
            $isCur = ($activePage === $m['key']);
            $cls = $isCur ? 'is-current' : ($m['done'] ? 'is-done' : ($m['open'] ? 'is-open' : 'is-locked'));
        ?>
            <?php if ($m['open'] && !$isCur): ?>
                <a href="<?= e($m['href']) ?>" class="milestone-pill <?= $cls ?>">
            <?php else: ?>
                <div class="milestone-pill <?= $cls ?>">
            <?php endif; ?>
                <span class="m-num"><?= $m['done'] ? '✓' : e($m['num']) ?></span>
                <span><?= e($m['label']) ?></span>
            <?php if ($m['open'] && !$isCur): ?>
                </a>
            <?php else: ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
