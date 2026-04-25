<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Results</h2>
        <p class="text-muted mb-0">Compute class results and generate student report cards.</p>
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results/compute">
            <div class="row g-4 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Academic Session</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4">
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= (int)($selectedSessionId ?? 0) === (int)$session['id'] ? 'selected' : '' ?>>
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
                            <option value="<?= (int) $term['id'] ?>" <?= (int)($selectedTermId ?? 0) === (int)$term['id'] ? 'selected' : '' ?>>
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
                            <option value="<?= (int) $level['id'] ?>" <?= (int)($selectedClassLevelId ?? 0) === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Compute Results</button>

                    <?php if (!empty($selectedSessionId) && !empty($selectedTermId) && !empty($selectedClassLevelId)): ?>
                        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results/sheet?academic_session_id=<?= (int)$selectedSessionId ?>&term_id=<?= (int)$selectedTermId ?>&class_level_id=<?= (int)$selectedClassLevelId ?>" class="btn btn-outline-dark btn-lg rounded-4 px-5">
                            View Result Sheet
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="row g-4 mb-4">
    <div class="col-md-6">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/behavior-ratings" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Behavior Ratings</h5>
                    <p class="text-muted mb-0">Manage psychomotor and affective ratings for report cards.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/result-comments" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Report Comments</h5>
                    <p class="text-muted mb-0">Save teacher and principal comments for each student's report.</p>
                </div>
            </div>
        </a>
    </div>
</div>


<?php if (!empty($resultRows)): ?>
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Subjects</th>
                        <th>Grand Total</th>
                        <th>Average</th>
                        <th>Overall Grade</th>
                        <th>Remark</th>
                        <th class="text-end">Report Card</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($resultRows as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars(trim(($row['student']['first_name'] ?? '') . ' ' . ($row['student']['middle_name'] ?? '') . ' ' . ($row['student']['last_name'] ?? ''))) ?></strong></td>
                        <td><?= htmlspecialchars($row['student']['admission_no']) ?></td>
                        <td><?= (int) ($row['computed']['subject_count'] ?? 0) ?></td>
                        <td><?= htmlspecialchars(number_format((float) ($row['computed']['grand_total'] ?? 0), 2)) ?></td>
                        <td><?= htmlspecialchars(number_format((float) ($row['computed']['average'] ?? 0), 2)) ?></td>
                        <td><strong><?= htmlspecialchars($row['computed']['overall_grade'] ?? '-') ?></strong></td>
                        <td><?= htmlspecialchars($row['computed']['overall_remark'] ?? '-') ?></td>
                        <td class="text-end">
                            <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results/report-card?student_id=<?= (int)$row['student']['student_id'] ?>&academic_session_id=<?= (int)$selectedSessionId ?>&term_id=<?= (int)$selectedTermId ?>" class="btn btn-sm btn-outline-primary rounded-3">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>