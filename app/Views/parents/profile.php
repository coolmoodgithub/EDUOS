<?php
$photo = !empty($parent['photo_path'])
    ? app_config('app')['base'] . '/../' . ltrim($parent['photo_path'], '/')
    : app_config('app')['base'] . '/assets/images/default-avatar.png';
?>

<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Parent Profile</h2>
        <p class="text-muted mb-0">Detailed parent or guardian record overview.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents/edit?id=<?= (int) $parent['id'] ?>" class="btn btn-primary rounded-4 px-4">
            Edit
        </a>
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents" class="btn btn-outline-secondary rounded-4 px-4">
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
                    alt="Parent Photo"
                    style="width:140px; height:140px; object-fit:cover; border-radius:50%;"
                    class="mb-3"
                >
                <h4 class="mb-1">
                    <?= htmlspecialchars(trim(($parent['title'] ?? '') . ' ' . ($parent['first_name'] ?? '') . ' ' . ($parent['last_name'] ?? ''))) ?>
                </h4>
                <div class="text-muted mb-3"><?= htmlspecialchars($parent['parent_no'] ?? '-') ?></div>
                <span class="badge text-bg-<?= ($parent['status'] ?? '') === 'active' ? 'success' : 'secondary' ?> px-3 py-2 rounded-pill">
                    <?= htmlspecialchars($parent['status'] ?? '-') ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Relationship Type</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['relationship_type'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Email</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['email'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Phone</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['phone'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Alternate Phone</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['alternate_phone'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Occupation</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['occupation'] ?? '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Employer</div>
                        <div class="fw-semibold"><?= htmlspecialchars($parent['employer'] ?? '-') ?></div>
                    </div>

                    <div class="col-12">
                        <div class="text-muted small">Address</div>
                        <div class="fw-semibold"><?= nl2br(htmlspecialchars($parent['address'] ?? '-')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>