<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Subjects</h2>
        <p class="text-muted mb-0">Manage school subjects and their groups.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Subject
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects">
            <div class="row g-3">
                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by subject name, code or group"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="is_core" class="form-select rounded-4">
                        <option value="">All Subjects</option>
                        <option value="1" <?= (string)($filters['is_core'] ?? '') === '1' ? 'selected' : '' ?>>Core Only</option>
                        <option value="0" <?= (string)($filters['is_core'] ?? '') === '0' ? 'selected' : '' ?>>Non-Core Only</option>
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
                        <th>Name</th>
                        <th>Code</th>
                        <th>Group</th>
                        <th>Core</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($subject['name']) ?></strong></td>
                            <td><?= htmlspecialchars($subject['code']) ?></td>
                            <td><?= htmlspecialchars($subject['subject_group'] ?? '-') ?></td>
                            <td>
                                <span class="badge text-bg-<?= (int)($subject['is_core'] ?? 0) === 1 ? 'success' : 'secondary' ?>">
                                    <?= (int)($subject['is_core'] ?? 0) === 1 ? 'Yes' : 'No' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects/edit?id=<?= (int) $subject['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No subjects found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>