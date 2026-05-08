<?php session_start();
require_once 'config.php';
$user_id = $_SESSION['User']['id'];
$UserId = $user_id;
$PageName = "Week Off";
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
    .pretty-page-title{ font-size: 18px; font-weight: 600; color: #1a1a1a; }
    .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; cursor: pointer; }
    .btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
    .pretty-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-bottom: 16px; border: none; }
    .pretty-card .meta{ font-size: 13px; color: #666; margin-bottom: 8px; }
    .pretty-empty{ background: #fff; border-radius: 18px; padding: 32px 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); text-align: center; }
    .pretty-empty .icon-wrap{ width: 72px; height: 72px; margin: 0 auto 16px; background: linear-gradient(135deg,#e0e7ff,#eef2ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .pretty-empty .icon-wrap i{ font-size: 32px; color: #016bb5; }
    .pretty-empty .msg{ font-size: 16px; font-weight: 500; color: #374151; margin-bottom: 20px; }
    .app-card .form-control{ border-radius: 12px; border: 2px solid #016bb5 !important; background: #f9fafc !important; }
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
                     <h5 class="mb-0 pretty-page-title">📅 Week Off</h5>
                     <button type="button" class="btn-pretty" data-toggle="modal" data-target="#punchModal">
                         <i class="fa fa-clock-o"></i> Punch In Week Off
                     </button>
                 </div>
                 
                 <!-- Punch In Modal -->
                 <div class="modal fade" id="punchModal" tabindex="-1" role="dialog" aria-labelledby="punchModalLabel" aria-hidden="true">
                     <div class="modal-dialog" role="document">
                         <div class="modal-content">
                             <div class="modal-header">
                                 <h5 class="modal-title" id="punchModalLabel">Week Off Punch In</h5>
                                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                     <span aria-hidden="true">&times;</span>
                                 </button>
                             </div>
                             <div class="modal-body">
                                 <form id="punchForm">
                                     <div class="form-group float-label active">
                       <label class="form-control-label">Choose Employee <span class="text-danger">*</span></label>
                       <!-- <input type="text" id="employee_search" class="form-control" placeholder="Search by name or phone..." autocomplete="off"> -->
                       <select id="employee_select" class="form-control mt-2" required>
                                                <option value="">Select employee (self or under you)</option>
                                                <?php
                                                $emp_list_sql = "SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
                                                    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
                                                    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderFrId='" . $conn->real_escape_string($UserId) . "') 
                                                    ORDER BY Fname, Lname";
                                                $emp_list = getList($emp_list_sql);
                                                if (!is_array($emp_list)) $emp_list = array();
                                                $selected_uid = (int)($row7['UserId'] ?? $UserId);
                                                if (!empty($emp_list) && is_array($emp_list)) {
                                                    foreach ($emp_list as $emp) {
                                                        $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && $emp['id'] == $UserId ? ' — Me' : '');
                                                        $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                                                        $phone = isset($emp['Phone']) ? htmlspecialchars($emp['Phone']) : '';
                                                ?>
                                                <option value="<?php echo $eid; ?>" data-phone="<?php echo $phone; ?>" data-label="<?php echo htmlspecialchars($label); ?>" <?php if ($eid && $eid == $selected_uid) echo ' selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                       <div id="employee_filter_list" class="mt-2" style="max-height:220px;overflow-y:auto;display:none;border:1px solid #ddd;border-radius:4px;background:#fff;"></div>
                   </div>
                                     <div class="form-group">
                                         <label for="punch_date">Select Date:</label>
                                         <input type="date" class="form-control" id="punch_date" name="punch_date" value="<?php echo date('Y-m-d'); ?>" required>
                                     </div>
                                     <div class="form-group">
                                         <label for="reason">Comments (Optional):</label>
                                         <textarea class="form-control" id="reason" name="reason" rows="3" placeholder=""></textarea>
                                     </div>
                                 </form>
                             </div>
                             <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                 <button type="button" class="btn btn-primary" onclick="submitPunch()">Punch In</button>
                             </div>
                         </div>
                     </div>
                 </div>
                <!-- Week Off Punch Records Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fa fa-clock-o"></i> Week Off Punch Records</h4>
                        <div id="punchRecords">
                            <?php 
                            $punch_sql = "SELECT * FROM tbl_week_off_punch WHERE user_id='$user_id' ORDER BY punch_date DESC, punch_time DESC";
                            $rncnt = getRow($punch_sql);
                            $punch_records = getList($punch_sql);
                            if($rncnt > 0) {
                                foreach($punch_records as $punch) {
                            ?>
                            <div class="pretty-card punch-record" data-punch-id="<?php echo $punch['id']; ?>">
                                <div class="meta"><strong><i class="fa fa-calendar"></i> <?php echo date("d/m/Y", strtotime($punch['punch_date'])); ?></strong>
                                <span class="badge badge-<?php echo $punch['status'] == 'active' ? 'success' : 'secondary'; ?> ml-2"><?php echo ucfirst($punch['status']); ?></span></div>
                                <div class="meta"><i class="fa fa-clock-o"></i> Punched at: <?php echo date("h:i A", strtotime($punch['punch_time'])); ?></div>
                                <?php if(!empty($punch['reason'])) { ?>
                                <div class="meta"><i class="fa fa-comment"></i> <?php echo htmlspecialchars($punch['reason']); ?></div>
                                <?php } ?>
                            </div>
                            <?php 
                                }
                            } else {
                            ?>
                            <div class="pretty-empty">
                                <div class="icon-wrap"><i class="fa fa-clock-o"></i></div>
                                <p class="msg">No punch records found</p>
                                <p class="text-muted small mb-0">Click "Punch In Week Off" to create your first record</p>
                            </div>
                            <?php } ?>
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
    
    // Punch In functionality
    function submitPunch() {
        const form = document.getElementById('punchForm');
        const formData = new FormData(form);
        formData.append('action', 'punch_in');
        
        // Disable submit button to prevent double submission
        const submitBtn = event.target;
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Processing...';
        
        fetch('punch_week_off.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                swal({
                    title: "Success!",
                    text: data.message,
                    type: "success",
                    confirmButtonText: "OK"
                }, function() {
                    $('#punchModal').modal('hide');
                    location.reload(); // Refresh to show new record
                });
            } else {
                swal({
                    title: "Error!",
                    text: data.message,
                    type: "error",
                    confirmButtonText: "OK"
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            swal({
                title: "Error!",
                text: "An unexpected error occurred. Please try again.",
                type: "error",
                confirmButtonText: "OK"
            });
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Punch In';
        });
    }
    
    // Cancel punch functionality
    function cancelPunch(punchId) {
        swal({
            title: "Are you sure?",
            text: "Do you want to cancel this punch record?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, cancel it!",
            cancelButtonText: "No, keep it"
        }, function(isConfirm) {
            if (isConfirm) {
                const formData = new FormData();
                formData.append('action', 'cancel_punch');
                formData.append('punch_id', punchId);
                
                fetch('punch_week_off.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        swal({
                            title: "Cancelled!",
                            text: data.message,
                            type: "success",
                            confirmButtonText: "OK"
                        }, function() {
                            location.reload(); // Refresh to update records
                        });
                    } else {
                        swal({
                            title: "Error!",
                            text: data.message,
                            type: "error",
                            confirmButtonText: "OK"
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    swal({
                        title: "Error!",
                        text: "An unexpected error occurred. Please try again.",
                        type: "error",
                        confirmButtonText: "OK"
                    });
                });
            }
        });
    }
    
    // Reset form when modal is closed
    $('#punchModal').on('hidden.bs.modal', function () {
        document.getElementById('punchForm').reset();
        document.getElementById('punch_date').value = '<?php echo date('Y-m-d'); ?>';
    });
    
    // Validate date selection
    /*document.getElementById('punch_date').addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            swal({
                title: "Invalid Date!",
                text: "Cannot select past dates for punch in.",
                type: "warning",
                confirmButtonText: "OK"
            });
            this.value = '<?php echo date('Y-m-d'); ?>';
        }
    });*/
</script>
   
</body>

</html>
