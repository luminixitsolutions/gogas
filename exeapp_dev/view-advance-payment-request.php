<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$user_id = $_SESSION['User']['id'];
$PageName = "Advance Payment Request";
$Page = "Recharge";
$WallMsg = "NotShow";
// Advance requests: self + employees under this user (UnderUser = login)
$uid = $conn->real_escape_string($user_id);
$sql = "SELECT a.*, tu.Fname AS EmpFname, tu.Lname AS EmpLname 
        FROM tbl_advance_salary a 
        LEFT JOIN tbl_users tu ON tu.id = a.UserId 
        WHERE a.UserId = '$uid' OR a.UserId IN (SELECT id FROM tbl_users WHERE UnderUser = '$uid' AND Status = '1') 
        ORDER BY a.id DESC";
$advance_list = getList($sql);
if (!is_array($advance_list)) $advance_list = array();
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
            --adv-header-bg: #1a7a4d;
            --adv-accent: #1a7a4d;
            --adv-accent-light: #e8f5ef;
            --adv-pending: #f59e0b;
            --adv-pending-bg: #fef3c7;
            --adv-approved: #059669;
            --adv-approved-bg: #d1fae5;
            --adv-rejected: #dc2626;
            --adv-rejected-bg: #fee2e2;
            --adv-card-shadow: 0 4px 14px rgba(0,0,0,0.06);
            --adv-card-radius: 14px;
        }
        .adv-page-header {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .adv-page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }
        .adv-btn-new {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 1rem;
            background: var(--adv-accent);
            color: #fff !important;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(26, 122, 77, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .adv-btn-new:hover {
            color: #fff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26, 122, 77, 0.4);
        }
        .adv-card {
            background: #fff;
            border-radius: var(--adv-card-radius);
            box-shadow: var(--adv-card-shadow);
            border: none;
            overflow: hidden;
            margin-bottom: 1rem;
            transition: box-shadow 0.2s ease;
        }
        .adv-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        .adv-card .card-body {
            padding: 1.25rem 1.35rem;
        }
        .adv-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #9ca3af;
            margin-bottom: 0.25rem;
        }
        .adv-emp-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.35rem;
        }
        .adv-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--adv-accent);
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }
        .adv-meta {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }
        .adv-meta strong {
            color: #374151;
        }
        .adv-status-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }
        .adv-status-item {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8125rem;
        }
        .adv-status-item .label {
            font-weight: 600;
            color: #374151;
        }
        .adv-badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .adv-badge--pending {
            background: var(--adv-pending-bg);
            color: var(--adv-pending);
        }
        .adv-badge--approved {
            background: var(--adv-approved-bg);
            color: var(--adv-approved);
        }
        .adv-badge--rejected {
            background: var(--adv-rejected-bg);
            color: var(--adv-rejected);
        }
        .adv-empty {
            text-align: center;
            padding: 2.5rem 1.5rem;
            background: #f9fafb;
            border-radius: var(--adv-card-radius);
            border: 1px dashed #e5e7eb;
        }
        .adv-empty-icon {
            font-size: 2.5rem;
            color: #d1d5db;
            margin-bottom: 0.75rem;
        }
        .adv-empty-title {
            font-size: 1rem;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }
        .adv-empty-text {
            font-size: 0.875rem;
            color: #9ca3af;
        }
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
                <div class="adv-page-header">
                    <!-- <h1 class="adv-page-title">Advance Payment Request</h1> -->
                    <a href="add-advance-payment-request.php" class="adv-btn-new">
                        <i class="fa fa-plus" aria-hidden="true"></i> New Req.
                    </a>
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
                <div class="card adv-card">
                    <div class="card-body">
                        <div class="adv-label">Employee</div>
                        <div class="adv-emp-name"><?php echo htmlspecialchars($empName); ?></div>
                        <div class="adv-amount">&#8377; <?php echo number_format((float)($result['AdvanceSalary'] ?? 0), 2); ?></div>
                        <div class="adv-meta">
                            <?php if (!empty(trim($result['Narration'] ?? ''))) { ?>
                                <?php echo nl2br(htmlspecialchars($result['Narration'])); ?><br>
                            <?php } ?>
                            <strong>Req. Date:</strong> <?php echo $reqDate; ?>
                        </div>
                        <div class="adv-status-row">
                            <div class="adv-status-item">
                                <span class="label">Station Head:</span>
                                <span class="adv-badge adv-badge--<?php echo $mgrClass; ?>"><?php echo $mgrText; ?></span>
                            </div>
                            <div class="adv-status-item">
                                <span class="label">HR Department:</span>
                                <span class="adv-badge adv-badge--<?php echo $hrClass; ?>"><?php echo $hrText; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if (empty($advance_list)) { ?>
                <div class="adv-empty">
                    <div class="adv-empty-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></div>
                    <div class="adv-empty-title">No advance requests</div>
                    <div class="adv-empty-text">You haven't raised any advance requests yet, or none for employees under you.</div>
                    <a href="add-advance-payment-request.php" class="adv-btn-new mt-3 d-inline-block">New Request</a>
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
