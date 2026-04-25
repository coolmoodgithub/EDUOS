<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Class Level</h2>
        <p class="text-muted mb-0">Update class level details.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels/update">
            <input type="hidden" name="id" value="<?= (int) $classLevel['id'] ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($classLevel['name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($classLevel['code'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Section *</label>
                    <select name="section" class="form-select form-select-lg rounded-4" required>
                        <option value="creche" <?= ($classLevel['section'] ?? '') === 'creche' ? 'selected' : '' ?>>Creche</option>
                        <option value="nursery" <?= ($classLevel['section'] ?? '') === 'nursery' ? 'selected' : '' ?>>Nursery</option>
                        <option value="primary" <?= ($classLevel['section'] ?? '') === 'primary' ? 'selected' : '' ?>>Primary</option>
                        <option value="junior_secondary" <?= ($classLevel['section'] ?? '') === 'junior_secondary' ? 'selected' : '' ?>>Junior Secondary</option>
                        <option value="senior_secondary" <?= ($classLevel['section'] ?? '') === 'senior_secondary' ? 'selected' : '' ?>>Senior Secondary</option>
                        <option value="other" <?= ($classLevel['section'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Rank Order</label>
                    <input type="number" name="rank_order" class="form-control form-control-lg rounded-4" value="<?= (int) ($classLevel['rank_order'] ?? 0) ?>">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Update Class Level</button>
                </div>
            </div>
        </form>
    </div>
</div>