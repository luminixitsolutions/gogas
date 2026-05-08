<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$user_id = $_SESSION['User']['id'];
$PageName = "Leave Request";
$Page = "Recharge";
$WallMsg = "NotShow";

$uid = $conn->real_escape_string($user_id);
$sql = "SELECT l.*, tu.Fname AS EmpFname, tu.Lname AS EmpLname
        FROM tbl_leave_request l
        LEFT JOIN tbl_users tu ON tu.id = l.UserId
        WHERE l.CreatedBy = '$uid' OR l.UserId IN (SELECT id FROM tbl_users WHERE UnderFrId = '$uid' AND Status = '1')
        ORDER BY l.id DESC";
$list = getList($sql);
if (!is_array($list)) $list = array();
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
    .pretty-page-title{ font-size: 18px; font-weight: 600; color: #1a1a1a; }
    .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; }
    .btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
    .pretty-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-bottom: 16px; border: none; }
    .pretty-card .amount, .pretty-card .card-type{ font-size: 18px; font-weight: 700; color: #016bb5; margin-bottom: 12px; }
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
        <div class="main-container">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                    <h5 class="mb-0 pretty-page-title">📅 Leave Request</h5>
                    <a href="add-leave-request.php" class="btn-pretty"><i class="fa fa-plus mr-1"></i> New Req.</a>
                </div>

                <?php
                foreach ($list as $r) {
                    $empName = trim(($r['EmpFname'] ?? '') . ' ' . ($r['EmpLname'] ?? ''));
                    if (($r['UserId'] ?? 0) == $user_id) {
                        $empName = $empName ? $empName . ' (Me)' : 'Me';
                    }
                    if ($empName === '') $empName = '—';

                    $leaveTypeRaw = $r['LeaveType'] ?? '';
                    $leaveTypeLabel = '—';
                    if ($leaveTypeRaw === 'CL') $leaveTypeLabel = 'Casual / Sick Leave';
                    elseif ($leaveTypeRaw === 'PL') $leaveTypeLabel = 'Privilege Leave';
                    elseif ($leaveTypeRaw === 'MAT') $leaveTypeLabel = 'Maternity Leave';
                    elseif ($leaveTypeRaw === 'EL') $leaveTypeLabel = 'Earned Leave';

                    $halfTypeRaw = $r['HalfType'] ?? '';
                    $halfTypeLabel = '';
                    if ($halfTypeRaw === 'FIRST') $halfTypeLabel = ' · 1st Half (10:00 – 2:30)';
                    elseif ($halfTypeRaw === 'SECOND') $halfTypeLabel = ' · 2nd Half (2:30 – 7:00)';

                    $fromDate = !empty($r['FromDate']) ? date('d M Y', strtotime($r['FromDate'])) : '—';
                    $toDate = !empty($r['ToDate']) ? date('d M Y', strtotime($r['ToDate'])) : '—';
                    $reqDate = !empty($r['ReqDate']) ? date('d M Y', strtotime($r['ReqDate'])) : '—';
                    $totDays = $r['TotDays'] ?? '—';
                    $narration = htmlspecialchars($r['Narration'] ?? '');

                    $mgrStatus = (int)($r['ManagerStatus'] ?? 0);
                    $hrStatus = (int)($r['HrStatus'] ?? 0);
                    $mgrClass = $mgrStatus === 1 ? 'approved' : ($mgrStatus === 2 ? 'rejected' : 'pending');
                    $hrClass = $hrStatus === 1 ? 'approved' : ($hrStatus === 2 ? 'rejected' : 'pending');
                    $mgrText = $mgrStatus === 1 ? 'Approved' : ($mgrStatus === 2 ? 'Rejected' : 'Pending');
                    $hrText = $hrStatus === 1 ? 'Approved' : ($hrStatus === 2 ? 'Rejected' : 'Pending');
                ?>
                <div class="pretty-card">
                    <div class="meta"><strong><?php echo htmlspecialchars($empName); ?></strong></div>
                    <div class="card-type"><?php echo htmlspecialchars($leaveTypeLabel); ?><?php echo htmlspecialchars($halfTypeLabel); ?></div>
                    <div class="meta">
                        <strong>Leave:</strong> <?php echo $fromDate; ?><?php if ($fromDate !== $toDate) { ?> – <?php echo $toDate; } ?> &nbsp;|&nbsp;
                        <strong>Days:</strong> <?php echo $totDays; ?> &nbsp;|&nbsp;
                        <strong>Applied:</strong> <?php echo $reqDate; ?>
                    </div>
                    <?php if ($narration !== '') { ?>
                    <div class="meta"><strong>Reason:</strong> <?php echo nl2br($narration); ?></div>
                    <?php } ?>
                    <div class="status-block mb-0">
                        <div class="status-label">Approval</div>
                        <div class="status-val">
                            Station Head: <span class="badge-<?php echo $mgrClass; ?>"><?php echo $mgrText; ?></span>
                            &nbsp;|&nbsp; HR: <span class="badge-<?php echo $hrClass; ?>"><?php echo $hrText; ?></span>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if (empty($list)) { ?>
                <div class="pretty-empty">
                    <div class="icon-wrap"><i class="fa fa-calendar-check-o"></i></div>
                    <p class="msg">No leave requests</p>
                    <p class="text-muted small mb-3">You haven’t applied any leave yet.</p>
                    <a href="add-leave-request.php" class="btn-pretty">New Request</a>
                </div>
                <?php } ?>

                <input type="text" class="Exp_Id" value="" style="position:absolute;left:-9999px;" aria-hidden="true">
                <div id="myModal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Are you sure?</h5></div>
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
