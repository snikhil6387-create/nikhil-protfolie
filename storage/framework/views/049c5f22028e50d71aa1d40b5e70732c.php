<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="text-center">
            <h1 class="display-1">404</h1>
            <h2>Page Not Found</h2>
            <p class="text-muted">The page you are looking for does not exist.</p>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-primary">Go Home</a>
        </div>
    </div>
</body>
</html>

<?php /**PATH /var/www/html/Portfolio/resources/views/errors/404.blade.php ENDPATH**/ ?>