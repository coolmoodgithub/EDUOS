<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Register Student Subjects</h2>
        <p class="text-muted mb-0">Select a class and student, then register subjects.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations/create">
            <div class="row g-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Academic Session</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4">
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= (int)$selectedSessionId === (int)$session['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($session['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-3">
                    <label class="form-label">Class Arm</label>
                    <select name="class_arm_id" class="form-select form-select-lg rounded-4">
                        <option value="">All / None</option>
                        <?php foreach ($classArms as $arm): ?>
                            <option value="<?= (int) $arm['id'] ?>" <?= (int)$selectedClassArmId === (int)$arm['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($arm['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 d-grid">
                    <button class="btn btn-dark btn-lg rounded-4">Load Students & Subjects</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($students) && !empty($subjects)): ?>
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations/store">
            <input type="hidden" name="academic_session_id" value="<?= (int) $selectedSessionId ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Term *</label>
                    <select name="term_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select term</option>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?= (int) $term['id'] ?>"><?= htmlspecialchars($term['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class Level *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <?php foreach ($classLevels as $level): ?>
                            <?php if ((int)$selectedClassLevelId === (int)$level['id']): ?>
                                <option value="<?= (int) $level['id'] ?>" selected><?= htmlspecialchars($level['name']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Student *</label>
                    <select name="student_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= (int) $student['id'] ?>">
                                <?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '') . ' - ' . ($student['admission_no'] ?? ''))) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Subjects *</label>
                    <div class="row g-3">
                        <?php foreach ($subjects as $subject): ?>
                            <div class="col-md-4">
                                <div class="form-check border rounded-4 p-3">
                                    <input class="form-check-input" type="checkbox" name="subject_ids[]" value="<?= (int) $subject['subject_id'] ?>" id="subject_<?= (int) $subject['subject_id'] ?>">
                                    <label class="form-check-label ms-2" for="subject_<?= (int) $subject['subject_id'] ?>">
                                        <strong><?= htmlspecialchars($subject['name']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= htmlspecialchars($subject['code']) ?><?= (int)($subject['is_optional'] ?? 0) === 1 ? ' • Optional' : '' ?></small>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Registration</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>