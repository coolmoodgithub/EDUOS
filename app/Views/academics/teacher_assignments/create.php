<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Assign Teacher</h2>
        <p class="text-muted mb-0">Assign a teacher to class, arm, and subject.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/teacher-assignments" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/teacher-assignments/store">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Academic Session *</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select session</option>
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= !empty($currentSession) && (int)$currentSession['id'] === (int)$session['id'] ? 'selected' : '' ?>>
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
                            <option value="<?= (int) $term['id'] ?>"><?= htmlspecialchars($term['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Teacher/Staff *</label>
                    <select name="staff_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select teacher/staff</option>
                        <?php foreach ($staff as $member): ?>
                            <option value="<?= (int) $member['id'] ?>">
                                <?= htmlspecialchars(trim(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '') . ' (' . ($member['staff_no'] ?? '') . ')')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class Level *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select class level</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class Arm</label>
                    <select name="class_arm_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select class arm</option>
                        <?php foreach ($classArms as $arm): ?>
                            <option value="<?= (int) $arm['id'] ?>"><?= htmlspecialchars($arm['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Subject *</label>
                    <select name="subject_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int) $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Is Class Teacher?</label>
                    <select name="is_class_teacher" class="form-select form-select-lg rounded-4">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Teacher Assignment</button>
                </div>
            </div>
        </form>
    </div>
</div>