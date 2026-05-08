<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
// 🔥 AUTO RUN API ON PAGE LOAD
$apiUrl = "https://kwickbill.com/flutter_api/fradmin/chai-pass/save-api-data.php";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?></title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">



<?php
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_company_policy WHERE id = '$id'";
  $conn->query($sql11);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-company-policy.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View Chai Passes
   
</h4>

<div class="card" style="padding: 10px;">
    <div class="row mb-3">
    <div class="col-md-3">
        <label><b>Filter by State</b></label>
        <select id="filterState" class="select2-demo form-control form-select form-select-sm">
            <option value="">All States</option>
        </select>
    </div>
    
    <div class="col-md-3">
        <label><b>Filter by City</b></label>
        <select id="filterCity" class="select2-demo form-control form-select form-select-sm">
            <option value="">All Cities</option>
        </select>
    </div>

    <div class="col-md-3">
        <label><b>Filter by Refer Name</b></label>
        <select id="filterRefer" class="select2-demo form-control form-select form-select-sm">
            <option value="">All Refer Names</option>
        </select>
    </div>

    <div class="col-md-3">
        <label><b>Start Date From</b></label>
        <input type="date" id="dateFrom" class="form-control">
    </div>

    <div class="col-md-3">
        <label><b>Start Date To</b></label>
        <input type="date" id="dateTo" class="form-control">
    </div>
</div>
<div class="card-datatable table-responsive">
    
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Pass No</th>
            <th>Name</th>
            <th>Phone</th>
            <th>State</th>
            <th>City</th>
            <th>Lattitude</th>
            <th>Longitude</th>
            <th>Status</th>
            <?php if(in_array("128", $Options)) {?>
            <th>Change Status</th>
            <?php } ?>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Refer Code</th>
            <th>Refer Employee Name</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $sql  = "SELECT * FROM tbl_chai_pass ORDER BY Id DESC";
        $rows = getList($sql);

        foreach ($rows as $r) {

            // Refer employee name
            if (!empty($r['ReferCode'])) {
                $sql2 = "SELECT Fname FROM tbl_users WHERE CustomerId = '".$r['ReferCode']."'";
                $row2 = getRecord($sql2);
                $ReferName = $row2['Fname'] ?? '';
            } else {
                $ReferName = '';
            }

            // Badge color
            switch ($r['Status']) {
                case 'Active':
                    $badge = "badge bg-success";
                    break;

                case 'Pending':
                    $badge = "badge bg-warning text-dark";
                    break;

                case 'Expired':
                    $badge = "badge bg-danger";
                    break;

                case 'Verified':
                    $badge = "badge bg-primary";
                    break;

                default:
                    $badge = "badge bg-secondary";
            }
        ?>
        <tr>
            <td><?= $r['PassNo']; ?></td>
            <td><?= $r['Name']; ?></td>
            <td><?= $r['Phone']; ?></td>
            <td><?= $r['State']; ?></td>
 <td><?= $r['City']; ?></td>
  <td><?= $r['latitude']; ?></td>
   <td><?= $r['longitude']; ?></td>
            <td>
                <span class="<?= $badge ?>">
                    <?= $r['Status']; ?>
                </span>
            </td>
<?php if(in_array("128", $Options)) {?>
            <td>
                <select class="form-select form-select-sm statusChange"
                        data-passno="<?= $r['PassNo']; ?>"
                        data-oldstatus="<?= $r['Status']; ?>">
                    <option value="Pending"  <?= $r['Status']=='Pending'  ? 'selected' : '' ?>>Pending</option>
                    <option value="Active"   <?= $r['Status']=='Active'   ? 'selected' : '' ?>>Active</option>
                    <option value="Expired"  <?= $r['Status']=='Expired'  ? 'selected' : '' ?>>Expired</option>
                    <option value="Verified" <?= $r['Status']=='Verified' ? 'selected' : '' ?>>Verified</option>
                </select>
            </td>
<?php } ?>
            <td><?= $r['StartDate']; ?></td>
            <td><?= $r['EndDate']; ?></td>
            <td><?= $r['ReferCode']; ?></td>
            <td><?= $ReferName; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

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

<script type="text/javascript">
$(document).ready(function () {

    var table = $('#example').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        buttons: ['excelHtml5']
    });

    /* -------------------------------
       Populate State & Refer Dropdown
    --------------------------------*/
    table.column(3).data().unique().sort().each(function (d) {
        if (d)
            $('#filterState').append('<option value="' + d + '">' + d + '</option>');
    });
    
     table.column(4).data().unique().sort().each(function (d) {
        if (d)
            $('#filterCity').append('<option value="' + d + '">' + d + '</option>');
    });

    table.column(10).data().unique().sort().each(function (d) {
        if (d)
            $('#filterRefer').append('<option value="' + d + '">' + d + '</option>');
    });

    /* -------------------------------
       State Filter
    --------------------------------*/
    $('#filterState').on('change', function () {
        table.column(3).search(this.value).draw();
    });
    
     $('#filterCity').on('change', function () {
        table.column(4).search(this.value).draw();
    });

    /* -------------------------------
       Refer Name Filter
    --------------------------------*/
    $('#filterRefer').on('change', function () {
        table.column(10).search(this.value).draw();
    });

    /* -------------------------------
       Date Range Filter (Start Date)
       Column Index = 6
    --------------------------------*/
    $.fn.dataTable.ext.search.push(function (settings, data) {

        let min = $('#dateFrom').val();
        let max = $('#dateTo').val();
        let startDate = data[6]; // Start Date column

        if (!min && !max) return true;

        let rowDate = new Date(startDate);
        let minDate = min ? new Date(min) : null;
        let maxDate = max ? new Date(max) : null;

        if (
            (!minDate || rowDate >= minDate) &&
            (!maxDate || rowDate <= maxDate)
        ) {
            return true;
        }
        return false;
    });

    $('#dateFrom, #dateTo').on('change', function () {
        table.draw();
    });

    /* -------------------------------
       Status Change AJAX
    --------------------------------*/
    $(document).on("change", ".statusChange", function () {

        let passno = $(this).data("passno");
        let oldStatus = $(this).data("oldstatus");
        let newStatus = $(this).val();
        let select = $(this);

        $.ajax({
            url: "update-pass-status.php",
            type: "POST",
            data: {
                passno: passno,
                oldStatus: oldStatus,
                newStatus: newStatus
            },
            success: function (res) {
                let r = JSON.parse(res);
                if (r.status) {
                    alert("Status Updated Successfully");
                    select.data("oldstatus", newStatus);
                } else {
                    alert("Error Updating Status");
                }
            }
        });
    });

});
</script>

</body>
</html>
