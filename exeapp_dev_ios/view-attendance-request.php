<?php session_start();
require_once 'config.php';
$user_id = $_SESSION['User']['id'];
$PageName = "Attendance Request";
$Page = "Recharge";
$WallMsg = "NotShow"; ?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
    body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
    .app-card{ background: #ffffff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
    .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
    .limit-box{ background: linear-gradient(135deg,#e0e7ff,#eef2ff); padding: 12px; border-radius: 12px; margin-bottom: 15px; font-size: 14px; }
    .limit-box span{ font-weight: 600; color: #016bb5; }
    .app-submit, .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: white !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; }
    .app-submit:hover, .btn-pretty:hover{ opacity: 0.9; color: white !important; }
    .pretty-page-title{ font-size: 18px; font-weight: 600; color: #1a1a1a; }
    .pretty-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-bottom: 16px; border: none; }
    .pretty-card .card-type{ font-size: 18px; font-weight: 700; color: #016bb5; margin-bottom: 12px; }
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
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <!-- page content start -->
<?php
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_invoice WHERE id = '$id'";
  $conn->query($sql11);
  ?>
    <script type="text/javascript">
      //alert("Deleted Successfully!");
      window.location.href="view-vendor-expenses.php";
    </script>
<?php } ?>



        <div class="main-container">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                    <h5 class="mb-0 pretty-page-title">Attendance Requests</h5>
                    <a href="add-attendance-request.php" class="btn-pretty"><i class="fa fa-plus mr-1"></i> New Req.</a>
                </div>

                        <?php
                            $MainBrEmp = isset($MainBrEmp) ? $MainBrEmp : 0;
                            $sql = "SELECT ar.*, u.Fname, u.Lname 
                                 FROM tbl_attendance_request ar 
                                 LEFT JOIN tbl_users u ON u.id = ar.UserId 
                                 WHERE (ar.UserId='" . $conn->real_escape_string($user_id) . "' OR ar.CreatedBy='" . $conn->real_escape_string($user_id) . "') 
                                 ORDER BY ar.id DESC";
                            $row = getList($sql);
                            if (!is_array($row)) $row = array();
                            foreach($row as $result){
                                $empName = trim(($result['Fname'] ?? '') . ' ' . ($result['Lname'] ?? ''));
                                if ($empName === '') $empName = 'Employee #' . ($result['UserId'] ?? '');
                                $isDay = ($result['AttRoll'] ?? '0') == '0';
                                $mgrStat = $result['ManagerStatus'] ?? '0';
                                $hrStat = $result['HrStatus'] ?? '0';
                                $bdmStat = $result['BdmStatus'] ?? '0';
                                $isMine = ($result['UserId'] ?? '') == $user_id;
                            ?>
                        <div class="pretty-card">
                            <div class="card-type"><?php echo $isDay ? 'DAY' : 'NIGHT'; ?></div>
                            <div class="meta">
                                <strong><i class="fa fa-user-o mr-1"></i> <?php echo htmlspecialchars($empName); ?></strong>
                                <?php if (!$isMine) { ?> <span class="text-muted">(on behalf)</span><?php } ?>
                            </div>
                            <div class="meta"><strong>Req. Date:</strong> <?php echo date("d M Y", strtotime(str_replace('-', '/', $result['ReqDate'] ?? ''))); ?></div>
                            <div class="meta">
                                <strong>In:</strong> <?php echo date("d/m/Y", strtotime(str_replace('-', '/', $result['FromDate'] ?? ''))); ?> <?php echo date("h:i A", strtotime($result['FromTime'] ?? '00:00')); ?>
                                &nbsp;|&nbsp; <strong>Out:</strong> <?php echo date("d/m/Y", strtotime(str_replace('-', '/', $result['ToDate'] ?? ''))); ?> <?php echo date("h:i A", strtotime($result['ToTime'] ?? '00:00')); ?>
                            </div>
                            <?php if (!empty(trim($result['Narration'] ?? ''))) { ?>
                            <div class="meta"><strong>Comment:</strong> <?php echo htmlspecialchars($result['Narration']); ?></div>
                            <?php } ?>
                            <div class="status-block mb-0">
                                <div class="status-label">Approval</div>
                                <div class="status-val">
                                    <span class="mr-3">Manager: <?php if($mgrStat=='1'){ ?><span class="badge-approved">Approved</span><?php } elseif($mgrStat=='2'){ ?><span class="badge-rejected">Rejected</span><?php } else { ?><span class="badge-pending">Pending</span><?php } ?></span>
                                   
                                    <span class="mr-3">HR: <?php if($hrStat=='1'){ ?><span class="badge-approved">Approved</span><?php } elseif($hrStat=='2'){ ?><span class="badge-rejected">Rejected</span><?php } else { ?><span class="badge-pending">Pending</span><?php } ?></span>
                                   
                                </div>
                            </div>
                        </div>
                         <?php } ?>
                         <?php if (empty($row)) { ?>
                        <div class="pretty-empty">
                            <div class="icon-wrap"><i class="fa fa-calendar-check-o"></i></div>
                            <p class="msg">No attendance requests yet.</p>
                            <a href="add-attendance-request.php" class="btn-pretty">Create first request</a>
                        </div>
                         <?php } ?>
                        
                        <input type="text" class="Exp_Id" value="">
                    
                    <div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        
        <h5 class="modal-title">Are you sure?</h5>
      </div>
      <div class="modal-body">
          
        <button type="button" class="btn btn-success" onclick="delete()">YES</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">NO</button>
      </div>
     
    </div>

  </div>
</div>

            </div>
        </div>
    </main>

<?php include 'footer.php';?>
    <!-- Required jquery and libraries -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>


    <!-- page level custom script -->
    <script src="js/app.js"></script>
<script>
    function getExpId(id){
        $('#myModal').modal('show');
        $('.Exp_Id').val(id);
    }
    
     
</script>
   
</body>

</html>
