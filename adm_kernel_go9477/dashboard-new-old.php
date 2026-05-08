<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$MainPage = "Dashboard";
$Page = "Dashboard";
$user_id = $_SESSION['Admin']['id'];
// GET parameters
$uid  = $_GET['user_id'] ?? '';
$lat  = $_GET['lat'] ?? '';
$long = $_GET['lng'] ?? '';

/* ==============================
   USER FETCH LOGIC (DO NOT REMOVE)
============================== */

if ($uid == '') {
    // Use session user
    if ($user_id != '') {
        $sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
        $row   = getRecord($sql11);
        $_SESSION['Admin'] = $row;
    } else {
        // Safety fallback (should not happen normally)
        $row = [];
    }
} else {
    // Use GET user_id
    $sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
    $row   = getRecord($sql11);
    $_SESSION['Admin'] = $row;
}
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);
$Roll = $row77['Roll'];
$UserCat = $row77['CatId'];
$Options = explode(',', $row77['Options']);
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - Dashboard</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />
    <?php include_once 'header_script.php'; ?>
</head>

<body>
    
    <div id="pageLoader">
    <div class="loader-box">
        <!-- ✅ Put your own logo here -->
        <img src="logo.jpeg" class="loader-img" alt="Loading...">
    </div>
</div>
    <style type="text/css">
        .mr_5 {
            margin-right: 3rem !important;
        }

        h6,
        .h6 {
            font-size: 12px;
        }
    </style>
    
    <style>
.dashboard-card {
    
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: transform 0.2s, box-shadow 0.2s;
  text-decoration: none;
  display: block;
}
.dashboard-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.dashboard-card .card-body {
  padding: 20px;
}
.dashboard-card h6 {
  color: #333;
  font-weight: 600;
  margin-bottom: 5px;
}
.dashboard-card .count {
  font-size: 24px;
  font-weight: bold;
  color: #016bb5;
}
/* ✅ FULL PAGE LOADER */
/* ✅ FULL PAGE LOADER */
#pageLoader{
    position: fixed;
    width: 100%;
    height: 100%;

    /* ✅ BACKGROUND COLOR ADDED */
    background: linear-gradient(135deg, #016bb5, #016bb5);

    z-index: 999999;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Loader box */
.loader-box{
    text-align: center;
}

/* Loader image */
.loader-img{
    width: 90px;
    height: auto;
    margin-bottom: 12px;
    background: #ffffff;
    padding: 12px;
    border-radius: 12px;
}

/* Loading text */
.loader-text{
    font-weight: 600;
    font-size: 15px;
    color: #ffffff;
    letter-spacing: 1px;
}


</style>
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

            <?php include_once 'top_header.php';
            include_once 'sidebar.php'; ?>


            <div class="layout-container">




                <div class="layout-content">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
                        </div>

                        <div class="row">
                            <?php if($Roll == 1){?>
<div class="col-sm-6 col-xl-12">
<h5>Admin Dashboard</h5>
</div>
                            
                            
                            <?php } if($Roll != 1){
                            if(in_array("17", $Options) || in_array("18", $Options) || in_array("28", $Options) || in_array("47", $Options) || in_array("48", $Options)){
                            ?>
                            
                            
      <?php include 'inc-nso-dashboard.php';?>  
                          
                    <?php } } ?>        
                            
                            
                            
                            <?php if(in_array("52", $Options) || in_array("53", $Options) || in_array("54", $Options) || in_array("55", $Options) || in_array("56", $Options) || in_array("57", $Options) || in_array("59", $Options)){?>
          
                           
                            
                            <?php  if(in_array("54", $Options)){?>
                           
                            <div class="col-sm-6 col-xl-2">
                                <a href="view-customers.php" class="dashboard-card">
                                    <div class="card mb-4 bg-pattern-3-dark">
                                        <div class="card-body" style="padding-top: 15px; padding-bottom: 15px; padding-right: 5px; padding-left: 10px;">
                                            <div class="d-flex align-items-center">

                                                <div class="ml-3">
                                                    <h6 class="mb-0" style="color: black;">Pump</h6>
                                                    <div class="count"><?php
                                                                            $sql4 = "SELECT tu.*,tut.Name As User_Type FROM tbl_users tu LEFT JOIN tbl_user_type tut ON tu.UserType=tut.id WHERE tu.Roll=5";
                                                                            echo $rncnt4 = getRow($sql4);

                                                                            ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php } if(in_array("56", $Options)){?>
                            <div class="col-sm-6 col-xl-2">
                                <a href="view-employee.php" class="dashboard-card">
                                    <div class="card mb-4 bg-pattern-3-dark">
                                        <div class="card-body" style="padding-top: 15px; padding-bottom: 15px; padding-right: 5px; padding-left: 10px;">
                                            <div class="d-flex align-items-center">

                                                <div class="ml-3">
                                                    <h6 class="mb-0" style="color: black;">Employee</h6>
                                                    <div class="count"><?php
                                                                            $sql4 = "SELECT * FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
                                                                            echo $rncnt4 = getRow($sql4);

                                                                            ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-sm-6 col-xl-2">
                                <a href="other-employee.php" class="dashboard-card">
                                    <div class="card mb-4 bg-pattern-3-dark">
                                        <div class="card-body" style="padding-top: 15px; padding-bottom: 15px; padding-right: 5px; padding-left: 10px;">
                                            <div class="d-flex align-items-center">

                                                <div class="ml-3">
                                                    <h6 class="mb-0" style="color: black;">Other Employee</h6>
                                                    <div class="count"><?php
                                                                            $sql4 = "SELECT * FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=1 AND Status=1";
                                                                            echo $rncnt4 = getRow($sql4);

                                                                            ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php } if(in_array("57", $Options)){?>
                            <div class="col-sm-6 col-xl-2">
                                <a href="view-vendors.php" class="dashboard-card">
                                    <div class="card mb-4 bg-pattern-3-dark">
                                        <div class="card-body" style="padding-top: 15px; padding-bottom: 15px; padding-right: 5px; padding-left: 10px;">
                                            <div class="d-flex align-items-center">

                                                <div class="ml-3">
                                                    <h6 class="mb-0" style="color: black;">Vendors</h6>
                                                    <div class="count"><?php
                                                                            $sql4 = "SELECT * FROM tbl_users WHERE Roll=3";
                                                                            echo $rncnt4 = getRow($sql4);

                                                                            ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php } if(in_array("59", $Options)){?>
                           
                            <div class="col-sm-6 col-xl-2">
                                <a href="view-freelancer.php" class="dashboard-card">
                                    <div class="card mb-4 bg-pattern-3-dark">
                                        <div class="card-body" style="padding-top: 15px; padding-bottom: 15px; padding-right: 5px; padding-left: 10px;">
                                            <div class="d-flex align-items-center">

                                                <div class="ml-3">
                                                    <h6 class="mb-0" style="color: black;">Freelancer/Business Partner</h6>
                                                    <div class="count"><?php
                                                                           $sql4 = "SELECT * FROM tbl_users WHERE Roll IN(9,22,23)";
                                                                            echo $rncnt4 = getRow($sql4);

                                                                            ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php } } ?>






                        </div>



                    </div>





                    <?php include_once 'footer.php'; ?>

                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>


    <?php include_once 'footer_script.php'; ?>
<script>
window.addEventListener("load", function(){
    setTimeout(function(){
        document.getElementById("pageLoader").style.display = "none";
    }, 500); // smooth delay
});
</script>
    
</body>

</html>