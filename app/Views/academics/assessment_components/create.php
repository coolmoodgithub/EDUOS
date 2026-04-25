<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Add Assessment Component</h2>
        <p class="text-muted mb-0">Create a reusable scoring component.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components/store">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Max Score</label>
                    <input type="number" step="0.01" name="max_score" class="form-control form-control-lg rounded-4" value="0">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="display_order" class="form-control form-control-lg rounded-4" value="0">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Is Exam?</label>
                    <select name="is_exam" class="form-select form-select-lg rounded-4">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">Save Component</button>
                </div>
            </div>
        </form>
    </div>
</div>