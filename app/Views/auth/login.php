<div class="card login-card">
    <div class="card-body">
        <div class="mb-4 text-center">
            <div class="brand-title">EduOS</div>
            <div class="brand-subtitle">Sign in to continue</div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger rounded-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/eduos/public/login">
            <div class="mb-3">
                <label class="form-label">Email, Username, or Phone</label>
                <input type="text" name="login" class="form-control" placeholder="Enter your login">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password">
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>