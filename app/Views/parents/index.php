<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Parents</h2>
        <p class="text-muted mb-0">Manage parent and guardian records.</p>
    </div>

    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents/create" class="btn btn-primary px-4 py-2 rounded-4">
        Add Parent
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
        <form method="GET" action="<?= htmlspecialchars(app_config('app')['base']) ?>/parents">
            <div class="row g-3">
                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control rounded-4"
                        placeholder="Search by parent no, name, email or phone"
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-4">
                        <option value="">All Status</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="relationship_type" class="form-select rounded-4">
                        <option value="">All Relationships</option>
                        <option value="father" <?= ($filters['relationship_type'] ?? '') === 'father' ? 'selected' : '' ?>>Father</option>
                        <option value="mother" <?= ($filters['relationship_type'] ?? '') === 'mother' ? 'selected' : '' ?>>Mother</option>
                        <option value="guardian" <?= ($filters['relationship_type'] ?? '') === 'guardian' ? 'selected' : '' ?>>Guardian</option>
                        <option value="uncle" <?= ($filters['relationship_type'] ?? '') === 'uncle' ? 'selected' : '' ?>>Uncle</option>
                        <option value="aunt" <?= ($filters['relationship_type'] ?? '') === 'aunt' ? 'selected' : '' ?>>Aunt</option>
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
                        <th>Parent</th>
                        <th>Parent No</th>
                        <th>Relationship</th>
                        <th>Phone</th>
                        <th>Occupation</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($parents)): ?>
                    <?php foreach ($parents as $parent): ?>
                        <?php
                        $photo = !empty($parent['photo_path'])
                            ? app_config('app')['base'] . '/../' . ltrim($parent['photo_path'], '/')
                            : app_config('app')['base'] . '/assets/images/default-avatar.png';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="<?= htmlspecialchars($photo) ?>"
                                        alt="Parent Photo"
                                        style="width:48px; height:48px; object-fit:cover; border-radius:50%;"
                                    >
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars(trim(($parent['title'] ?? '') . ' ' . ($parent['first_name'] ?? '') . ' ' . ($parent['last_name'] ?? ''))) ?>
                                        </strong>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($parent['parent_no'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($parent['relationship_type'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($parent['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($parent['occupation'] ?? '-') ?></td>
                            <td>
                                <span class="badge text-bg-<?= ($parent['status'] ?? '') === 'active' ? 'success' : 'secondary' ?>">
                                    <?= htmlspecialchars($parent['status'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents/show?id=<?= (int) $parent['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-3">View</a>
                                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents/edit?id=<?= (int) $parent['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No parent records found for the selected filters.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>