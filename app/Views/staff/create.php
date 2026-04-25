<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Add Staff</h2>
        <p class="text-muted mb-0">Create a new staff record.</p>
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
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/store" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label">Staff No *</label>
                    <input type="text" name="staff_no" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-3">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select form-select-lg rounded-4">
                        <option value="">Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Employment Date</label>
                    <input type="date" name="employment_date" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Passport Photo</label>
                    <input type="file" name="photo" class="form-control form-control-lg rounded-4" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">JPEG, PNG or WEBP. Max 2MB.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Staff Type</label>
                    <select name="staff_type" class="form-select form-select-lg rounded-4">
                        <option value="teaching">Teaching</option>
                        <option value="non_teaching">Non Teaching</option>
                        <option value="contract">Contract</option>
                        <option value="temporary">Temporary</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-lg rounded-4">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                        <option value="left">Left</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control rounded-4"></textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">
                        Save Staff
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>