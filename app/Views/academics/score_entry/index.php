<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Score Entry</h2>
        <p class="text-muted mb-0">Enter scores for registered student subjects by component.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/scores" class="btn btn-outline-secondary rounded-4 px-4">
        View Scores
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success rounded-4 shadow-sm">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/score-entry">
            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label">Academic Session</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4">
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= ((int) $selectedSessionId === (int) $session['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($session['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select term</option>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?= (int) $term['id'] ?>" <?= ((int) $selectedTermId === (int) $term['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($term['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Class Level</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select class</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= ((int) $selectedClassLevelId === (int) $level['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Class Arm</label>
                    <select name="class_arm_id" class="form-select form-select-lg rounded-4">
                        <option value="">All / None</option>
                        <?php foreach ($classArms as $arm): ?>
                            <option value="<?= (int) $arm['id'] ?>" <?= ((int) $selectedClassArmId === (int) $arm['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($arm['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Subject</label>
                    <select name="subject_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int) $subject['id'] ?>" <?= ((int) $selectedSubjectId === (int) $subject['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Assessment Component</label>
                  <select name="assessment_component_id" class="form-select form-select-lg rounded-4" onchange="this.form.submit()">
                        <option value="">Select component</option>
                        <?php foreach ($components as $component): ?>
                            <option value="<?= (int) $component['assessment_component_id'] ?>" <?= ((int) $selectedComponentId === (int) $component['assessment_component_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($component['component_name']) ?> (<?= htmlspecialchars((string) $component['max_score']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-grid align-items-end">
                    <button type="submit" class="btn btn-dark btn-lg rounded-4">Load Students</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($students) && (int) $selectedComponentId > 0): ?>
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/score-entry/store">
                <input type="hidden" name="academic_session_id" value="<?= (int) $selectedSessionId ?>">
                <input type="hidden" name="term_id" value="<?= (int) $selectedTermId ?>">
                <input type="hidden" name="class_level_id" value="<?= (int) $selectedClassLevelId ?>">
                <input type="hidden" name="class_arm_id" value="<?= (int) $selectedClassArmId ?>">
                <input type="hidden" name="subject_id" value="<?= (int) $selectedSubjectId ?>">
                <input type="hidden" name="assessment_component_id" value="<?= (int) $selectedComponentId ?>">

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th style="width: 200px;">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <?php
                                    $fullName = trim(implode(' ', array_filter([
                                        $student['first_name'] ?? '',
                                        $student['middle_name'] ?? '',
                                        $student['last_name'] ?? '',
                                    ])));
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['admission_no'] ?? '') ?></td>
                                    <td><strong><?= htmlspecialchars($fullName) ?></strong></td>
                                    <td>
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="scores[<?= (int) $student['student_id'] ?>]"
                                            class="form-control rounded-4"
                                            placeholder="Enter score"
                                        >
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Scores</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>