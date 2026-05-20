<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8f9fc} .error-code{font-size:120px;font-weight:800;color:#e74a3b;line-height:1;text-shadow:0 0 30px rgba(231,74,59,0.3)}</style>
</head>
<body>
    <div class="text-center px-4">
        <div class="error-code">500</div>
        <h2 class="fw-bold mb-2">Internal Server Error</h2>
        <p class="text-muted mb-4">Something went wrong. Please try again later.</p>
        <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>" class="btn btn-primary btn-lg"><i class="fas fa-home me-2"></i>Go Home</a>
    </div>
</body>
</html>
