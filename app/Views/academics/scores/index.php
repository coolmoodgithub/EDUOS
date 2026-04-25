<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Entered Scores</h2>
        <p class="text-muted mb-0">View scores entered by session, term, class, subject, and component.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/score-entry" class="btn btn-primary px-4 py-2 rounded-4">
        Enter Scores
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success rounded-4 shadow-sm"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/scores">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="academic_session_id" class="form-select rounded-4">
                        <option value="">All Sessions</option>
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= (int)($filters['academic_session_id'] ?? 0) === (int)$session['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($session['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="term_id" class="form-select rounded-4">
                        <option value="">All Terms</option>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?= (int) $term['id'] ?>" <?= (int)($filters['term_id'] ?? 0) === (int)$term['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($term['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="class_level_id" class="form-select rounded-4">
                        <option value="">All Classes</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int)($filters['class_level_id'] ?? 0) === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="subject_id" class="form-select rounded-4">
                        <option value="">All Subjects</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int) $subject['id'] ?>" <?= (int)($filters['subject_id'] ?? 0) === (int)$subject['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="assessment_component_id" class="form-select rounded-4">
                        <option value="">All Components</option>
                        <?php foreach ($components as $component): ?>
                            <option value="<?= (int) $component['id'] ?>" <?= (int)($filters['assessment_component_id'] ?? 0) === (int)$component['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($component['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-1 d-grid">
                    <button class="btn btn-dark rounded-4">Go</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Session</th>
                        <th>Term</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Component</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($scores)): ?>
                    <?php foreach ($scores as $score): ?>
                        <tr>
                            <td><?= htmlspecialchars($score['session_name']) ?></td>
                            <td><?= htmlspecialchars($score['term_name']) ?></td>
                            <td><strong><?= htmlspecialchars(trim(($score['first_name'] ?? '') . ' ' . ($score['middle_name'] ?? '') . ' ' . ($score['last_name'] ?? ''))) ?></strong></td>
                            <td><?= htmlspecialchars($score['class_level_name']) ?><?= !empty($score['class_arm_name']) ? ' - ' . htmlspecialchars($score['class_arm_name']) : '' ?></td>
                            <td><?= htmlspecialchars($score['subject_name']) ?></td>
                            <td><?= htmlspecialchars($score['component_name']) ?></td>
                            <td><?= htmlspecialchars($score['score']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No scores found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>