<div class="topbar mb-4">
    <h2 class="mb-1 fw-bold">Result Sheet</h2>
    <p class="text-muted mb-0">Class result summary.</p>
</div>

<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Subjects</th>
                        <th>Total</th>
                        <th>Average</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($sheetRows)): ?>
                    <?php foreach ($sheetRows as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars(trim(($row['student']['first_name'] ?? '') . ' ' . ($row['student']['middle_name'] ?? '') . ' ' . ($row['student']['last_name'] ?? ''))) ?></strong></td>
                            <td><?= htmlspecialchars($row['student']['admission_no']) ?></td>
                            <td><?= (int) ($row['computed']['subject_count'] ?? 0) ?></td>
                            <td><?= htmlspecialchars(number_format((float) ($row['computed']['grand_total'] ?? 0), 2)) ?></td>
                            <td><?= htmlspecialchars(number_format((float) ($row['computed']['average'] ?? 0), 2)) ?></td>
                            <td><?= htmlspecialchars($row['computed']['overall_grade'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['computed']['overall_remark'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No results found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>