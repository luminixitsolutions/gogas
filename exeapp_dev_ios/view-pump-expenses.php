<?php session_start();
require_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['User']['id'];
$PageName = "Pump Expenses";
$Page = "Recharge";
$WallMsg = "NotShow";
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <link href="css/toastr.min.css" rel="stylesheet">
    <script type="text/javascript" src="js/toastr.min.js"></script>

<style>
body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
.pump-page { max-width: 480px; margin: 0 auto; padding-bottom: 80px; }
.pretty-page-title{ font-size: 18px; font-weight: 600; color: #1a1a1a; }
.btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; }
.btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
.pretty-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-bottom: 16px; border: none; }
.pretty-card .amount{ font-size: 22px; font-weight: 700; color: #016bb5; margin-bottom: 12px; }
.pretty-card .meta{ font-size: 13px; color: #666; margin-bottom: 8px; }
.pretty-card .meta strong{ color: #374151; }
.pretty-card .status-block{ margin-top: 14px; padding-top: 14px; border-top: 1px solid #e5e7eb; }
.pretty-card .status-label{ font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
.pretty-card .status-val{ font-size: 13px; }
.badge-pending{ background: linear-gradient(135deg,#fef3c7,#fde68a); color: #92400e; padding: 4px 10px; border-radius: 8px; font-weight: 600; font-size: 12px; }
.badge-approved{ background: linear-gradient(135deg,#d1fae5,#a7f3d0); color: #065f46; padding: 4px 10px; border-radius: 8px; font-weight: 600; font-size: 12px; }
.badge-rejected{ background: linear-gradient(135deg,#fee2e2,#fecaca); color: #991b1b; padding: 4px 10px; border-radius: 8px; font-weight: 600; font-size: 12px; }
.pretty-empty{ background: #fff; border-radius: 18px; padding: 32px 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); text-align: center; }
.pretty-empty .icon-wrap{ width: 72px; height: 72px; margin: 0 auto 16px; background: linear-gradient(135deg,#e0e7ff,#eef2ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.pretty-empty .icon-wrap i{ font-size: 32px; color: #016bb5; }
.pretty-empty .msg{ font-size: 16px; font-weight: 500; color: #374151; margin-bottom: 20px; }
.pump-list { list-style: none; padding: 0; margin: 0; }
</style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <?php
        if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'delete' && !empty($_REQUEST['id']) && is_numeric($_REQUEST['id'])) {
            $id = (int)$_REQUEST['id'];
            $conn->query("DELETE FROM tbl_expense_request WHERE id = '" . $conn->real_escape_string($id) . "' AND UserId = '" . $conn->real_escape_string($user_id) . "'");
            ?>
            <script type="text/javascript">window.location.href = "view-pump-expenses.php";</script>
            <?php
            exit;
        }
        ?>

        <div class="main-container">
            <div class="container pump-page">
                <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                    <h5 class="mb-0 pretty-page-title">⛽ Pump Expenses</h5>
                    <a href="add-pump-expenses.php" class="btn-pretty">Add New</a>
                </div>

<?php
$sql = "SELECT te.*, cat.Name AS CategoryName,
               tu2.Fname AS MgrName, tu3.Fname AS AccName
        FROM tbl_expense_request te
        LEFT JOIN tbl_expenses_category cat ON cat.id = te.ExpCatId
        LEFT JOIN tbl_users tu2 ON tu2.id = te.MrgBy
        LEFT JOIN tbl_users tu3 ON tu3.id = te.AccBy
        WHERE te.UserId='" . $conn->real_escape_string($user_id) . "'
        ORDER BY te.id DESC";
$rows = getList($sql);
if (!is_array($rows)) $rows = array();
?>

                <ul class="pump-list">
<?php foreach ($rows as $result):
    $mgrStat = $result['ManagerStatus'] ?? '0';
    $adminStat = $result['AdminStatus'] ?? '0';
    $mgrDate = !empty($result['ApproveDate']) ? date("d/m/Y", strtotime($result['ApproveDate'])) : '';
    $mgrComment = trim($result['MannagerComment'] ?? '');
    $adminDate = !empty($result['AdminApproveDate']) ? date("d/m/Y", strtotime($result['AdminApproveDate'])) : '';
    $adminComment = trim($result['AdminComment'] ?? '');
?>
                    <li class="mb-3">
                        <a href="view-expense-details.php?id=<?= (int)$result['id']; ?>" class="pretty-card d-block text-body text-decoration-none">
                            <div class="amount">₹<?= number_format((float)$result['Amount'], 2); ?></div>
                            <div class="meta"><?= date("d M Y", strtotime($result['ExpenseDate'])); ?> · Exp #<?= (int)$result['id']; ?><?= !empty($result['CategoryName']) ? ' · ' . htmlspecialchars($result['CategoryName']) : ''; ?></div>
                            <div class="meta"><?= htmlspecialchars($result['Narration'] ?? ''); ?></div>
                            <div class="status-block">
                                <div class="status-label">Station head</div>
                                <div class="status-val">
                                    <?php if ($mgrStat == '1') { ?><span class="badge-approved">Approved</span><?php if ($mgrDate) echo ' ' . $mgrDate; if ($mgrComment) echo '<br><small class="text-muted">' . htmlspecialchars($mgrComment) . '</small>'; ?>
                                    <?php } elseif ($mgrStat == '2') { ?><span class="badge-rejected">Rejected</span><?php if ($mgrDate) echo ' ' . $mgrDate; if ($mgrComment) echo '<br><small class="text-muted">' . htmlspecialchars($mgrComment) . '</small>'; ?>
                                    <?php } else { ?><span class="badge-pending">Pending</span><?php } ?>
                                </div>
                            </div>
                            <div class="status-block mb-0">
                                <div class="status-label">Finance</div>
                                <div class="status-val">
                                    <?php if ($adminStat == '1') { ?><span class="badge-approved">Approved</span><?php if ($adminDate) echo ' ' . $adminDate; if ($adminComment) echo '<br><small class="text-muted">' . htmlspecialchars($adminComment) . '</small>'; ?>
                                    <?php } elseif ($adminStat == '2') { ?><span class="badge-rejected">Rejected</span><?php if ($adminDate) echo ' ' . $adminDate; if ($adminComment) echo '<br><small class="text-muted">' . htmlspecialchars($adminComment) . '</small>'; ?>
                                    <?php } else { ?><span class="badge-pending">Pending</span><?php } ?>
                                </div>
                            </div>
                        </a>
                    </li>
<?php endforeach; ?>
                </ul>

<?php if (empty($rows)) { ?>
                <div class="pretty-empty">
                    <div class="icon-wrap"><i class="fa fa-money"></i></div>
                    <p class="msg">No pump expenses yet.</p>
                    <a href="add-pump-expenses.php" class="btn-pretty">Add First Expense</a>
                </div>
<?php } ?>

            </div>
        </div>
    </main>

    <br><br><br><br>
    <?php include 'footer.php';?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>
    <script>
    (function() {
        var u = window.location.href;
        if (u.indexOf('saved=1') !== -1) {
            swal({
                title: "Thank you",
                text: "Pump expense submitted successfully.",
                type: "success",
                confirmButtonText: "OK"
            }, function() {
                window.location.replace("view-pump-expenses.php");
            });
        }
    })();
    </script>
</body>

</html>
