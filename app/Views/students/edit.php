<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Edit Student</h2>
        <p class="text-muted mb-0">Update student information and enrollment details.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students"
        class="btn btn-outline-secondary rounded-4 px-4">
        Back
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/students/update"
            enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Admission No *</label>
                    <input type="text" name="admission_no" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['admission_no'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['first_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['middle_name'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['last_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select form-select-lg rounded-4">
                        <option value="">Select gender</option>
                        <option value="male" <?= ($student['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= ($student['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female
                        </option>
                        <option value="other" <?= ($student['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['date_of_birth'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['admission_date'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>
                    <input type="text" name="blood_group" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['blood_group'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Genotype</label>
                    <input type="text" name="genotype" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['genotype'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['religion'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['nationality'] ?? 'Nigerian') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">State of Origin</label>
                    <input type="text" name="state_of_origin" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['state_of_origin'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">LGA</label>
                    <input type="text" name="lga" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['lga'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Home Address</label>
                    <textarea name="home_address" rows="3"
                        class="form-control rounded-4"><?= htmlspecialchars($student['home_address'] ?? '') ?></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Academic Session *</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4" required>
                        <?php if (!empty($currentSession)): ?>
                            <option value="<?= (int) $currentSession['id'] ?>" selected>
                                <?= htmlspecialchars($currentSession['name']) ?>
                            </option>
                        <?php else: ?>
                            <option value="">No active session</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select class</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>" <?= (int) ($student['class_level_id'] ?? 0) === (int) $level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Arm</label>
                    <select name="class_arm_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select arm</option>
                        <?php foreach ($classArms as $arm): ?>
                            <option value="<?= (int) $arm['id'] ?>" <?= (int) ($student['class_arm_id'] ?? 0) === (int) $arm['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($arm['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Roll No</label>
                    <input type="text" name="roll_no" class="form-control form-control-lg rounded-4"
                        value="<?= htmlspecialchars($student['roll_no'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Boarding Status</label>
                    <select name="boarding_status" class="form-select form-select-lg rounded-4">
                        <option value="">Select option</option>
                        <option value="day" <?= ($student['boarding_status'] ?? '') === 'day' ? 'selected' : '' ?>>Day
                        </option>
                        <option value="boarding" <?= ($student['boarding_status'] ?? '') === 'boarding' ? 'selected' : '' ?>>Boarding</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-lg rounded-4">
                        <option value="active" <?= ($student['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active
                        </option>
                        <option value="withdrawn" <?= ($student['status'] ?? '') === 'withdrawn' ? 'selected' : '' ?>>
                            Withdrawn</option>
                        <option value="suspended" <?= ($student['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>
                            Suspended</option>
                        <option value="graduated" <?= ($student['status'] ?? '') === 'graduated' ? 'selected' : '' ?>>
                            Graduated</option>
                    </select>
                </div>

                <input type="hidden" name="enrollment_status" value="active">



                <div class="col-md-4">
                    <label class="form-label">Passport Photo</label>
                    <input type="file" name="photo" class="form-control form-control-lg rounded-4"
                        accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Leave empty to keep existing photo.</small>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">
                        Update Student
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>