<?php 
session_start();
require_once 'config.php';

$PageName = "Home";

$user_id = $_SESSION['User']['id'];
$uid = $_REQUEST['uid'] ?? '';

if ($uid == '') {
    $sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
} else {
    $sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
}

$row = getRecord($sql11);
$_SESSION['User'] = $row;

$group = $_GET['group'] ?? '';
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $Proj_Title; ?></title>

    <!-- App Icons -->
    <link rel="manifest" href="manifest.json" />
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Icons only - Material Icons (lightweight) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" id="style">
    <link rel="stylesheet" href="dist/css/styles.css" />

    <!-- jQuery -->


    <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #f0f4f8; }
    .menu-icon-wrap { width: 56px; height: 56px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; color: #fff; transition: transform .2s, box-shadow .2s; }
    .menu-icon-wrap .material-icons { font-size: 28px; }
    .menu-item-link { text-decoration: none; color: inherit; }
    .menu-item-link:hover .menu-icon-wrap { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .menu-item-link p { color: #2d3748; font-weight: 500; margin-top: 4px; transition: color .2s; }
    .menu-item-link:hover p { color: #1a202c; }
    .ic-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .ic-teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
    .ic-emerald { background: linear-gradient(135deg, #10b981, #059669); }
    .ic-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .ic-rose { background: linear-gradient(135deg, #f43f5e, #e11d48); }
    .ic-indigo { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .ic-violet { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .ic-cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .ic-orange { background: linear-gradient(135deg, #f97316, #ea580c); }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <?php include_once 'sidebar.php'; ?>

    <main class="flex-shrink-0 main">

        <?php include_once 'top_header.php'; ?>

        <?php 
    function menuItem($link, $icon, $title, $color = 'ic-blue') {
        echo '<div class="col-4 col-md-2 mb-3"><a href="'.$link.'" class="menu-item-link"><div class="menu-icon-wrap mb-1 '.$color.'"><span class="material-icons">'.$icon.'</span></div><p><small>'.$title.'</small></p></a></div>';
    }
    ?>

        <div class="main-container text-center" style="background:#fff;">

            <div class="container mb-4">

               

                <div class="row justify-content-equal no-gutters mt-2">


                   
                  
                    <?php menuItem("view-attendance-request.php", "event_available", "Attendance Request", "ic-blue"); ?>
                    <?php menuItem("view-week-off.php", "event", "Week Off", "ic-teal"); ?>
                    <?php menuItem("view-expenses-mult-prod.php", "receipt", "Expense Request", "ic-emerald"); ?>
                    <?php menuItem("view-pretty-cash-request.php", "account_balance_wallet", "Petty Cash", "ic-cyan"); ?>
                    <?php menuItem("view-advance-payment-request.php", "request_quote", "Advance Request", "ic-amber"); ?>
                    <?php menuItem("view-leave-request.php", "beach_access", "Leave Request", "ic-indigo"); ?>
                    <?php menuItem("view-resign-request.php", "person_remove", "Resign Request", "ic-rose"); ?>
                    <?php menuItem("create-task.php", "add_task", "Create Task", "ic-violet"); ?>
                    <?php menuItem("view-task.php", "task_alt", "Today Task", "ic-blue"); ?>
                    <?php menuItem("view-housekeeping.php", "cleaning_services", "House keeping", "ic-teal"); ?>
                    <?php menuItem("view-maintenance.php", "build", "maintenance", "ic-orange"); ?>
                    <?php menuItem("view-cleanliness.php", "sanitizer", "cleanliness", "ic-cyan"); ?>
                  
                  
 
                </div>

            </div>

        </div>
    </main>

    <?php include_once 'footer.php'; ?>

    <script src="js/jquery-3.3.1.min.js" defer></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js" defer></script>
    <script src="js/main.js" defer></script>


</body>

</html>