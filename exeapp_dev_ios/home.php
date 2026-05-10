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
   
    <link rel="stylesheet" href="css/style.css" id="style">
    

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

               

                <div class="row justify-content-equal no-gutters mt-2">


                   
                  
                    <?php menuItem("view-attendance-request.php", "attendance_request.jpg", "Attendance Request"); ?>
                    <?php menuItem("view-week-off.php", "leave_request.jpg", "Week Off"); ?>
                  


                  
                    <?php menuItem("view-pump-expenses.php", "multiple_expenses_2.jpg", "Expense Request"); ?>
                  
                   
                    <?php menuItem("view-pretty-cash-request.php", "petty_cash.jpg", "Petty Cash"); ?>
                  

                    <?php menuItem("view-advance-payment-request.php", "advance_request.jpg", "Advance Request"); ?>
         
                   
                    <?php menuItem("view-leave-request.php", "leave_request.jpg", "Leave Request"); ?>
                    <?php menuItem("view-resign-request.php", "resign.jpg", "Resign Request"); ?>
                   



                    <!-- ░░░ TASK GROUP ░░░ -->
                   
                    <?php menuItem("create-task.php", "create_task.jpg", "Create Task"); ?>
                    <?php menuItem("view-task.php", "today_task.jpg", "Today Task"); ?>
                  
               
                    <?php menuItem("view-assets.php", "today_task.jpg", "Assets Request"); ?>

                   
                    <?php menuItem("view-housekeeping.php", "house-keeping.png", "House keeping"); ?>
                  
                   
                    <?php menuItem("view-maintenance.php", "maintenance.png", "maintenance"); ?>
                  
                   
                    <?php menuItem("view-cleanliness.php", "throw-trash.png", "cleanliness"); ?>

                    <?php menuItem("my-added-employees.php", "referemp.jpeg", "Employees"); ?>
                  
                  
 
                </div>

            </div>

        </div>
    </main>

    <?php include_once 'footer.php'; ?>

    <!-- Only Essential JS -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
 
    <script src="js/main.js"></script>


</body>

</html>