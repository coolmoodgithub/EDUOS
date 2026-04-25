
<?php

$activeSessionName = $stats['active_session']['name'] ?? 'No active session';
?>

<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Dashboard</h2>
        <p class="text-muted mb-0">
            Welcome back, <?= htmlspecialchars($user['username'] ?? $user['email'] ?? 'User') ?>
        </p>
    </div>

    <div class="text-end">
        <div class="fw-semibold"><?= htmlspecialchars($activeSessionName) ?></div>
        <div class="muted-small">Current Academic Session</div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-label">Total Students</div>
                <h3 class="stat-value"><?= number_format((int) ($stats['total_students'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-label">Total Staff</div>
                <h3 class="stat-value"><?= number_format((int) ($stats['total_staff'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-label">Total Parents</div>
                <h3 class="stat-value"><?= number_format((int) ($stats['total_parents'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-label">Total Subjects</div>
                <h3 class="stat-value"><?= number_format((int) ($stats['total_subjects'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card chart-card">
            <div class="card-body">
                <h5 class="mb-3 fw-semibold">Enrollment Overview</h5>
                <canvas id="overviewChart" height="110"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card info-card h-100">
            <div class="card-body">
                <h5 class="mb-3 fw-semibold">Quick Summary</h5>

                <div class="mb-3">
                    <div class="muted-small">Academic Session</div>
                    <div class="fw-semibold"><?= htmlspecialchars($activeSessionName) ?></div>
                </div>

                <div class="mb-3">
                    <div class="muted-small">Students Registered</div>
                    <div class="fw-semibold"><?= number_format((int) ($stats['total_students'] ?? 0)) ?></div>
                </div>

                <div class="mb-3">
                    <div class="muted-small">Staff Accounts</div>
                    <div class="fw-semibold"><?= number_format((int) ($stats['total_staff'] ?? 0)) ?></div>
                </div>

                <div class="mb-0">
                    <div class="muted-small">Subjects Created</div>
                    <div class="fw-semibold"><?= number_format((int) ($stats['total_subjects'] ?? 0)) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const chartEl = document.getElementById('overviewChart');

new Chart(chartEl, {
    type: 'bar',
    data: {
        labels: ['Students', 'Staff', 'Parents', 'Subjects'],
        datasets: [{
            label: 'School Data',
            data: [
                <?= (int) ($stats['total_students'] ?? 0) ?>,
                <?= (int) ($stats['total_staff'] ?? 0) ?>,
                <?= (int) ($stats['total_parents'] ?? 0) ?>,
                <?= (int) ($stats['total_subjects'] ?? 0) ?>
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>