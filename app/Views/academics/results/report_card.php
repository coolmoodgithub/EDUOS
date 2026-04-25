<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Report Card</h2>
        <p class="text-muted mb-0">Student term performance summary.</p>
    </div>

 <div class="d-flex gap-2">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results/report-card-print?student_id=<?= (int) $student['id'] ?>&academic_session_id=<?= (int) ($_GET['academic_session_id'] ?? 0) ?>&term_id=<?= (int) ($_GET['term_id'] ?? 0) ?>" class="btn btn-dark rounded-4 px-4" target="_blank">
        Print Version
    </a>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>
</div>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="text-muted small">Student Name</div>
                <div class="fw-semibold"><?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['middle_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
            </div>

            <div class="col-md-3">
                <div class="text-muted small">Admission No</div>
                <div class="fw-semibold"><?= htmlspecialchars($student['admission_no'] ?? '-') ?></div>
            </div>

            <div class="col-md-3">
                <div class="text-muted small">Class</div>
                <div class="fw-semibold"><?= htmlspecialchars($student['class_level_name'] ?? '-') ?><?= !empty($student['class_arm_name']) ? ' - ' . htmlspecialchars($student['class_arm_name']) : '' ?></div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small">Subjects Offered</div>
                <div class="fw-semibold"><?= (int) ($computed['subject_count'] ?? 0) ?></div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small">Average</div>
                <div class="fw-semibold"><?= htmlspecialchars(number_format((float) ($computed['average'] ?? 0), 2)) ?></div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small">Position</div>
                <div class="fw-semibold"><?= !empty($position) ? (int) $position : '-' ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($computed['subjects'])): ?>
                    <?php foreach ($computed['subjects'] as $subject): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($subject['subject_name']) ?></strong></td>
                            <td><?= htmlspecialchars(number_format((float) ($subject['total'] ?? 0), 2)) ?></td>
                            <td><?= htmlspecialchars($subject['grade'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($subject['remark'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">No subject results available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Grand Total</div>
                <h3 class="fw-bold"><?= htmlspecialchars(number_format((float) ($computed['grand_total'] ?? 0), 2)) ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Overall Grade</div>
                <h3 class="fw-bold"><?= htmlspecialchars($computed['overall_grade'] ?? '-') ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Overall Remark</div>
                <h3 class="fw-bold"><?= htmlspecialchars($computed['overall_remark'] ?? '-') ?></h3>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($behaviorRatings)): ?>
<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-semibold mb-3">Behavior Ratings</h5>
        <div class="row g-4">
            <?php foreach ($behaviorRatings as $rating): ?>
                <div class="col-md-4">
                    <div class="text-muted small"><?= htmlspecialchars($rating['trait_name']) ?></div>
                    <div class="fw-semibold"><?= htmlspecialchars($rating['rating'] ?? '-') ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">Class Teacher Comment</h5>
                <p class="mb-0"><?= nl2br(htmlspecialchars($reportComment['teacher_comment'] ?? 'No comment available.')) ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">Principal Comment</h5>
                <p class="mb-0"><?= nl2br(htmlspecialchars($reportComment['principal_comment'] ?? 'No comment available.')) ?></p>
            </div>
        </div>
    </div>
</div>