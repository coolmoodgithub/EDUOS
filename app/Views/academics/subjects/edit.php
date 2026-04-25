<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Subject</h2>
        <p class="text-muted mb-0">Update subject details.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects/update">
            <input type="hidden" name="id" value="<?= (int) $subject['id'] ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Subject Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($subject['name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Subject Code *</label>
                    <input type="text" name="code" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($subject['code'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Subject Group</label>
                    <input type="text" name="subject_group" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($subject['subject_group'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Core Subject</label>
                    <select name="is_core" class="form-select form-select-lg rounded-4">
                        <option value="1" <?= (int)($subject['is_core'] ?? 0) === 1 ? 'selected' : '' ?>>Yes</option>
                        <option value="0" <?= (int)($subject['is_core'] ?? 0) === 0 ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Update Subject</button>
                </div>
            </div>
        </form>
    </div>
</div>