<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Complaints";
$Page = "Add-Complaints";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if ($_GET['id']) { ?>Edit <?php } else { ?> Add <?php } ?> Raw Stock
    </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />

    <?php include_once 'header_script.php'; ?>
    <script src="ckeditor/ckeditor.js"></script>
</head>

<body>
    <style type="text/css">
        .password-tog-info {
            display: inline-block;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            position: absolute;
            right: 50px;
            top: 30px;
            text-transform: uppercase;
            z-index: 2;
        }
    </style>
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

            <?php include_once 'top_header.php';
            include_once 'sidebar.php'; ?>


            <div class="layout-container">



                <?php
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_laptop_handover WHERE id='$id'";
$row7 = getRecord($sql7);

if (isset($_POST['submit'])) {

    // Basic fields
    $UserId = addslashes(trim($_POST['UserId']));
    $HandoverDate = addslashes(trim($_POST['HandoverDate']));
    $EmployeeName = addslashes(trim($_POST['EmployeeName']));
    $EmployeeID = addslashes(trim($_POST['EmployeeID']));
    $Department = addslashes(trim($_POST['Department']));
    $Designation = addslashes(trim($_POST['Designation']));
    $ContactNumber = addslashes(trim($_POST['ContactNumber']));

    $BrandModel = addslashes(trim($_POST['BrandModel']));
    $SerialNumber = addslashes(trim($_POST['SerialNumber']));
    $AssetTag = addslashes(trim($_POST['AssetTag']));
    $OperatingSystem = addslashes(trim($_POST['OperatingSystem']));

    $ChargerQty = $_POST['ChargerQty'];
    $ChargerCondition = $_POST['ChargerCondition'];
    $BagQty = $_POST['BagQty'];
    $BagCondition = $_POST['BagCondition'];
    $MouseQty = $_POST['MouseQty'];
    $MouseCondition = $_POST['MouseCondition'];
    $OtherSpec = addslashes(trim($_POST['OtherSpec']));
    $OtherQty = $_POST['OtherQty'];
    $OtherCondition = $_POST['OtherCondition'];

    $PhysicalCondition = $_POST['PhysicalCondition'];
    $Comments = addslashes(trim($_POST['Comments']));
    $JoinDate = addslashes(trim($_POST['JoinDate']));
    $Status = $_POST['Status'];

    $CreatedDate = date("Y-m-d");
    $ModifiedDate = date("d-M-Y H:i:s");

    // --------------------------
    // MULTIPLE PHOTO UPLOAD
    // --------------------------
    $uploadedPhotos = [];

    if (!empty($_FILES['Photos']['name'][0])) {

        foreach ($_FILES['Photos']['tmp_name'] as $key => $tmp_name) {

            $original = $_FILES['Photos']['name'][$key];
            if ($original == "") continue;

            $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
            $cleanName = str_replace(" ", "_", pathinfo($original, PATHINFO_FILENAME));
            $newFile = rand(100,999) . "_" . $cleanName . "." . $ext;

            $dest = "../handover_photos/" . $newFile;

            if (move_uploaded_file($tmp_name, $dest)) {
                $uploadedPhotos[] = $newFile;
            }
        }

        // Combine new + old photos
        if (!empty($_POST['OldPhotos'])) {
            $old = explode(",", $_POST['OldPhotos']);
            $uploadedPhotos = array_merge($old, $uploadedPhotos);
        }

        // Convert to comma-separated string
        $Photos = implode(",", $uploadedPhotos);

    } else {
        // No new photo uploaded → keep old
        $Photos = $_POST['OldPhotos'];
    }

    // --------------------------
    // INSERT OR UPDATE
    //---------------------------

    if ($id == '') {

        $sql = "INSERT INTO tbl_laptop_handover SET 
                UserId='$UserId',
                HandoverDate='$HandoverDate',
                EmployeeName='$EmployeeName',
                EmployeeID='$EmployeeID',
                Department='$Department',
                Designation='$Designation',
                ContactNumber='$ContactNumber',

                BrandModel='$BrandModel',
                SerialNumber='$SerialNumber',
                AssetTag='$AssetTag',
                OperatingSystem='$OperatingSystem',

                ChargerQty='$ChargerQty',
                ChargerCondition='$ChargerCondition',
                BagQty='$BagQty',
                BagCondition='$BagCondition',
                MouseQty='$MouseQty',
                MouseCondition='$MouseCondition',
                OtherSpec='$OtherSpec',
                OtherQty='$OtherQty',
                OtherCondition='$OtherCondition',

                PhysicalCondition='$PhysicalCondition',
                Comments='$Comments',
                Photos='$Photos',

                Status='$Status',
                CreatedBy='$user_id',
                CreatedDate='$CreatedDate',JoinDate='$JoinDate'";

        $conn->query($sql);
        echo "<script>alert('Laptop Handover Saved Successfully!');window.location.href='view-laptop-handover.php';</script>";
    }

    else {

        $sql = "UPDATE tbl_laptop_handover SET 
                UserId='$UserId',
                HandoverDate='$HandoverDate',
                EmployeeName='$EmployeeName',
                EmployeeID='$EmployeeID',
                Department='$Department',
                Designation='$Designation',
                ContactNumber='$ContactNumber',

                BrandModel='$BrandModel',
                SerialNumber='$SerialNumber',
                AssetTag='$AssetTag',
                OperatingSystem='$OperatingSystem',

                ChargerQty='$ChargerQty',
                ChargerCondition='$ChargerCondition',
                BagQty='$BagQty',
                BagCondition='$BagCondition',
                MouseQty='$MouseQty',
                MouseCondition='$MouseCondition',
                OtherSpec='$OtherSpec',
                OtherQty='$OtherQty',
                OtherCondition='$OtherCondition',

                PhysicalCondition='$PhysicalCondition',
                Comments='$Comments',
                Photos='$Photos',

                Status='$Status',
                ModifiedBy='$user_id',
                ModifiedDate='$ModifiedDate',JoinDate='$JoinDate'
                
                WHERE id='$id'";

        $conn->query($sql);
        echo "<script>alert('Laptop Handover Updated Successfully!');window.location.href='view-laptop-handover.php';</script>";
    }
}
?>


                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php if ($_GET['id']) { ?>Edit <?php } else { ?> Add
                        <?php } ?> Laptop Handover</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-12">
            <div id="alert_message"></div>

            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
            <input type="hidden" name="action" value="Save" id="action">

            <div class="form-row">

                <!-- Date -->
                <div class="form-group col-md-4">
                    <label class="form-label">Date of Handover <span class="text-danger">*</span></label>
                    <input type="date" name="HandoverDate" class="form-control"
                        value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <!-- EMPLOYEE DETAILS -->
                <div class="form-group col-md-12">
                    <h5 class="mt-3 mb-2"><strong>1. Employee Details</strong></h5>
                </div>
                
                <div class="col-md-5 mb-3">
                <label class="form-label">Employee <span class="text-danger">*</span></label>
                <select class="select2-demo form-control" name="UserId" id="UserId"
                  required onchange="getEmpDetails(this.value)" <?php echo $isEdit ? 'disabled' : ''; ?>>
                  <option value="">Select</option>
                  <?php 
                  $sql12 = "SELECT id,Fname,CustomerId,MainBrEmp FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1 AND cofofr=0 ORDER BY Fname";
                  $row12 = getList($sql12);
                  foreach($row12 as $result){
                        if($result['MainBrEmp'] == 1){
                            $Type = "HO";
                        }
                        else{
                            $Type = "Outlet";
                        }
                  ?>
                  <option value="<?php echo $result['id'];?>"
                    <?php if ($row7['UserId'] == $result['id']) echo 'selected'; ?>>
                    <?php echo ucwords(strtolower($result['Fname']))." (".$result['CustomerId'].") - ".$Type; ?>
                  </option>
                  <?php } ?>
                </select>
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Employee ID</label>
                <input type="text" name="EmployeeID" id="EmpId" class="form-control"
                  value="<?php echo $row7['EmployeeID'] ?? ''; ?>" readonly>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label">Employee Name</label>
                <input type="text" name="EmployeeName" id="EmpName" class="form-control"
                  value="<?php echo $row7['EmployeeName'] ?? ''; ?>" readonly>
              </div>
              
               
               <div class="col-md-3 mb-3">
                <label class="form-label">Mobile No</label>
                <input type="text" name="ContactNumber" id="MobileNo" class="form-control"
                  value="<?php echo $row7['ContactNumber'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Department</label>
                <input type="text" name="Department" id="Department" class="form-control"
                  value="<?php echo $row7['Department'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="Designation" id="Designation" class="form-control"
                  value="<?php echo $row7['Designation'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Date of Joining</label>
                <input type="text" name="JoinDate" id="JoinDate" class="form-control"
                  value="<?php echo $row7['JoinDate'] ?? ''; ?>" readonly>
              </div>


                <!-- LAPTOP DETAILS -->
                <div class="form-group col-md-12">
                    <h5 class="mt-3 mb-2"><strong>2. Laptop Details</strong></h5>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Brand / Model</label>
                    <input type="text" name="BrandModel" class="form-control">
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Serial Number</label>
                    <input type="text" name="SerialNumber" class="form-control">
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Asset Tag / Code</label>
                    <input type="text" name="AssetTag" class="form-control">
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Operating System</label>
                    <input type="text" name="OperatingSystem" class="form-control">
                </div>


                <!-- ACCESSORIES -->
                <div class="form-group col-md-12">
                    <h5 class="mt-3 mb-2"><strong>3. Accessories Issued</strong></h5>
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Charger Qty</label>
                    <input type="number" name="ChargerQty" class="form-control" value="1" min="0">
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Charger Condition</label>
                    <select name="ChargerCondition" class="form-control">
                        <option>Good</option><option>Fair</option><option>Poor</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Laptop Bag Qty</label>
                    <input type="number" name="BagQty" class="form-control" min="0">
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Bag Condition</label>
                    <select name="BagCondition" class="form-control">
                        <option>Good</option><option>Fair</option><option>Poor</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Mouse Qty</label>
                    <input type="number" name="MouseQty" class="form-control" min="0">
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Mouse Condition</label>
                    <select name="MouseCondition" class="form-control">
                        <option>Good</option><option>Fair</option><option>Poor</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Other Accessory (Specify)</label>
                    <input type="text" name="OtherSpec" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Other Qty</label>
                    <input type="number" name="OtherQty" class="form-control" min="0">
                </div>

                <div class="form-group col-md-4">
                    <label class="form-label">Other Condition</label>
                    <select name="OtherCondition" class="form-control">
                        <option>Good</option><option>Fair</option><option>Poor</option>
                    </select>
                </div>


                <!-- CONDITION -->
                <div class="form-group col-md-12">
                    <h5 class="mt-3 mb-2"><strong>4. Laptop Condition at Handover</strong></h5>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Physical Condition</label>
                    <select name="PhysicalCondition" class="form-control">
                        <option>Excellent</option>
                        <option>Good</option>
                        <option>Fair</option>
                        <option>Poor</option>
                    </select>
                </div>

                <div class="form-group col-md-12">
                    <label class="form-label">Comments / Notes</label>
                    <textarea name="Comments" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group col-md-12">
    <label class="form-label">Upload Photos (Multiple)</label>

    <input type="file" name="Photos[]" class="form-control" multiple 
           accept="image/*">

    <small class="text-muted">
        You can select multiple images (JPG, PNG, JPEG).
    </small>

    <!-- If editing and old images exist -->
    <?php if(!empty($row7['Photos'])) { 
        $photos = explode(",", $row7['Photos']); 
    ?>
    <div class="row mt-2" id="old_photos">
        <?php foreach($photos as $img) { ?>
        <div class="col-md-2 text-center mb-3">
            <div class="border p-1">
                <img src="../uploads/<?php echo $img; ?>" 
                     class="img-fluid rounded mb-1" style="height:70px;object-fit:cover;">
                <br>
                <a href="javascript:void(0)" 
                   class="badge badge-danger remove-photo" 
                   data-photo="<?php echo $img; ?>">
                   Remove
                </a>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>


                <!-- STATUS -->
                <div class="form-group col-md-6">
                    <label class="form-label">Status</label>
                    <select class="form-control" id="Status" name="Status" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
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



                    </div>





                    <?php include_once 'footer.php'; ?>
                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>


    <?php include_once 'footer_script.php'; ?>

    <script>
        CKEDITOR.replace('editor1');
        $(document).ready(function() {

        });
        
        function getEmpDetails(id) {
  var action = "getEmpDetails";
  var month = $('#month').val();
  var year = $('#year').val();

  if (!id) return;

  $('#loader').show(); // ✅ show loader while fetching employee

  $.ajax({
    url: "ajax_files/ajax_employee.php",
    method: "POST",
    data: { action: action, id: id },
    dataType: "json",
    success: function (data) {
      console.log("Employee Data:", data);

      $('#EmpId').val(data.CustomerId);
      $('#EmpName').val(data.Fname);
      $('#Designation').val(data.Designation);
      $('#Department').val(data.Department);
      $('#GrossSalary').val(data.MonthlySalary);
      $('#MobileNo').val(data.Phone);
      $('#JoinDate').val(data.JoinDate);
      $('#PFNo').val(data.UanNo);
      $('#ESIC').val(data.EsicNo);

      // ✅ Check for existing slip first before attendance
      //checkExistingSalarySlip(true);
    },
    complete: function () {
      $('#loader').hide(); // ✅ hide loader after done
    }
  });
}
    </script>
</body>

</html>