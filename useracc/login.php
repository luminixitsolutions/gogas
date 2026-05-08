<?php
session_start();
if (!empty($_SESSION['FieldUser']) && (int) $_SESSION['FieldUser']['Roll'] === 5 && (string) $_SESSION['FieldUser']['Status'] === '1') {
    header('Location: dashboard.php');
    exit;
}
include_once __DIR__ . '/config.php';
$err = isset($_GET['err']) ? (int) $_GET['err'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — Field login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #1a3a4a 0%, #0d1f28 100%); }
        .login-card { border-radius: 12px; box-shadow: 0 12px 40px rgba(0,0,0,.35); }
        .brand { color: #4FAFB8; font-weight: 600; letter-spacing: .02em; }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card border-0">
                    <div class="card-body p-4 p-md-5">
                        <p class="text-center brand mb-1"><?php echo htmlspecialchars($Proj_Title); ?></p>
                        <h1 class="h5 text-center text-dark mb-4">Field / pump sign in</h1>
                        <?php if ($err) { ?>
                        <div class="alert alert-danger py-2 small" role="alert">Invalid mobile (or email) / password, or account is not active.</div>
                        <?php } ?>
                        <form method="post" action="login_process.php" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label" for="Username">Mobile or official email</label>
                                <input type="text" name="Username" id="Username" class="form-control" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="Password">Password</label>
                                <input type="password" name="Password" id="Password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Sign in</button>
                        </form>
                        <p class="text-muted small text-center mt-4 mb-0">Roll 5 (field) accounts only.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
