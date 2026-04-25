<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(app_config('app')['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #f8fafc;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #0f172a;
            color: #fff;
            padding: 1.5rem 1rem;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: .85rem 1rem;
            border-radius: 12px;
            margin-bottom: .5rem;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .topbar {
            background: #fff;
            border-radius: 18px;
            padding: 1rem 1.25rem;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .06);
        }

        .stat-card {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .12);
        }

        .chart-card {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar">
                <h3 class="mb-4">EduOS</h3>
                <a href="/eduos/public/dashboard">Dashboard</a>
                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/students">Students</a>
                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/staff">Staff</a>
                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/parents">Parents</a>
                <a href="<?= htmlspecialchars(app_config('app')['base']) ?>/academics">Academics</a>
                <a href="#">Results</a>
                <a href="#">Payments</a>
                <a href="/eduos/public/logout">Logout</a>
            </aside>

            <main class="col-md-9 col-lg-10 p-4">
                <?= $content ?>
            </main>
        </div>
    </div>
</body>

</html>