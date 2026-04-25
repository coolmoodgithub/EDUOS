<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Staff</h2>
        <p class="text-muted mb-0">Update staff information.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff" class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $staff['id'] ?>">

            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label">Staff No *</label>
                    <input type="text" name="staff_no" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['staff_no'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['title'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['first_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['middle_name'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['last_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select form-select-lg rounded-4">
                        <option value="">Select gender</option>
                        <option value="male" <?= ($staff['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= ($staff['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                        <option value="other" <?= ($staff['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['date_of_birth'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Employment Date</label>
                    <input type="date" name="employment_date" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['employment_date'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['email'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['phone'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Passport Photo</label>
                    <input type="file" name="photo" class="form-control form-control-lg rounded-4" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Leave empty to keep existing photo.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Staff Type</label>
                    <select name="staff_type" class="form-select form-select-lg rounded-4">
                        <option value="teaching" <?= ($staff['staff_type'] ?? '') === 'teaching' ? 'selected' : '' ?>>Teaching</option>
                        <option value="non_teaching" <?= ($staff['staff_type'] ?? '') === 'non_teaching' ? 'selected' : '' ?>>Non Teaching</option>
                        <option value="contract" <?= ($staff['staff_type'] ?? '') === 'contract' ? 'selected' : '' ?>>Contract</option>
                        <option value="temporary" <?= ($staff['staff_type'] ?? '') === 'temporary' ? 'selected' : '' ?>>Temporary</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['department'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control form-control-lg rounded-4" value="<?= htmlspecialchars($staff['designation'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-lg rounded-4">
                        <option value="active" <?= ($staff['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($staff['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="suspended" <?= ($staff['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="left" <?= ($staff['status'] ?? '') === 'left' ? 'selected' : '' ?>>Left</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control rounded-4"><?= htmlspecialchars($staff['address'] ?? '') ?></textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">
                        Update Staff
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>