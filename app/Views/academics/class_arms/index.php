<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Class Arms</h2>
        <p class="text-muted mb-0">Manage arms under each class level.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Class Arm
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms">
            <div class="row g-3">
                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by arm name, code or class level"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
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
                        <th>Class Level</th>
                        <th>Arm Name</th>
                        <th>Code</th>
                        <th>Capacity</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($classArms)): ?>
                    <?php foreach ($classArms as $arm): ?>
                        <tr>
                            <td><?= htmlspecialchars($arm['class_level_name'] ?? '-') ?></td>
                            <td><strong><?= htmlspecialchars($arm['name']) ?></strong></td>
                            <td><?= htmlspecialchars($arm['code']) ?></td>
                            <td><?= htmlspecialchars($arm['capacity'] ?? '-') ?></td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms/edit?id=<?= (int) $arm['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No class arms found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>