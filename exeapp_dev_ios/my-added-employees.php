<?php
/**
 * Employee app (exeapp_dev_ios): employees you added — card layout, same shell as add-advance-payment-request.php.
 */
require_once __DIR__ . '/inc_employee_app_bootstrap.php';
ios_employee_require_user(false);
$user_id = (int) ($_SESSION['User']['id'] ?? 0);
$refresh = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $user_id) . "'");
if (!empty($refresh)) {
    $_SESSION['User'] = $refresh;
    $user_id = (int) ($_SESSION['User']['id'] ?? 0);
}

$PageName = 'My employees';
$pageval = '';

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
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — My employees</title>

    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
        /* Shell: add-advance-payment-request.php */
        body { background: #f5f7fb; font-family: 'Roboto', sans-serif; }
        .app-card { background: #fff; border-radius: 18px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 16px; }
        .app-title { font-size: 18px; font-weight: 600; margin-bottom: 8px; text-align: center; color: #1a1a1a; }
        .app-sub { font-size: 13px; color: #6b7280; text-align: center; margin-bottom: 20px; }
        .section-label { font-size: 12px; font-weight: 600; color: #016bb5; text-transform: uppercase; letter-spacing: 0.5px; margin: 18px 0 10px; }
        .app-submit { display: block; width: 100%; padding: 14px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 16px; margin-top: 8px; text-align: center; text-decoration: none !important; }
        .app-submit:hover { opacity: 0.95; color: #fff !important; }
        .app-submit.app-submit--top { margin-top: 0; margin-bottom: 16px; }
        /* Summary chips */
        .emp-stat {
            background: #f9fafc;
            border-radius: 14px;
            border: 2px solid #e5e7eb;
            padding: 14px 10px;
            text-align: center;
        }
        .emp-stat.emp-stat--pending { border-color: #f59e0b; background: #fffbeb; }
        .emp-stat.emp-stat--active { border-color: #22c55e; background: #f0fdf4; }
        .emp-stat .emp-stat-num { font-size: 1.35rem; font-weight: 700; color: #1a1a1a; line-height: 1.2; }
        .emp-stat .emp-stat-lbl { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: .04em; margin-top: 4px; }
        /* Employee row cards */
        .emp-row-card {
            background: #f9fafc;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px 16px 14px;
            margin-bottom: 12px;
        }
        .emp-row-card:last-of-type { margin-bottom: 0; }
        .emp-row-name { font-size: 16px; font-weight: 600; color: #111827; line-height: 1.3; padding-right: 8px; }
        .emp-row-meta { font-size: 13px; color: #4b5563; margin-top: 6px; }
        .emp-row-meta span.lbl { color: #9ca3af; font-weight: 500; margin-right: 6px; }
        .emp-row-meta a { color: #016bb5; text-decoration: none; }
        .emp-badge { font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 999px; white-space: nowrap; }
        .emp-badge--pending { background: #fef3c7; color: #b45309; }
        .emp-badge--active { background: #d1fae5; color: #047857; }
        .emp-badge--inactive { background: #e5e7eb; color: #4b5563; }
        .emp-edit-btn {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #016bb5 !important;
            background: #fff;
            border: 2px solid #016bb5;
            text-decoration: none !important;
        }
        .emp-edit-btn:hover { background: #016bb5; color: #fff !important; }
        .emp-empty { text-align: center; color: #6b7280; font-size: 14px; padding: 28px 12px; }
        .emp-empty a { color: #016bb5; font-weight: 600; }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container pb-5">
                <div class="app-card">
                    <div class="app-title">Employees you added</div>
                    <p class="app-sub">Track pending approvals and active accounts. New submissions stay inactive until an admin approves them.</p>

                    <a href="add-employee.php" class="app-submit app-submit--top">+ Add employee</a>

                    <div class="row g-2 mb-1">
                        <div class="col-4">
                            <div class="emp-stat">
                                <div class="emp-stat-num"><?php echo count($rows); ?></div>
                                <div class="emp-stat-lbl">Total</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="emp-stat emp-stat--pending">
                                <div class="emp-stat-num text-warning"><?php echo (int) $pending; ?></div>
                                <div class="emp-stat-lbl">Pending</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="emp-stat emp-stat--active">
                                <div class="emp-stat-num text-success"><?php echo (int) $active; ?></div>
                                <div class="emp-stat-lbl">Active</div>
                            </div>
                        </div>
                    </div>

                    <div class="section-label">Team list</div>

                    <?php if (count($rows) === 0) { ?>
                        <div class="emp-empty">
                            No employees added yet.<br>
                            <a href="add-employee.php">Add your first employee</a>
                        </div>
                    <?php } else {
                        foreach ($rows as $row) {
                            $ear = isset($row['EmpAddRequest']) ? (int) $row['EmpAddRequest'] : 0;
                            $st = isset($row['Status']) ? (int) $row['Status'] : 0;
                            if ($ear === 1) {
                                $badgeClass = 'emp-badge--pending';
                                $badgeText = 'Pending approval';
                            } elseif ($ear === 0 && $st === 1) {
                                $badgeClass = 'emp-badge--active';
                                $badgeText = 'Active';
                            } else {
                                $badgeClass = 'emp-badge--inactive';
                                $badgeText = 'Inactive';
                            }
                            $eid = (int) $row['id'];
                            $cname = htmlspecialchars((string) ($row['ShopName'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $cid = htmlspecialchars((string) ($row['CustomerId'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $phone = htmlspecialchars((string) ($row['Phone'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $tel = preg_replace('/\s+/', '', (string) ($row['Phone'] ?? ''));
                            ?>
                    <div class="emp-row-card">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="emp-row-name"><?php echo $cname !== '' ? $cname : '—'; ?></div>
                            <span class="emp-badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($badgeText); ?></span>
                        </div>
                        <div class="emp-row-meta"><span class="lbl">Employee ID</span><?php echo $cid !== '' ? $cid : '—'; ?></div>
                        <div class="emp-row-meta"><span class="lbl">Phone</span>
                            <?php if ($phone !== '') { ?>
                            <a href="tel:<?php echo htmlspecialchars($tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $phone; ?></a>
                            <?php } else { echo '—'; } ?>
                        </div>
                        <a class="emp-edit-btn" href="add-employee.php?id=<?php echo $eid; ?>">View / edit</a>
                    </div>
                            <?php
                        }
                    } ?>
                </div>
            </div>
        </div>
    </main>
    <br><br><br><br>

    <?php include 'footer.php'; ?>

    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
