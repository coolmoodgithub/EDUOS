<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Add Class Arm</h2>
        <p class="text-muted mb-0">Create a class arm under a class level.</p>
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
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms/store">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Class Level *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select class level</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Arm Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Class Arm</button>
                </div>
            </div>
        </form>
    </div>
</div>