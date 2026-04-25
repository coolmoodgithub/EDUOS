<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(app_config('app')['name']) ?> - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e293b, #0ea5e9);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 460px;
            border: 0;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .login-card .card-body {
            padding: 2rem;
        }
        .brand-title {
            font-weight: 800;
            font-size: 1.75rem;
            color: #0f172a;
        }
        .brand-subtitle {
            color: #64748b;
        }
        .form-control {
            height: 52px;
            border-radius: 14px;
        }
        .btn-primary {
            height: 52px;
            border-radius: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?= $content ?>
</body>
</html>