<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Add Student</h2>
        <p class="text-muted mb-0">Create a new student profile and enrollment record.</p>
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
        <form method="POST" action="<?= htmlspecialchars(app_config('app')['base']) ?>/students/store"
            enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Admission No *</label>
                    <input type="text" name="admission_no" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control form-control-lg rounded-4" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select form-select-lg rounded-4">
                        <option value="">Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control form-control-lg rounded-4">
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
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" class="form-control form-control-lg rounded-4"
                        value="<?= date('Y-m-d') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>
                    <input type="text" name="blood_group" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Genotype</label>
                    <input type="text" name="genotype" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" class="form-control form-control-lg rounded-4"
                        value="Nigerian">
                </div>

                <div class="col-md-4">
                    <label class="form-label">State of Origin</label>
                    <input type="text" name="state_of_origin" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">LGA</label>
                    <input type="text" name="lga" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-12">
                    <label class="form-label">Home Address</label>
                    <textarea name="home_address" rows="3" class="form-control rounded-4"></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Academic Session *</label>
                    <select name="academic_session_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select session</option>
                        <?php if (!empty($currentSession)): ?>
                            <option value="<?= (int) $currentSession['id'] ?>" selected>
                                <?= htmlspecialchars($currentSession['name']) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class *</label>
                    <select name="class_level_id" class="form-select form-select-lg rounded-4" required>
                        <option value="">Select class</option>
                        <?php foreach ($classLevels as $level): ?>
                            <option value="<?= (int) $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Arm</label>
                    <select name="class_arm_id" class="form-select form-select-lg rounded-4">
                        <option value="">Select arm</option>
                        <?php foreach ($classArms as $arm): ?>
                            <option value="<?= (int) $arm['id'] ?>"><?= htmlspecialchars($arm['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Roll No</label>
                    <input type="text" name="roll_no" class="form-control form-control-lg rounded-4">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Boarding Status</label>
                    <select name="boarding_status" class="form-select form-select-lg rounded-4">
                        <option value="">Select option</option>
                        <option value="day">Day</option>
                        <option value="boarding">Boarding</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-lg rounded-4">
                        <option value="active" selected>Active</option>
                        <option value="withdrawn">Withdrawn</option>
                        <option value="suspended">Suspended</option>
                        <option value="graduated">Graduated</option>
                    </select>
                </div>

                <input type="hidden" name="enrollment_status" value="active">


                <div class="col-md-4">
                    <label class="form-label">Passport Photo</label>
                    <input type="file" name="photo" class="form-control form-control-lg rounded-4"
                        accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">JPEG, PNG or WEBP. Max 2MB.</small>
                </div>



                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-4 px-5">
                        Save Student
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>