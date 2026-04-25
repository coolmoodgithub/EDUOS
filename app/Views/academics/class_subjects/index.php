<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Class-Subject Assignment</h2>
        <p class="text-muted mb-0">Map subjects to class levels for each session.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-subjects/create" class="btn btn-primary px-4 py-2 rounded-4">
        Assign Subject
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-subjects">
            <div class="row g-3">
                <div class="col-md-4">
                    <select name="academic_session_id" class="form-select rounded-4">
                        <option value="">All Sessions</option>
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?= (int) $session['id'] ?>" <?= (int)($filters['academic_session_id'] ?? 0) === (int)$session['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($session['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="class_level_id" class="form-select rounded-4">
                        <option value="">All Class Levels</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int)($filters['class_level_id'] ?? 0) === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="subject_id" class="form-select rounded-4">
                        <option value="">All Subjects</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int) $subject['id'] ?>" <?= (int)($filters['subject_id'] ?? 0) === (int)$subject['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-grid">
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
                        <th>Class Level</th>
                        <th>Subject</th>
                        <th>Code</th>
                        <th>Optional</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($classSubjects)): ?>
                    <?php foreach ($classSubjects as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['session_name']) ?></td>
                            <td><?= htmlspecialchars($item['class_level_name']) ?></td>
                            <td><strong><?= htmlspecialchars($item['subject_name']) ?></strong></td>
                            <td><?= htmlspecialchars($item['subject_code']) ?></td>
                            <td>
                                <span class="badge text-bg-<?= (int)($item['is_optional'] ?? 0) === 1 ? 'warning' : 'success' ?>">
                                    <?= (int)($item['is_optional'] ?? 0) === 1 ? 'Yes' : 'No' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No class-subject assignments found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>