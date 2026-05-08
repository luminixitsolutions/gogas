<?php
session_start();
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/auth_check.php';
$_SESSION['Admin'] = $_SESSION['FieldUser'];
$user_id = (int) $_SESSION['Admin']['id'];
$refresh = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $user_id) . "'");
if (!empty($refresh)) {
    $_SESSION['Admin'] = $refresh;
    $user_id = (int) $_SESSION['Admin']['id'];
}

$uidEsc = $conn->real_escape_string((string) $user_id);
$sqlList = "SELECT u.id, u.CustomerId, u.ShopName, u.Phone, u.Status, COALESCE(u2.EmpAddRequest,0) AS EmpAddRequest, u.CreatedDate, u.JoinDate
    FROM tbl_users u
    LEFT JOIN tbl_users2 u2 ON u2.UserId = u.id
    WHERE u.CreatedBy = '$uidEsc'
      AND u.Roll NOT IN(1,5,55,9,22,23,63,3)
      AND u.OtherEmp = 0
    ORDER BY u.CreatedDate DESC";
$res = $conn->query($sqlList);
$rows = array();
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $rows[] = $r;
    }
}

$pending = 0;
$active = 0;
$other = 0;
foreach ($rows as $r) {
    $ear = isset($r['EmpAddRequest']) ? (int) $r['EmpAddRequest'] : 0;
    $st = isset($r['Status']) ? (int) $r['Status'] : 0;
    if ($ear === 1) {
        $pending++;
    } elseif ($ear === 0 && $st === 1) {
        $active++;
    } else {
        $other++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — My added employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #f8f9fa; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .navbar.ua-nav { background: #1a1d21 !important; }
        .ua-hero { background: linear-gradient(135deg, #122630 0%, #1a3a4a 100%); color: #fff; border-radius: 12px; padding: 1.25rem 1.5rem; }
        .ua-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark ua-nav navbar-expand shadow-sm">
        <div class="container-fluid px-3">
            <span class="navbar-brand mb-0"><?php echo htmlspecialchars($Proj_Title); ?></span>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <a class="btn btn-sm btn-outline-light" href="dashboard.php">Dashboard</a>
                <a class="btn btn-sm btn-outline-light" href="add-employee.php">Add employee</a>
                <a class="nav-link text-white-50 py-0 small" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-3 px-md-4 py-3 pb-5" style="max-width: 960px;">
        <div class="ua-hero mb-3">
            <h1 class="h5 mb-2">Employees you added</h1>
            <p class="mb-0 small opacity-90">Track pending approvals and active accounts. New submissions stay inactive until an admin approves them.</p>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <div class="ua-card p-3 text-center">
                    <div class="text-muted small">Total submitted</div>
                    <div class="fs-4 fw-semibold"><?php echo count($rows); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ua-card p-3 text-center border-warning border-2">
                    <div class="text-muted small">Pending approval</div>
                    <div class="fs-4 fw-semibold text-warning"><?php echo $pending; ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ua-card p-3 text-center border-success border-2">
                    <div class="text-muted small">Active (approved)</div>
                    <div class="fs-4 fw-semibold text-success"><?php echo $active; ?></div>
                </div>
            </div>
        </div>

        <div class="ua-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
<?php
if (count($rows) === 0) {
    echo '<tr><td colspan="5" class="text-muted text-center py-4">No employees added yet. Use <a href="add-employee.php">Add employee</a>.</td></tr>';
} else {
    foreach ($rows as $row) {
        $ear = isset($row['EmpAddRequest']) ? (int) $row['EmpAddRequest'] : 0;
        $st = isset($row['Status']) ? (int) $row['Status'] : 0;
        if ($ear === 1) {
            $label = '<span class="badge text-bg-warning">Pending admin approval</span>';
        } elseif ($ear === 0 && $st === 1) {
            $label = '<span class="badge text-bg-success">Active</span>';
        } else {
            $label = '<span class="badge text-bg-secondary">Inactive</span>';
        }
        $eid = (int) $row['id'];
        echo '<tr>';
        echo '<td>' . htmlspecialchars((string) ($row['CustomerId'] ?? '')) . '</td>';
        echo '<td>' . htmlspecialchars((string) ($row['ShopName'] ?? '')) . '</td>';
        echo '<td>' . htmlspecialchars((string) ($row['Phone'] ?? '')) . '</td>';
        echo '<td>' . $label . '</td>';
        echo '<td><a class="btn btn-sm btn-outline-primary" href="add-employee.php?id=' . $eid . '">View / edit</a></td>';
        echo '</tr>';
    }
}
?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
