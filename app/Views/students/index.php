<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Students</h2>
        <p class="text-muted mb-0">Manage student records with search, filters, and profile access.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Student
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/students">
            <div class="row g-3">
                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by admission no or name"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-4">
                        <option value="">All Status</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="withdrawn" <?= ($filters['status'] ?? '') === 'withdrawn' ? 'selected' : '' ?>>Withdrawn</option>
                        <option value="suspended" <?= ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="graduated" <?= ($filters['status'] ?? '') === 'graduated' ? 'selected' : '' ?>>Graduated</option>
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
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <th>Arm</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <?php
                        $photo = !empty($student['photo_path'])
                            ? app_config('app')['base'] . '/../' . ltrim($student['photo_path'], '/')
                            : app_config('app')['base'] . '/assets/images/default-avatar.png';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="<?= htmlspecialchars($photo) ?>"
                                        alt="Student Photo"
                                        style="width:48px; height:48px; object-fit:cover; border-radius:50%;"
                                    >
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['middle_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
                                        </strong>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($student['admission_no']) ?></td>
                            <td><?= htmlspecialchars($student['gender'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($student['class_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($student['arm_name'] ?? '-') ?></td>
                            <td>
                                <span class="badge text-bg-<?= ($student['status'] ?? '') === 'active' ? 'success' : 'secondary' ?>">
                                    <?= htmlspecialchars($student['status'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students/show?id=<?= (int) $student['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-3">View</a>
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students/edit?id=<?= (int) $student['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No students found for the selected filters.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>