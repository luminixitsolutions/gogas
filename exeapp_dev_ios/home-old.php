<?php 
session_start();
$sessionid = session_id();
require_once 'config.php';

$PageName = "Home";

$user_id = $_SESSION['User']['id'];
$uid = $_REQUEST['user_id']; 
$lat = $_REQUEST['lat']; 
$long = $_REQUEST['lng']; 
if($_REQUEST['user_id'] == ''){
$sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}   
else{
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}
$Roll = $row['Roll'];
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">

    <style>
        /* Popup Styles */
        #popupOverlay {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            display: flex; justify-content: center; align-items: center;
            z-index: 9999;
        }
        #popupContainer {
            background: #fff; border-radius: 12px;
            width: 400px; text-align: center;
            animation: popupIn 0.5s ease-in-out;
            box-shadow: 0 0 25px rgba(0,0,0,0.6);
        }
        @keyframes popupIn {
            from { transform: scale(0.7); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        #popupContainer img { width: 100%; display: block; }
        #loadingText { font-size: 20px; font-weight: bold; margin: 15px 0; }
        #closePopup {
            position: absolute; top: 10px; right: 10px;
            padding: 6px 12px; border-radius: 6px;
            border: none; background: #ff3b3b; color: #fff;
            cursor: not-allowed; opacity: 0.6;
        }
        #closePopup.enabled {
            cursor: pointer; opacity: 1; background: #28a745;
        }

        /* Home UI */
        body { font-family: 'Roboto', sans-serif; background: #f8f9fa; }
        .hero-banner {
            background: linear-gradient(135deg,#667eea,#764ba2);
            color: #fff; border-radius: 15px;
            padding: 25px; margin: 20px 0; text-align: center;
        }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

<?php 
/* POPUP SYSTEM */
$showPopup = true;

if (isset($_SESSION['last_popup_time'])) {
    if (time() - $_SESSION['last_popup_time'] < 7200) {
        $showPopup = false;
    }
}

if ($showPopup) {
    $_SESSION['last_popup_time'] = time();
    
    $sql66 = "SELECT * FROM tbl_popup_image WHERE Status=1 AND id=1";
    if (getRow($sql66) > 0) {
        $row66 = getRecord($sql66);
?>
<!-- <div id="popupOverlay">
    <div id="popupContainer">
        <img src="../uploads/<?php echo $row66['Photo']; ?>">
        <div id="loadingText">Loading... 10s</div>
        <button id="closePopup" disabled>Close</button>
    </div>
</div> -->
<?php 
    }
}
?>

<?php include_once 'sidebar.php'; ?>

<!-- Main Content -->
<main class="flex-shrink-0 main">
    <?php include_once 'top_header.php'; ?>

    <div class="main-container text-center" style="background:#fff;">
        <div class="container mb-4">

            <!--<div class="hero-banner" data-aos="fade-down">-->
            <!--    <h4>👋 Welcome, <?php echo $_SESSION['User']['Fname']; ?>!</h4>-->
                <!-- <p>CL : <?php echo $Cl;?> | EL : <?php echo $El;?></p> -->
            <!--</div>-->

            <!-- GROUP MENU START -->
            <div class="row justify-content-equal no-gutters mt-2">

                <?php 
                function menuIcon($group, $image, $title) {
                    echo '
                    <div class="col-4 col-md-2 mb-3">
                        <a href="sub-menu.php?group='.$group.'">
                            <div class="avatar avatar-70 mb-1 rounded">
                                <div class="background"><img src="icons/'.$image.'"></div>
                            </div>
                            <p class="text-secondary"><small>'.$title.'</small></p>
                        </a>
                    </div>';
                }
                
                function isAdvanceActive() {
    $today = date('Y-m-d');

    // 25th of current month
    $startDate = date('Y-m-25');

    // Last day of current month
    $endDate = date('Y-m-t'); // "t" gives total days in month

    return ($today >= $startDate && $today <= $endDate);
}

                menuIcon("attendance", "attendance.jpg", "Attendance Req");
                menuIcon("expenses", "multiple_expenses_2.jpg", "Expenses");
               
                menuIcon("advance", "advance.jpg", "Advance");
                
                menuIcon("leave", "leave_request.jpg", "Leave & Resign");
                //menuIcon("vendors", "vendors.jpg", "Vendors");
                //menuIcon("manager", "store_manager_duties.jpg", "Manager Duties");
                menuIcon("tasks", "create_task.jpg", "Tasks");
                // menuIcon("employee", "referemp.jpeg", "Employee");
                menuIcon("company", "company-policy.jpg", "Company");
                
                 menuIcon("housekeeping", "company-policy.jpg", "housekeeping");
                  menuIcon("maintenance", "company-policy.jpg", "maintenance");
                   menuIcon("cleanliness", "company-policy.jpg", "cleanliness");
                //menuIcon("controlroom", "control_room.jpg", "Control Room");
                 //menuIcon("refer", "referemp.jpeg", "Refer & Earn");
                //menuIcon("prrequest", "leave_request.jpg", "PR Request");
                ?>

                <!-- Logout -->
                <!--<div class="col-4 col-md-2 mb-3">-->
                <!--    <a href="javascript:void(0)" onclick="logout()">-->
                <!--        <div class="avatar avatar-70 mb-1 rounded">-->
                <!--            <div class="background"><img src="icons/logout.jpg"></div>-->
                <!--        </div>-->
                <!--        <p class="text-secondary"><small>Logout</small></p>-->
                <!--    </a>-->
                <!--</div>-->

<div class="col-4 col-md-2 mb-3">
                        <a href="all_type_file_upload.php">
                            <div class="avatar avatar-70 mb-1 rounded">
                                <div class="background"><img src="icons/company-policy.jpg"></div>
                            </div>
                            <p class="text-secondary"><small>TEst Upload Image</small></p>
                        </a>
                    </div>
                    
            </div>
            <!-- GROUP MENU END -->

        </div>
    </div>

</main>

<?php include_once 'footer.php'; ?>

<!-- Scripts -->
<script src="dist/aos.js"></script>
<script>AOS.init({ easing: 'ease-in-out-sine' });</script>

<script>
/* Popup Countdown */
let countdown = 10;
const loadingText = document.getElementById("loadingText");
const closePopup = document.getElementById("closePopup");
const popupOverlay = document.getElementById("popupOverlay");

if (closePopup) {
    const interval = setInterval(() => {
        countdown--;
        loadingText.textContent = `Loading... ${countdown}s`;

        if (countdown <= 0) {
            clearInterval(interval);
            loadingText.textContent = "You can now close the Noticeboard!";
            closePopup.disabled = false;
            closePopup.classList.add("enabled");
            closePopup.innerHTML = "Close";
        }
    }, 1000);

    closePopup.addEventListener("click", () => {
        if (!closePopup.disabled) {
            popupOverlay.style.display = "none";
        }
    });
}
</script>

<!-- Required JS -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/swiper/js/swiper.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
