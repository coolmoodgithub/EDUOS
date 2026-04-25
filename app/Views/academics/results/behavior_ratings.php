<?php
$ratingsMap = [];
foreach (($ratings ?? []) as $rating) {
   $ratingsMap[$rating['behavior_trait_id']] = $rating['rating'];
}
?>

<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Behavior Ratings</h2>
        <p class="text-muted mb-0">Record psychomotor/affective style ratings for report cards.</p>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success rounded-4 shadow-sm"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/behavior-ratings">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Academic Session</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4">
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= (int)$selectedSessionId === (int)$session['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($session['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select term</option>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?= (int) $term['id'] ?>" <?= (int)$selectedTermId === (int)$term['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($term['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class Level</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select class</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int)$selectedClassLevelId === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-9">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select student</option>
                        <?php foreach ($students as $studentRow): ?>
                            <option value="<?= (int) $studentRow['id'] ?>" <?= (int)$selectedStudentId === (int)$studentRow['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars(trim(($studentRow['first_name'] ?? '') . ' ' . ($studentRow['last_name'] ?? '') . ' - ' . ($studentRow['admission_no'] ?? ''))) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 d-grid align-items-end">
                    <button class="btn btn-dark btn-lg rounded-4">Load Student</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedStudentId > 0 && !empty($traits)): ?>
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/behavior-ratings/store">
            <input type="hidden" name="student_id" value="<?= (int) $selectedStudentId ?>">
            <input type="hidden" name="academic_session_id" value="<?= (int) $selectedSessionId ?>">
            <input type="hidden" name="term_id" value="<?= (int) $selectedTermId ?>">

            <div class="row g-4">
                <?php foreach ($traits as $trait): ?>
                    <div class="col-md-4">
                        <label class="form-label"><?= htmlspecialchars($trait['name']) ?></label>
                        <input
                            type="text"
                            name="ratings[<?= (int) $trait['id'] ?>]"
                            class="form-control form-control-lg rounded-4"
                            value="<?= htmlspecialchars($ratingsMap[$trait['id']] ?? '') ?>"
                            placeholder="e.g. Excellent / 4 / A"
                        >
                    </div>
                <?php endforeach; ?>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Ratings</button>
                </div>
            </div>
        </form>
    </div>

<?php if ($selectedStudentId > 0 && empty($traits)): ?>
    <div class="alert alert-warning rounded-4 shadow-sm">
        No behavior traits found for this school. Please create or seed behavior traits first.
    </div>
<?php endif; ?>



</div>
<?php endif; ?>