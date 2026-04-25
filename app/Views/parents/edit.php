<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Parent</h2>
        <p class="text-muted mb-0">Update parent or guardian information.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/parents/update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $parent['id'] ?>">

            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label">Parent No *</label>
                    <input type="text" name="parent_no" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['parent_no'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['title'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['first_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['last_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Relationship Type</label>
                    <select name="relationship_type" class="form-select form-select-lg rounded-4">
                        <option value="">Select relationship</option>
                        <option value="father" <?= ($parent['relationship_type'] ?? '') === 'father' ? 'selected' : '' ?>>Father</option>
                        <option value="mother" <?= ($parent['relationship_type'] ?? '') === 'mother' ? 'selected' : '' ?>>Mother</option>
                        <option value="guardian" <?= ($parent['relationship_type'] ?? '') === 'guardian' ? 'selected' : '' ?>>Guardian</option>
                        <option value="uncle" <?= ($parent['relationship_type'] ?? '') === 'uncle' ? 'selected' : '' ?>>Uncle</option>
                        <option value="aunt" <?= ($parent['relationship_type'] ?? '') === 'aunt' ? 'selected' : '' ?>>Aunt</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['email'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Passport Photo</label>
                    <input type="file" name="photo" class="form-control form-control-lg rounded-4" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Leave empty to keep existing photo.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone *</label>
                    <input type="text" name="phone" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['phone'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Alternate Phone</label>
                    <input type="text" name="alternate_phone" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['alternate_phone'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-lg rounded-4">
                        <option value="active" <?= ($parent['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($parent['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Occupation</label>
                    <input type="text" name="occupation" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['occupation'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Employer</label>
                    <input type="text" name="employer" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($parent['employer'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control rounded-4"><?= htmlspecialchars($parent['address'] ?? '') ?></textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">
                        Update Parent
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>