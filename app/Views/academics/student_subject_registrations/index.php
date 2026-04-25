<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Student Subject Registrations</h2>
        <p class="text-muted mb-0">View and filter registered student subjects.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations/create" class="btn btn-primary px-4 py-2 rounded-4">
        Register Subjects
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations">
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

                <div class="col-md-3">
                    <select name="class_level_id" class="form-select rounded-4">
                        <option value="">All Classes</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int)($filters['class_level_id'] ?? 0) === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="student_id" class="form-select rounded-4">
                        <option value="">All Students</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= (int) $student['id'] ?>" <?= (int)($filters['student_id'] ?? 0) === (int)$student['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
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
                        <th>Admission No</th>
                        <th>Class</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($registrations)): ?>
                    <?php foreach ($registrations as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['session_name']) ?></td>
                            <td><?= htmlspecialchars($item['term_name']) ?></td>
                            <td><strong><?= htmlspecialchars(trim(($item['first_name'] ?? '') . ' ' . ($item['middle_name'] ?? '') . ' ' . ($item['last_name'] ?? ''))) ?></strong></td>
                            <td><?= htmlspecialchars($item['admission_no']) ?></td>
                            <td><?= htmlspecialchars($item['class_level_name']) ?></td>
                            <td><?= htmlspecialchars($item['subject_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No student subject registrations found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>