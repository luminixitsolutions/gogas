<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">

<head>
    <title><?php echo $Proj_Title; ?></title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="Codedthemes" />
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <!-- Icon fonts -->
    <link rel="stylesheet" href="assets/fonts/linearicons.css">
    <link rel="stylesheet" href="assets/fonts/feather.css">

    <!-- Core stylesheets -->
    <link rel="stylesheet" href="assets/css/bootstrap-material.css">
    <link rel="stylesheet" href="assets/css/shreerang-material.css">
    <link rel="stylesheet" href="assets/css/uikit.css">

    <!-- Libs -->
    <link rel="stylesheet" href="assets/libs/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/libs/flot/flot.css">
    <link rel="stylesheet" href="assets/libs/bootstrap-select/bootstrap-select.css">
    <link rel="stylesheet" href="assets/libs/select2/select2.css">

</head>

<body>
    <!-- [ Preloader ] Start -->
    <div class="page-loader">
        <div class="bg-primary"></div>
    </div>
    <!-- [ Preloader ] Ebd -->
    <!-- [ Layout wrapper ] Start -->
    <div class="layout-wrapper layout-2">
        <div class="layout-inner">

            <?php //include_once 'lead-sidebar.php'; 
            ?>


            <div class="layout-container">

                <?php //include_once '../top_header.php'; 
                ?>
                <!-- [ Layout content ] Start -->
                <div class="layout-content">
                    <!-- [ content ] Start -->
                    <div class="container flex-grow-1 container-p-y">
                        <h5 class="font-weight-bold py-3 mb-0"><?php if ($_GET['id']) { ?>Edit <?php } else { ?> Take
                        <?php } ?> Action On Task</h5>

                        <?php
                        $id = $_GET['id'];
                        $CompId = $_GET['qid'];
                        $sql7 = "SELECT * FROM tbl_task_details WHERE id='$id'";
                        $row7 = getRecord($sql7);

                        $sql77 = "SELECT * FROM tbl_task_new WHERE id='$CompId'";
                        $row77 = getRecord($sql77);
                        $CustName = $row77['TaskName'];
                        $TaskDate = $row77['TaskDate'];
                        $Address = $row77['Address'];
                        $CloseEmpId = $row77['CloseEmpId'];
                        

                        if (isset($_POST['submit'])) {
                            $CustId = addslashes(trim($_POST["CustId"]));
                            $ClainStatus = addslashes(trim($_POST["ClainStatus"]));
                            $Message = addslashes(trim($_POST["Message"]));
                            $NextDate = addslashes(trim($_POST["NextDate"]));
                            $NextTime = addslashes(trim($_POST["NextTime"]));
                            $DoneBy = addslashes(trim($_POST["DoneBy"]));
                            $CreatedDate = date('Y-m-d');
                            $ModifiedDate = date('Y-m-d');

                            $photoPaths = array();
                            if (!empty($_FILES['Photos']['name']) && is_array($_FILES['Photos']['name'])) {
                                $uploadDir = '../taskfiles/';
                                foreach ($_FILES['Photos']['name'] as $k => $name) {
                                    if (empty($name) || $_FILES['Photos']['error'][$k] !== UPLOAD_ERR_OK) continue;
                                    $ext = pathinfo($name, PATHINFO_EXTENSION);
                                    $fn = pathinfo($name, PATHINFO_FILENAME);
                                    $fn = str_replace(' ', '_', $fn);
                                    $newName = 'action_' . time() . '_' . $k . '_' . $fn . '.' . $ext;
                                    if (move_uploaded_file($_FILES['Photos']['tmp_name'][$k], $uploadDir . $newName)) {
                                        $photoPaths[] = $newName;
                                    }
                                }
                            }
                            $PhotosStr = $conn->real_escape_string(implode(',', $photoPaths));

                            if ($_GET['id'] == '') {
                                $qx = "INSERT INTO tbl_task_details SET CompId='$CompId',Message='$Message',ClainStatus='$ClainStatus',CreatedDate='$CreatedDate',CreatedBy='$user_id',NextDate='$NextDate',NextTime='$NextTime',DoneBy='$DoneBy',Photos='$PhotosStr'";
                                $conn->query($qx);
                                $PostId = mysqli_insert_id($conn);
                                $sql = "UPDATE tbl_task_new SET ClainStatus='$ClainStatus' WHERE id='$CompId'";
                                $conn->query($sql);


                                echo "<script>alert('Task Record Saved Successfully!');
  window.close();
  window.opener.location.reload(true);</script>";
                            }

                            //header('Location:courses.php'); 

                        }
                        ?>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div id="alert_message"></div>

                                            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                            <input type="hidden" name="action" value="Save" id="action">
                                            <div class="form-row">


                                                <div class="form-group col-md-12">
                                                    <label class="form-label">Task Details </label>
                                                    <textarea name="CustName" id="CustName" class="form-control"
                                                        placeholder=""
                                                        autocomplete="off" disabled><?php echo $CustName; ?></textarea>
                                                    <div class="clearfix"></div>
                                                </div>

                                                <div class="form-group col-md-12">
                                                    <label class="form-label">Task Date </label>
                                                    <input type="text" name="CellNo" id="CellNo" class="form-control"
                                                        placeholder="" value="<?php echo $TaskDate; ?>"
                                                        autocomplete="off" oninput="getUserDetails()" disabled>
                                                    <div class="clearfix"></div>
                                                </div>


                                                <div class="form-group col-md-12">
                                                    <label class="form-label">Message</label>
                                                    <textarea type="text" name="Message" id="Message" class="form-control" required><?php echo $row7['Message']; ?></textarea>
                                                    <div class="clearfix"></div>
                                                </div>



                                                <div class="form-group col-md-12">
                                                    <label class="form-label">Task Status <span class="text-danger">*</span></label>
                                                    <select class="form-control" id="ClainStatus" name="ClainStatus" required="">
                                                        <option value="In Progress">In Progress</option>
                                                        <option value="Completed">Completed</option>
                                                        <option value="Cancelled">Cancelled</option>
                                                    </select>
                                                    <div class="clearfix"></div>
                                                </div>

                                                <div class="form-group col-md-12">
                                                    <label class="form-label">Upload Photos</label>
                                                    <div class="border rounded p-3 bg-light">
                                                        <label class="custom-file mb-0 d-block">
                                                            <input type="file" name="Photos[]" multiple accept="image/*,.pdf" class="custom-file-input" style="opacity: 1; position: relative; width: 100%; height: auto;">
                                                            <span class="custom-file-label">Choose files...</span>
                                                        </label>
                                                        <small class="text-muted d-block mt-2">You can select multiple photos. They will appear in task history below.</small>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                </div>

                                            </div>
                                            <br>

                                            <div class="form-row">
                                                <div class="form-group col-md-2">
                                                    <button type="submit" name="submit" class="btn btn-primary btn-finish" id="submit">Submit</button>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>


                    <div class="card mb-4" id="Conversation">
                            <div class="card-body">
                                <div class="row help-desk">
                                    <div class="col-xl-12 col-lg-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <nav class="navbar justify-content-between p-0 align-items-center shadow-none">
                                                    <h5 class="my-2">Conversation</h5>

                                                </nav>
                                            </div>
                                        </div>

