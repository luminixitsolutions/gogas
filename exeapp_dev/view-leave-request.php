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
        WHERE l.UserId = '$uid' OR l.UserId IN (SELECT id FROM tbl_users WHERE UnderUser = '$uid' AND Status = '1')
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
        :root {
            --lv-accent: #1a7a4d;
            --lv-pending: #f59e0b;
            --lv-pending-bg: #fef3c7;
            --lv-approved: #059669;
            --lv-approved-bg: #d1fae5;
            --lv-rejected: #dc2626;
            --lv-rejected-bg: #fee2e2;
            --lv-card-shadow: 0 4px 14px rgba(0,0,0,0.06);
            --lv-card-radius: 14px;
        }
        .lv-page-header { display: flex; align-items: center; justify-content: flex-end; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem; }
        .lv-btn-new {
            display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.5rem 1rem; background: var(--lv-accent); color: #fff !important;
            border-radius: 999px; font-weight: 600; font-size: 0.9rem; text-decoration: none; box-shadow: 0 2px 8px rgba(26,122,77,0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .lv-btn-new:hover { color: #fff !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,122,77,0.4); }
        .lv-card { background: #fff; border-radius: var(--lv-card-radius); box-shadow: var(--lv-card-shadow); border: none; margin-bottom: 1rem; overflow: hidden; transition: box-shadow 0.2s ease; }
        .lv-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        .lv-card .card-body { padding: 1.25rem 1.35rem; }
        .lv-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em; color: #9ca3af; margin-bottom: 0.25rem; }
        .lv-emp-name { font-size: 1.1rem; font-weight: 700; color: #111827; margin-bottom: 0.2rem; }
        .lv-leave-type { font-size: 0.875rem; color: var(--lv-accent); font-weight: 600; margin-bottom: 0.5rem; }
        .lv-meta { font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem; }
        .lv-meta strong { color: #374151; }
        .lv-reason { font-size: 0.875rem; color: #4b5563; margin-bottom: 1rem; padding: 0.5rem 0; border-top: 1px solid #f3f4f6; }
        .lv-approval-note { font-size: 0.7rem; color: #9ca3af; margin-bottom: 0.5rem; }
        .lv-status-row { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; }
        .lv-status-item { display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.8125rem; }
        .lv-status-item .label { font-weight: 600; color: #374151; }
        .lv-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .lv-badge--pending { background: var(--lv-pending-bg); color: var(--lv-pending); }
        .lv-badge--approved { background: var(--lv-approved-bg); color: var(--lv-approved); }
        .lv-badge--rejected { background: var(--lv-rejected-bg); color: var(--lv-rejected); }
        .lv-empty { text-align: center; padding: 2.5rem 1.5rem; background: #f9fafb; border-radius: var(--lv-card-radius); border: 1px dashed #e5e7eb; }
        .lv-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
        .lv-empty-title { font-size: 1rem; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem; }
        .lv-empty-text { font-size: 0.875rem; color: #9ca3af; }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <!-- page content start -->
        <div class="main-container">
            <div class="container">
                <div class="lv-page-header">
                    <a href="add-leave-request.php" class="lv-btn-new"><i class="fa fa-plus" aria-hidden="true"></i> New Req.</a>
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
                <div class="card lv-card">
                    <div class="card-body">
                        <div class="lv-label">Employee</div>
                        <div class="lv-emp-name"><?php echo htmlspecialchars($empName); ?></div>
                        <div class="lv-leave-type"><?php echo htmlspecialchars($leaveTypeLabel); ?><?php echo htmlspecialchars($halfTypeLabel); ?></div>
                        <div class="lv-meta">
                            <strong>Leave:</strong> <?php echo $fromDate; ?><?php if ($fromDate !== $toDate) { ?> – <?php echo $toDate; } ?> &nbsp;|&nbsp;
                            <strong>Days:</strong> <?php echo $totDays; ?> &nbsp;|&nbsp;
                            <strong>Applied:</strong> <?php echo $reqDate; ?>
                        </div>
                        <?php if ($narration !== '') { ?>
                        <div class="lv-reason"><strong>Reason:</strong> <?php echo nl2br($narration); ?></div>
                        <?php } ?>
                        <div class="lv-approval-note">Station Head and HR approval required.</div>
                        <div class="lv-status-row">
                            <div class="lv-status-item">
                                <span class="label">Station Head:</span>
                                <span class="lv-badge lv-badge--<?php echo $mgrClass; ?>"><?php echo $mgrText; ?></span>
                            </div>
                            <div class="lv-status-item">
                                <span class="label">HR Department:</span>
                                <span class="lv-badge lv-badge--<?php echo $hrClass; ?>"><?php echo $hrText; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if (empty($list)) { ?>
                <div class="lv-empty">
                    <div class="lv-empty-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></div>
                    <div class="lv-empty-title">No leave requests</div>
                    <div class="lv-empty-text">You haven’t applied any leave yet, or none for employees under you.</div>
                    <a href="add-leave-request.php" class="lv-btn-new mt-3 d-inline-block">New Request</a>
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
