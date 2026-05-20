<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Society ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .card-body { padding: 2.5rem; }
        .logo-container { text-align: center; margin-bottom: 2rem; }
        .logo-container i { font-size: 3rem; color: #667eea; }
        .logo-container h3 { font-weight: 700; color: #333; margin-top: 1rem; }
        .logo-container p { color: #666; font-size: 0.9rem; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 0.7rem; border-radius: 10px; font-weight: 600; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .form-control { border-radius: 10px; padding: 0.7rem 1rem; }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(102,126,234,0.15); border-color: #667eea; }
        .input-group-text { border-radius: 10px 0 0 10px; background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <div class="logo-container">
                            <i class="bi bi-building"></i>
                            <h3>Society ERP</h3>
                            <p>Housing Society Management System</p>
                        </div>
                        <?php if (Session::hasFlash('error')): ?>
                        <div class="alert alert-danger"><?= e(Session::getFlash('error')) ?></div>
                        <?php endif; ?>
                        <?= $content ?? '' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
