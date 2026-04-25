
<div class="row g-4">
    <?php
$photo = !empty($student['photo_path'])
    ? app_config('app')['base'] . '/../' . ltrim($student['photo_path'], '/')
    : app_config('app')['base'] . '/assets/images/default-avatar.png';
?>

<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Student Profile</h2>
        <p class="text-muted mb-0">Detailed student record overview.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students/edit?id=<?= (int) $student['id'] ?>" class="btn btn-primary rounded-4 px-4">
            Edit
        </a>
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students" class="btn btn-outline-secondary rounded-4 px-4">
            Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <img
                    src="<?= htmlspecialchars($photo) ?>"
                    alt="Student Photo"
                    style="width:140px; height:140px; object-fit:cover; border-radius:50%;"
                    class="mb-3"
                >
                <h4 class="mb-1">
                    <?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['middle_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
                </h4>
                <div class="text-muted mb-3"><?= htmlspecialchars($student['admission_no'] ?? '-') ?></div>
                <span class="badge text-bg-<?= ($student['status'] ?? '') === 'active' ? 'success' : 'secondary' ?> px-3 py-2 rounded-pill">
                    <?= htmlspecialchars($student['status'] ?? '-') ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Gender</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['gender'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Date of Birth</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['date_of_birth'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Email</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['email'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Phone</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['phone'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Class</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['class_name'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Arm</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['arm_name'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Admission Date</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['admission_date'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Nationality</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['nationality'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">State of Origin</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['state_of_origin'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">LGA</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['lga'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Blood Group</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['blood_group'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Genotype</div>
                        <div class="fw-semibold"><?= htmlspecialchars($student['genotype'] ?? '-') ?></div>
                    </div>

                    <div class="col-12">
                        <div class="text-muted small">Home Address</div>
                        <div class="fw-semibold"><?= nl2br(htmlspecialchars($student['home_address'] ?? '-')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>