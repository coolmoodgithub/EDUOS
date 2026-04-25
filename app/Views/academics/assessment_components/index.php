<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Assessment Components</h2>
        <p class="text-muted mb-0">Manage reusable assessment items for scoring and results.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Component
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components">
            <div class="row g-3">
                <div class="col-md-9">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by component name or code"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-2">
                    <select name="is_exam" class="form-select rounded-4">
                        <option value="">All Types</option>
                        <option value="1" <?= (string)($filters['is_exam'] ?? '') === '1' ? 'selected' : '' ?>>Exam Only</option>
                        <option value="0" <?= (string)($filters['is_exam'] ?? '') === '0' ? 'selected' : '' ?>>Non-Exam Only</option>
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
                        <th>Max Score</th>
                        <th>Order</th>
                        <th>Exam</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($components)): ?>
                    <?php foreach ($components as $component): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($component['name']) ?></strong></td>
                            <td><?= htmlspecialchars($component['code']) ?></td>
                            <td><?= htmlspecialchars($component['max_score']) ?></td>
                            <td><?= (int) ($component['display_order'] ?? 0) ?></td>
                            <td>
                                <span class="badge text-bg-<?= (int)($component['is_exam'] ?? 0) === 1 ? 'success' : 'secondary' ?>">
                                    <?= (int)($component['is_exam'] ?? 0) === 1 ? 'Yes' : 'No' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components/edit?id=<?= (int) $component['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No assessment components found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>