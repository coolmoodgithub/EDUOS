<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Class Arm</h2>
        <p class="text-muted mb-0">Update class arm details.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms/update">
            <input type="hidden" name="id" value="<?= (int) $classArm['id'] ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Class Level *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int)($classArm['class_level_id'] ?? 0) === (int)$level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Arm Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($classArm['name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($classArm['code'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($classArm['capacity'] ?? '') ?>">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Update Class Arm</button>
                </div>
            </div>
        </form>
    </div>
</div>