<br>
                                        <div class="container-fluid flex-grow-1 container-p-y">


                                            <div class="row help-desk">
    <div class="col-xl-12 col-lg-12 px-2">

        <?php
        $id = $_GET['qid'];
        $sql2 = "SELECT tp.id, tp.CompId, tp.ClainStatus, tp.Message, tp.CreatedBy, tp.CreatedDate, tp.Photos, tu.Fname, tu.Lname, tut.Name AS Designation 
                 FROM tbl_task_details tp 
                 LEFT JOIN tbl_users tu ON tp.CreatedBy = tu.id 
                 LEFT JOIN tbl_user_type tut ON tut.id = tu.Roll 
                 WHERE tp.CompId = '$id' 
                 ORDER BY tp.id DESC";

        $res2 = $conn->query($sql2);
        while ($row = $res2->fetch_assoc()) {
            $status = $row['ClainStatus'];
            $badgeClass = "secondary";
            if ($status == "In Progress") $badgeClass = "warning";
            else if ($status == "Completed") $badgeClass = "success";
            else if ($status == "Cancelled") $badgeClass = "danger";
            else if ($status == "Open") $badgeClass = "primary";
        ?>
            <div class="card shadow-sm mb-3 border-0 rounded-lg">
                <div class="card-body">
                    <h6 class="mb-1 fw-bold"><?php echo $row['Fname'] . ' ' . $row['Lname']; ?></h6>
                    <p class="mb-1 text-muted small"><?php echo $row['Designation']; ?></p>
                    <p class="mb-2 text-muted small">
                        <i class="feather icon-calendar mr-1"></i>Conversation at 
                        <?php echo date("d/m/Y", strtotime($row['CreatedDate'])); ?>
                    </p>

                    <div class="bg-light rounded p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>Last comment :</strong>
                            <span class="badge bg-<?php echo $badgeClass; ?>" style="color:white;"><?php echo $status ?: 'N/A'; ?></span>
                        </div>
                        <p class="mb-2"><?php echo nl2br(htmlspecialchars($row['Message'])); ?></p>
                        <?php
                        $photosVal = isset($row['Photos']) ? trim($row['Photos']) : '';
                        if ($photosVal !== '') {
                            $photos = array_filter(array_map('trim', explode(',', $photosVal)));
                            if (!empty($photos)) {
                                $baseUrl = '../taskfiles/';
                                echo '<div class="mt-2"><strong>Photos:</strong><div class="conversation-photo-group d-flex flex-wrap mt-2" style="gap:8px;">';
                                foreach ($photos as $p) {
                                    if ($p === '') continue;
                                    $safeName = htmlspecialchars($p);
                                    $path = $baseUrl . $p;
                                    $ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
                                    if (in_array($ext, array('jpg','jpeg','png','gif','webp'))) {
                                        echo '<a href="javascript:void(0)" class="photo-thumb d-inline-block" data-src="' . $path . '" data-title="' . $safeName . '"><img src="' . $path . '" alt="Photo" class="rounded border" style="max-width:80px;max-height:80px;object-fit:cover;cursor:pointer;" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'inline\';"><span style="display:none;font-size:12px;">' . $safeName . '</span></a>';
                                    } else {
                                        echo '<a href="' . $path . '" target="_blank" class="btn btn-sm btn-outline-secondary">' . $safeName . '</a>';
                                    }
                                }
                                echo '</div></div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>
</div>


                                        </div>



                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                    <!-- [ content ] End -->
                    <!-- [ Layout footer ] Start -->

                    <!-- [ Layout footer ] End -->
                </div>
                <!-- [ Layout content ] Start -->
            </div>
            <!-- [ Layout container ] End -->
        </div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Photo lightbox carousel (same page) -->
    <div id="photoLightbox" class="photo-lightbox" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); z-index:9999; justify-content:center; align-items:center;">
        <button type="button" class="photo-lb-close" style="position:absolute; top:15px; right:25px; background:none; border:none; color:#fff; font-size:36px; cursor:pointer; z-index:10;">&times;</button>
        <button type="button" class="photo-lb-prev" style="position:absolute; left:20px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.2); border:none; color:#fff; font-size:28px; width:50px; height:50px; border-radius:50%; cursor:pointer; z-index:10;">&#10094;</button>
        <button type="button" class="photo-lb-next" style="position:absolute; right:20px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.2); border:none; color:#fff; font-size:28px; width:50px; height:50px; border-radius:50%; cursor:pointer; z-index:10;">&#10095;</button>
        <div class="photo-lb-content" style="max-width:90%; max-height:90%; text-align:center;">
            <img id="photoLbImg" src="" alt="Photo" style="max-width:100%; max-height:85vh; object-fit:contain;">
            <p id="photoLbCaption" class="text-white mt-2 mb-0" style="font-size:14px;">1 / 1</p>
        </div>
    </div>

    <!-- Core scripts -->
    <script src="assets/js/pace.js"></script>
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/libs/popper/popper.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/sidenav.js"></script>
    <script src="assets/js/layout-helpers.js"></script>
    <script src="assets/js/material-ripple.js"></script>

    <!-- Libs -->
    <script src="assets/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/libs/select2/select2.js"></script>
    <script src="assets/libs/bootstrap-select/bootstrap-select.js"></script>
    <!-- Demo -->
    <script src="assets/js/demo.js"></script>
    <script src="assets/js/analytics.js"></script>
    <script src="assets/js/pages/forms_selects.js"></script>
    <script>
    $(function(){
        $('input[name="Photos[]"]').on('change', function(){
            var n = this.files.length;
            var lbl = $(this).siblings('.custom-file-label');
            if (n === 0) lbl.text('Choose files...');
            else if (n === 1) lbl.text(this.files[0].name);
            else lbl.text(n + ' files selected');
        });

        var photoLightbox = {
            srcs: [],
            index: 0,
            $box: $('#photoLightbox'),
            $img: $('#photoLbImg'),
            $cap: $('#photoLbCaption'),
            show: function(){
                this.$box.css('display', 'flex');
                $('body').css('overflow', 'hidden');
            },
            hide: function(){
                this.$box.hide();
                $('body').css('overflow', '');
            },
            showIndex: function(i){
                if (this.srcs.length === 0) return;
                this.index = (i + this.srcs.length) % this.srcs.length;
                this.$img.attr('src', this.srcs[this.index]);
                this.$cap.text((this.index + 1) + ' / ' + this.srcs.length);
            }
        };
        $(document).on('click', '.photo-thumb', function(e){
            e.preventDefault();
            var $group = $(this).closest('.conversation-photo-group');
            photoLightbox.srcs = $group.find('.photo-thumb').map(function(){ return $(this).data('src'); }).get();
            if (photoLightbox.srcs.length === 0) return;
            var idx = $group.find('.photo-thumb').index($(this));
            photoLightbox.showIndex(idx);
            photoLightbox.show();
        });
        $('#photoLightbox .photo-lb-close').on('click', function(){ photoLightbox.hide(); });
        $('#photoLightbox .photo-lb-prev').on('click', function(){ photoLightbox.showIndex(photoLightbox.index - 1); });
        $('#photoLightbox .photo-lb-next').on('click', function(){ photoLightbox.showIndex(photoLightbox.index + 1); });
        $('#photoLightbox').on('click', function(e){ if (e.target === this) photoLightbox.hide(); });
        $(document).on('keydown', function(e){
            if (photoLightbox.$box.is(':visible')) {
                if (e.key === 'Escape') photoLightbox.hide();
                if (e.key === 'ArrowLeft') photoLightbox.showIndex(photoLightbox.index - 1);
                if (e.key === 'ArrowRight') photoLightbox.showIndex(photoLightbox.index + 1);
            }
        });
    });
    </script>
</body>

</html>