<?php
$photo = !empty($staff['photo_path'])
    ? app_config('app')['base'] . '/../' . ltrim($staff['photo_path'], '/')
    : app_config('app')['base'] . '/assets/images/default-avatar.png';
?>

<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Staff Profile</h2>
        <p class="text-muted mb-0">Detailed staff record overview.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/edit?id=<?= (int) $staff['id'] ?>" class="btn btn-primary rounded-4 px-4">
            Edit
        </a>
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff" class="btn btn-outline-secondary rounded-4 px-4">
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
                    alt="Staff Photo"
                    style="width:140px; height:140px; object-fit:cover; border-radius:50%;"
                    class="mb-3"
                >
                <h4 class="mb-1">
                    <?= htmlspecialchars(trim(($staff['title'] ?? '') . ' ' . ($staff['first_name'] ?? '') . ' ' . ($staff['middle_name'] ?? '') . ' ' . ($staff['last_name'] ?? ''))) ?>
                </h4>
                <div class="text-muted mb-3"><?= htmlspecialchars($staff['staff_no'] ?? '-') ?></div>
                <span class="badge text-bg-<?= ($staff['status'] ?? '') === 'active' ? 'success' : 'secondary' ?> px-3 py-2 rounded-pill">
                    <?= htmlspecialchars($staff['status'] ?? '-') ?>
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
                        <div class="fw-semibold"><?= htmlspecialchars($staff['gender'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Date of Birth</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['date_of_birth'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Email</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['email'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Phone</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['phone'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Staff Type</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['staff_type'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Employment Date</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['employment_date'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Department</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['department'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Designation</div>
                        <div class="fw-semibold"><?= htmlspecialchars($staff['designation'] ?? '-') ?></div>
                    </div>

                    <div class="col-12">
                        <div class="text-muted small">Address</div>
                        <div class="fw-semibold"><?= nl2br(htmlspecialchars($staff['address'] ?? '-')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>