<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Staff</h2>
        <p class="text-muted mb-0">Manage teaching and non-teaching staff records.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Staff
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success rounded-4 shadow-sm"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/staff">
            <div class="row g-3">
                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by staff no, name, email or phone"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-4">
                        <option value="">All Status</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="suspended" <?= ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="left" <?= ($filters['status'] ?? '') === 'left' ? 'selected' : '' ?>>Left</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="staff_type" class="form-select rounded-4">
                        <option value="">All Types</option>
                        <option value="teaching" <?= ($filters['staff_type'] ?? '') === 'teaching' ? 'selected' : '' ?>>Teaching</option>
                        <option value="non_teaching" <?= ($filters['staff_type'] ?? '') === 'non_teaching' ? 'selected' : '' ?>>Non Teaching</option>
                        <option value="contract" <?= ($filters['staff_type'] ?? '') === 'contract' ? 'selected' : '' ?>>Contract</option>
                        <option value="temporary" <?= ($filters['staff_type'] ?? '') === 'temporary' ? 'selected' : '' ?>>Temporary</option>
                    </select>
                </div>

                <div class="col-md-1 d-grid">
                    <button class="btn btn-dark rounded-4">Go</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Staff No</th>
                        <th>Type</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($staff)): ?>
                    <?php foreach ($staff as $member): ?>
                        <?php
                        $photo = !empty($member['photo_path'])
                            ? app_config('app')['base'] . '/../' . ltrim($member['photo_path'], '/')
                            : app_config('app')['base'] . '/assets/images/default-avatar.png';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="<?= htmlspecialchars($photo) ?>"
                                        alt="Staff Photo"
                                        style="width:48px; height:48px; object-fit:cover; border-radius:50%;"
                                    >
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars(trim(($member['first_name'] ?? '') . ' ' . ($member['middle_name'] ?? '') . ' ' . ($member['last_name'] ?? ''))) ?>
                                        </strong>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($member['staff_no'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($member['staff_type'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($member['department'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($member['designation'] ?? '-') ?></td>
                            <td>
                                <span class="badge text-bg-<?= ($member['status'] ?? '') === 'active' ? 'success' : 'secondary' ?>">
                                    <?= htmlspecialchars($member['status'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/show?id=<?= (int) $member['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-3">View</a>
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff/edit?id=<?= (int) $member['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No staff records found for the selected filters.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>