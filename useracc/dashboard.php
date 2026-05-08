<?php
session_start();
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/auth_check.php';
$u = $_SESSION['FieldUser'];
$displayName = trim(($u['ShopName'] ?? '') !== '' ? $u['ShopName'] : (($u['Fname'] ?? '') . ' ' . ($u['Lname'] ?? '')));
if ($displayName === '') {
    $displayName = 'User';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — Field portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #f8f9fa; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .navbar.ua-nav { background: #1a1d21 !important; }
        .hero { background: linear-gradient(135deg, #122630 0%, #1a3a4a 100%); color: #fff; border-radius: 12px; padding: 1.5rem 2rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark ua-nav shadow-sm">
        <div class="container">
            <span class="navbar-brand"><?php echo htmlspecialchars($Proj_Title); ?></span>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white-50" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="hero mb-4">
            <h1 class="h4 mb-2">Welcome, <?php echo htmlspecialchars($displayName); ?></h1>
            <p class="mb-0 opacity-75">Add employees for your field location using the same form as the admin module.</p>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Employees</h2>
                <p class="text-muted mb-4">Add employees for your location. New accounts stay pending until an admin approves them. You can review everything you submitted on the list below.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg" href="add-employee.php">Add employee</a>
                    <a class="btn btn-outline-secondary btn-lg" href="my-added-employees.php">My added employees</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
