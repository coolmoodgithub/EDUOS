<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Report Comments</h2>
        <p class="text-muted mb-0">Add class teacher and principal comments for report cards.</p>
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/result-comments">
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
                            <option value="<?= (int) $studentRow['id'] ?>" <?= !empty($student) && (int)$student['id'] === (int)$studentRow['id'] ? 'selected' : '' ?>>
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

<?php if (!empty($student)): ?>
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/result-comments/store">
            <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
            <input type="hidden" name="academic_session_id" value="<?= (int) $selectedSessionId ?>">
            <input type="hidden" name="term_id" value="<?= (int) $selectedTermId ?>">

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label">Class Teacher Comment</label>
                    <textarea name="class_teacher_comment" rows="4" class="form-control rounded-4"><?= htmlspecialchars($comment['class_teacher_comment'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Principal Comment</label>
                    <textarea name="principal_comment" rows="4" class="form-control rounded-4"><?= htmlspecialchars($comment['principal_comment'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Attendance Summary</label>
                    <textarea name="attendance_summary" rows="3" class="form-control rounded-4"><?= htmlspecialchars($comment['attendance_summary'] ?? '') ?></textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Comments</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>