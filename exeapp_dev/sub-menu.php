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

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Libraries -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" id="style">
    <link rel="stylesheet" href="dist/css/styles.css" />

    <!-- jQuery -->


    <style>
    body {
        font-family: 'Roboto', sans-serif;
        background: #f8f9fa;
    }

    .hero-banner {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border-radius: 15px;
        padding: 25px;
        margin: 20px 0;
        text-align: center;
    }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <?php include_once 'sidebar.php'; ?>

    <main class="flex-shrink-0 main">

        <?php include_once 'top_header.php'; ?>

        <?php 
    // Helper function for menu card
    function menuItem($link, $image, $title) {
        echo '
        <div class="col-4 col-md-2 mb-3">
            <a href="'.$link.'">
                <div class="avatar avatar-70 mb-1 rounded">
                    <div class="background"><img src="icons/'.$image.'"></div>
                </div>
                <p class="text-secondary"><small>'.$title.'</small></p>
            </a>
        </div>';
    }
    ?>

        <div class="main-container text-center" style="background:#fff;">

            <div class="container mb-4">

                <br><br>
                <h4 class="text-center mb-3"><?php echo strtoupper($group); ?> MENU</h4>

                <div class="row justify-content-equal no-gutters mt-2">


                    <!-- ░░░ ATTENDANCE GROUP ░░░ -->
                    <?php if($group == "attendance"){ ?>
                    <?php if($LoginStatus == 1){ ?>
                    <?php menuItem("attendance.php", "dayattendance.jpg", "Day Attendance"); ?>
                    <?php menuItem("evening-attendance.php", "night.jpg", "Night Attendance"); ?>
                    <?php //menuItem("attendance-new.php", "night.jpg", "Day Attendance"); ?>

                    <?php } ?>

                    <?php menuItem("my-attendance.php", "attendance.jpg", "My Attendance"); ?>
                    <?php menuItem("view-attendance-request.php", "attendance_request.jpg", "Attendance Request"); ?>
                    <?php menuItem("view-week-off.php", "leave_request.jpg", "Week Off"); ?>
                    <?php } ?>


                    <!-- ░░░ EXPENSES GROUP ░░░ -->
                    <?php if($group == "expenses"){ ?>
                    <?php menuItem("view-expenses-mult-prod.php", "multiple_expenses_2.jpg", "Expense Request"); ?>
                    <?php //menuItem("view-vendor-expenses-2.php", "vendor_expens.jpg", "Vendor Expenses"); ?>

                    <?php if($VendorExpSecOpt == 1){ ?>
                    <?php //menuItem("view-vendor-expenses-test.php", "vendor_expens.jpg", "Vendor Expenses New"); ?>
                    <?php } ?>

                    <?php if($NsoVedPay == 1){ ?>
                    <?php //menuItem("view-nso-vendor-expenses.php", "vendro_expenses_2.jpg", "NSO Vendor Expenses"); ?>
                    <?php } ?>

                    <?php if($PettyCash == "Yes"){ ?>
                    <?php menuItem("view-pretty-cash-request.php", "petty_cash.jpg", "Petty Cash"); ?>
                    <?php } ?>
                    <?php } ?>


                    <!-- ░░░ ADVANCE GROUP ░░░ -->
                    <?php if($group == "advance"){ ?>
                    <?php menuItem("view-advance-payment-request.php", "advance_request.jpg", "My Advance"); ?>
                    <?php menuItem("add-advance-payment-request.php", "advance.jpg", "Advance Request"); ?>
                    <?php } ?>


                    <!-- ░░░ LEAVE GROUP ░░░ -->
                    <?php if($group == "leave"){ ?>
                    <?php menuItem("view-leave-request.php", "leave_request.jpg", "Leave Request"); ?>
                    <?php menuItem("view-resign-request.php", "resign.jpg", "Resign Request"); ?>
                    <?php } ?>


                    <!-- ░░░ VENDORS GROUP ░░░ -->
                    <?php if($group == "vendors"){ ?>
                    <?php menuItem("view-vendors.php", "vendors.jpg", "Vendors"); ?>
                    <?php menuItem("add-vendor.php", "add_vendor.jpg", "Add Vendor"); ?>
                    <?php } ?>

                    <?php if($group == "prrequest"){ ?>
                    <?php menuItem("view-pr-request.php", "vendors.jpg", "View PR Request"); ?>
                    <?php menuItem("add-pr-request.php", "add_vendor.jpg", "Add PR Request"); ?>
                    <?php } ?>



                    <!-- ░░░ MANAGER GROUP ░░░ -->
                    <?php if($group == "manager"){ ?>

                    <?php menuItem("view-store-manager-duties.php", "store_manager_duties.jpg", "Store Manager Duties"); ?>

                    <?php if($MgrCheckpoint == 1){ ?>
                    <?php menuItem("view-manager-checkpoint.php", "manager1.jpg", "Manager Checkpoints"); ?>
                    <?php } ?>

                    <?php if($BdmCheckpoint == 1){ ?>
                    <?php menuItem("view-bdm-checklist.php", "manager1.jpg", "BDM Checklist"); ?>
                    <?php } ?>

                    <?php menuItem("view-checklist.php", "fuelstations_checklist.jpg", "Fuel Station Checklist"); ?>

                    <?php } ?>


                    <!-- ░░░ TASK GROUP ░░░ -->
                    <?php if($group == "tasks"){ ?>
                    <?php //menuItem("add-ticket.php", "create_task.jpg", "Create Ticket"); ?>
                    <?php //menuItem("view-tickets.php", "create_task.jpg", "View Tickets"); ?>
                    <?php menuItem("create-task.php", "create_task.jpg", "Create Task"); ?>
                    <?php menuItem("view-task.php", "today_task.jpg", "Today Task"); ?>
                    <?php } ?>


                    <!-- ░░░ EMPLOYEE GROUP ░░░ -->
                    <?php if($group == "employee"){ ?>
                    <?php if($EmpAppDashboard == 1){ ?>
                    <?php menuItem("employee-dashboard.php", "vendors.jpg", "Employee Dashboard"); ?>
                    <?php } ?>

                    <?php menuItem("view-referal-list.php", "referemp.jpeg", "Refer Employee"); ?>
                    <?php } ?>


                    <!-- ░░░ COMPANY GROUP ░░░ -->
                    <?php if($group == "company"){ ?>
                    <?php menuItem("company-policy.php", "company-policy.jpg", "Company Policy"); ?>
                    <?php //menuItem("survey-form.php", "survey.jpg", "Today Survey"); ?>
                    <?php menuItem("view-query.php", "ask_query.jpg", "Ask Query"); ?>
                    <?php menuItem("complaints.php", "suggestions.jpg", "Suggestions"); ?>
                    <?php //menuItem("video_tutorial.php", "video_tutorial.jpg", "Video Tutorial"); ?>
                    <?php } ?>


                    <!-- ░░░ CONTROL ROOM GROUP ░░░ -->
                    <?php if($group == "controlroom"){ ?>
                    <?php menuItem("add-control-room.php", "control_room.jpg", "Control Room"); ?>
                    <?php menuItem("control-room-list.php", "control_room.jpg", "View Control Room"); ?>
                    <?php menuItem("outlet-control-room-list.php", "control_room.jpg", "Outlets Control Room"); ?>
                    <?php } ?>

                    <!-- ░░░ CONTROL ROOM GROUP ░░░ -->
                    <?php if($group == "refer"){ ?>
                    <?php menuItem("refer-chai-pass.php", "control_room.jpg", "Refer Chai Pass"); ?>
                    <?php } ?>

                </div>

            </div>

        </div>
    </main>

    <?php include_once 'footer.php'; ?>

    <!-- Only Essential JS -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>


</body>

</html>