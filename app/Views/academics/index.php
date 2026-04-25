<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 fw-bold">Academics</h2>
        <p class="text-muted mb-0">Manage academic structure, subject mapping, and teacher allocation.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-levels" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Class Levels</h5>
                    <p class="text-muted mb-0">Create and manage class levels such as Primary 1, JSS 2, SS 1.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-arms" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Class Arms</h5>
                    <p class="text-muted mb-0">Manage class arms like A, B, Gold, Blue and assign them to class levels.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/subjects" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Subjects</h5>
                    <p class="text-muted mb-0">Create and manage subjects with codes, groups, and core status.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/class-subjects" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Class-Subject Assignment</h5>
                    <p class="text-muted mb-0">Assign subjects to class levels for a particular academic session.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/teacher-assignments" class="text-decoration-none">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-2">Teacher Assignment</h5>
                    <p class="text-muted mb-0">Assign teachers to classes, arms, and subjects for teaching and class supervision.</p>
                </div>
            </div>
        </a>
    </div>

<div class="col-md-6">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/assessment-components" class="text-decoration-none">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-2">Assessment Components</h5>
                <p class="text-muted mb-0">Define score components such as Test 1, Homework, Practical, and Exam.</p>
            </div>
        </div>
    </a>
</div>

<div class="col-md-6">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/term-assessment-configs" class="text-decoration-none">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-2">Term Assessment Config</h5>
                <p class="text-muted mb-0">Configure which assessment components apply to each term, class, and subject.</p>
            </div>
        </div>
    </a>
</div>

<div class="col-md-6">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/student-subject-registrations" class="text-decoration-none">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-2">Student Subject Registration</h5>
                <p class="text-muted mb-0">Register subjects for each student by session, term, and class.</p>
            </div>
        </div>
    </a>
</div>

<div class="col-md-6">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/score-entry" class="text-decoration-none">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-2">Score Entry</h5>
                <p class="text-muted mb-0">Enter and manage assessment scores for registered student subjects.</p>
            </div>
        </div>
    </a>
</div>
<div class="col-md-6">
    <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics/results" class="text-decoration-none">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="fw-semibold mb-2">Results</h5>
                <p class="text-muted mb-0">Compute results, view result sheets, and generate student report cards.</p>
            </div>
        </div>
    </a>
</div>
</div>