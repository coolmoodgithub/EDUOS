<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Add Term Assessment Config</h2>
        <p class="text-muted mb-0">Configure an assessment component for a term and class.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/term-assessment-configs" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/term-assessment-configs/store">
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
                        <option value="">Select class level</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Subject</label>
                    <select name="subject_id" class="form-select form-select-lg rounded-4">
                        <option value="">All Subjects / General</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int) $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Assessment Component *</label>
                    <select name="assessment_component_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select component</option>
                        <?php foreach ($components as $component): ?>
                            <option value="<?= (int) $component['id'] ?>">
                                <?= htmlspecialchars($component['name']) ?> (<?= htmlspecialchars($component['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Max Score</label>
                    <input type="number" step="0.01" name="max_score" class="form-control form-control-lg rounded-4" value="0">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="display_order" class="form-control form-control-lg rounded-4" value="0">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Config</button>
                </div>
            </div>
        </form>
    </div>
</div>