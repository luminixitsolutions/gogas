<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$user_id = $_SESSION['User']['id'];
$PageName = "Advance Payment Request";
$Page = "Recharge";
$WallMsg = "NotShow";

$uid_esc = $conn->real_escape_string((string)$user_id);
$filter_uid = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$scope_where = '';

$filter_denied = false;
if ($filter_uid > 0) {
    $fid = $conn->real_escape_string((string)$filter_uid);
    if ($filter_uid === (int)$user_id) {
        // Requests for this login OR filed by this login for someone else (UserId may be a team member, e.g. 1627 with CreatedBy=2)
        $scope_where = "(a.UserId = '$fid' OR a.CreatedBy = '$fid')";
    } else {
        $canView = getRecord(
            "SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string((string)$filter_uid) . "' AND Status='1' 
            AND (UnderUser='" . $uid_esc . "' OR UnderFrId='" . $uid_esc . "')"
        );
        if (!empty($canView)) {
            $scope_where = "a.UserId = '$fid'";
        } else {
            $scope_where = '1=0';
            $filter_denied = true;
        }
    }
} else {
    // Self + team + any request this user submitted on behalf of others (CreatedBy)
    $scope_where = "a.UserId = '$uid_esc' 
        OR a.CreatedBy = '$uid_esc' 
        OR a.UserId IN (SELECT id FROM tbl_users WHERE Status = '1' AND (UnderUser = '$uid_esc' OR UnderFrId = '$uid_esc'))";
}

$sql = "SELECT a.*, tu.Fname AS EmpFname, tu.Lname AS EmpLname 
        FROM tbl_advance_salary a 
        LEFT JOIN tbl_users tu ON tu.id = a.UserId 
        WHERE ($scope_where) 
        ORDER BY a.id DESC";
$advance_list = getList($sql);
if (!is_array($advance_list)) {
    $advance_list = array();
}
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
    .pretty-page-title{ font-size: 14px; font-weight: 600; color: #1a1a1a; white-space: nowrap; }
    .btn-pretty{ padding: 8px 12px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 12px; transition: 0.3s; text-decoration: none; display: inline-block; white-space: nowrap; }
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
                    <h5 class="mb-0 pretty-page-title">💰 Advance Payment Request</h5>
                    <a href="add-advance-payment-request.php" class="btn-pretty"><i class="fa fa-plus mr-1"></i> New Req.</a>
                </div>

                <?php
                foreach ($advance_list as $result) {
                    $empName = trim(($result['EmpFname'] ?? '') . ' ' . ($result['EmpLname'] ?? ''));
                    if ($result['UserId'] == $user_id) {
                        $empName = $empName ? $empName . ' (Me)' : 'Me';
                    }
                    if ($empName === '') $empName = '—';
                    $mgrClass = $result['ManagerStatus'] == '1' ? 'approved' : ($result['ManagerStatus'] == '2' ? 'rejected' : 'pending');
                    $hrClass = $result['HrStatus'] == '1' ? 'approved' : ($result['HrStatus'] == '2' ? 'rejected' : 'pending');
                    $mgrText = $result['ManagerStatus'] == '1' ? 'Approved' : ($result['ManagerStatus'] == '2' ? 'Rejected' : 'Pending');
                    $hrText = $result['HrStatus'] == '1' ? 'Approved' : ($result['HrStatus'] == '2' ? 'Rejected' : 'Pending');
                    $reqDate = $result['AdvanceDate'] ? date('d/m/Y', strtotime($result['AdvanceDate'])) : '—';
                ?>
                <div class="pretty-card">
                    <div class="meta"><strong><?php echo htmlspecialchars($empName); ?></strong></div>
                    <div class="amount">&#8377; <?php echo number_format((float)($result['AdvanceSalary'] ?? 0), 2); ?></div>
                    <div class="meta">
                        <?php if (!empty(trim($result['Narration'] ?? ''))) { ?>
                            <?php echo nl2br(htmlspecialchars($result['Narration'])); ?><br>
                        <?php } ?>
                        <strong>Req. Date:</strong> <?php echo $reqDate; ?>
                    </div>
                    <div class="status-block mb-0">
                        <div class="status-label">Approval</div>
                        <div class="status-val">
                            Station Head: <span class="badge-<?php echo $mgrClass; ?>"><?php echo $mgrText; ?></span>
                            &nbsp;|&nbsp; Finance: <span class="badge-<?php echo $hrClass; ?>"><?php echo $hrText; ?></span>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if (empty($advance_list)) { ?>
                <div class="pretty-empty">
                    <div class="icon-wrap"><i class="fa fa-file-text-o"></i></div>
                    <p class="msg"><?php echo $filter_denied ? 'Cannot view these requests' : 'No advance requests'; ?></p>
                    <p class="text-muted small mb-3"><?php echo $filter_denied ? 'You do not have access to this employee\'s advance list, or the user was not found.' : 'You haven\'t raised any advance requests yet.'; ?></p>
                    <?php if (!$filter_denied) { ?>
                    <a href="add-advance-payment-request.php" class="btn-pretty">New Request</a>
                    <?php } ?>
                </div>
                <?php } ?>

                <input type="text" class="Exp_Id" value="" style="position:absolute;left:-9999px;" aria-hidden="true">

                <div id="myModal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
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
