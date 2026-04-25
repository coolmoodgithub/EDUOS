<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Class Levels</h2>
        <p class="text-muted mb-0">Manage class levels across school sections.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Class Level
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels">
            <div class="row g-3">
                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by class level name or code"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="section" class="form-select rounded-4">
                        <option value="">All Sections</option>
                        <option value="creche" <?= ($filters['section'] ?? '') === 'creche' ? 'selected' : '' ?>>Creche</option>
                        <option value="nursery" <?= ($filters['section'] ?? '') === 'nursery' ? 'selected' : '' ?>>Nursery</option>
                        <option value="primary" <?= ($filters['section'] ?? '') === 'primary' ? 'selected' : '' ?>>Primary</option>
                        <option value="junior_secondary" <?= ($filters['section'] ?? '') === 'junior_secondary' ? 'selected' : '' ?>>Junior Secondary</option>
                        <option value="senior_secondary" <?= ($filters['section'] ?? '') === 'senior_secondary' ? 'selected' : '' ?>>Senior Secondary</option>
                        <option value="other" <?= ($filters['section'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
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
                        <th>Section</th>
                        <th>Rank</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($classLevels)): ?>
                    <?php foreach ($classLevels as $level): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($level['name']) ?></strong></td>
                            <td><?= htmlspecialchars($level['code']) ?></td>
                            <td><?= htmlspecialchars($level['section']) ?></td>
                            <td><?= (int) ($level['rank_order'] ?? 0) ?></td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels/edit?id=<?= (int) $level['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No class levels found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>