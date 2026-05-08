<?php 
session_start();
include_once '../config.php';
include_once '../auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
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
<link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
<link rel="stylesheet" href="../assets/fonts/fontawesome.css">
<link rel="stylesheet" href="../assets/fonts/ionicons.css">
<link rel="stylesheet" href="../assets/fonts/linearicons.css">
<link rel="stylesheet" href="../assets/fonts/open-iconic.css">
<link rel="stylesheet" href="../assets/fonts/pe-icon-7-stroke.css">
<link rel="stylesheet" href="../assets/fonts/feather.css">
<link rel="stylesheet" href="../assets/css/bootstrap-material.css">
<link rel="stylesheet" href="../assets/css/shreerang-material.css">
<link rel="stylesheet" href="../assets/css/uikit.css">
<link rel="stylesheet" href="../assets/libs/datatables/datatables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="../assets/libs/select2/select2.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-select/bootstrap-select.css">
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php //include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Total Feedback
</h4>

<div class="card" style="padding: 10px;">
    <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

   <div class="form-group col-md-2">
                                            <label class="form-label">Zone </label>
                                            <select class="form-control" id="ZoneId" name="ZoneId" required="">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["ZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Sub Zone </label>
                                            <select class="form-control" id="SubZoneId" name="SubZoneId" required="">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["SubZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-4">
                                            <label class="form-label">Franchise</label>
                                            <select class="select2-demo form-control" name="UserId" id="UserId">
                                                <option selected="" value="all">All</option>
                                                <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!=''";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['UserId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                  
             <div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off">
</div>
                         

<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top:30px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_REQUEST['Search'])) {?>
<div class="col-md-1">
<label class="form-label d-none d-md-block">&nbsp;</label>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" data-toggle="tooltip" data-placement="top" data-original-title="Clear Filter">X</a>
</div>
<?php } ?>
</div>

</form>
                                            </div>
                                        </div>
                                    </div>
   </div>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <?php  
$type = $_GET['type'] ?? 'total';
if ($type == 'outlets') {?>
<tr>
    <th>#</th>
    <th>Outlet Name</th>
    <th>Avg Rating</th>
    <th>Feedback Count</th>
</tr>
<?php } else{?>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Outlet</th>
            <th>Experience</th>
            <th>Feedback</th>
            <th>Date</th>
            <th>Time</th>
            <th>Invoice No</th>
        </tr>
         <?php } ?>
    </thead>

   <tbody>
<?php 
$i = 1;

// ----------------------------------------------
// BUILD FILTERS
// ----------------------------------------------

$extra = "";

// Franchise filter
if (!empty($_REQUEST['UserId']) && $_REQUEST['UserId'] != 'all') {
    $frId = $_REQUEST['UserId'];
    $extra .= " AND f.FrId = '$frId' ";
}

// Zone filter
if (!empty($_REQUEST['ZoneId']) && $_REQUEST['ZoneId'] != 'all') {
    $zoneId = $_REQUEST['ZoneId'];
    $extra .= " AND u.ZoneId = '$zoneId' ";
}

// Sub Zone filter
if (!empty($_REQUEST['SubZoneId']) && $_REQUEST['SubZoneId'] != 'all') {
    $subZoneId = $_REQUEST['SubZoneId'];
    $extra .= " AND u.SubZoneId = '$subZoneId' ";
}

// Date Filter
$from = $_REQUEST['FromDate'] ?? date('Y-m-d');
$to   = $_REQUEST['ToDate'] ?? date('Y-m-d');
$extra .= " AND f.CreatedDate BETWEEN '$from' AND '$to' ";


// ----------------------------------------------
// TYPE CHECK
// ----------------------------------------------
$type = $_GET['type'] ?? 'total';

if ($type == 'happy') {
    $extra .= " AND f.Experience >= 4 ";
}

if ($type == 'avg') {
    $order = " ORDER BY f.Experience DESC ";
} else {
    $order = " ORDER BY f.id DESC ";
}


// ----------------------------------------------
// OUTLET LIST VIEW
// ----------------------------------------------
if ($type == 'outlets') {

    $sql = "SELECT 
                u.ShopName,
                ROUND(AVG(f.Experience), 2) AS avgRating,
                COUNT(f.id) AS totalFeedback
            FROM tbl_customer_feedback f
            LEFT JOIN tbl_users u ON f.FrId = u.id
            WHERE 1=1 $extra
            GROUP BY f.FrId
            HAVING totalFeedback > 0
            ORDER BY avgRating DESC";
}

// ----------------------------------------------
// NORMAL FEEDBACK LIST
// ----------------------------------------------
else {

    $sql = "SELECT 
                f.*, 
                u.ShopName
            FROM tbl_customer_feedback f
            LEFT JOIN tbl_users u ON f.FrId = u.id
            WHERE 1=1 $extra
            $order";
}

$result = mysqli_query($conn, $sql);


// ----------------------------------------------
// OUTPUT ROWS
// ----------------------------------------------
while($row = mysqli_fetch_assoc($result)) {

    // OUTLET TYPE
    if ($type == 'outlets') { ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['ShopName']) ?></td>
            <td><span class="badge bg-success"><?= $row['avgRating'] ?></span></td>
            <td><span class="badge bg-info"><?= $row['totalFeedback'] ?></span></td>
        </tr>
<?php 
    } else { 
?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['Name']) ?></td>
            <td><?= htmlspecialchars($row['PhoneNo']) ?></td>
            <td><?= htmlspecialchars($row['ShopName']) ?></td>
            <td><?= htmlspecialchars($row['Experience']) ?></td>
            <td><?= htmlspecialchars($row['Recommendation']) ?></td>
            <td><?= $row['CreatedDate'] ?></td>
            <td><?= $row['CreatedTime'] ?></td>
            <td><?= $row['InvNo'] ?></td>
        </tr>
<?php 
    } 
}
?>
</tbody>

</table>

</div>
</div>
</div>


<?php include_once '../footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="../assets/js/pace.js"></script>
<script src="../assets/libs/popper/popper.js"></script>
<script src="../assets/js/bootstrap.js"></script>
<script src="../assets/js/sidenav.js"></script>
<script src="../assets/js/layout-helpers.js"></script>
<script src="../assets/js/material-ripple.js"></script>
<script src="../assets/libs/datatables/datatables.js"></script>
<script src="../assets/js/pages/tables_datatables.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="../assets/libs/bootstrap-select/bootstrap-select.js"></script>
<script src="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.js"></script>
<script src="../assets/js/pages/forms_selects.js"></script>
<script src="../assets/libs/select2/select2.js"></script>

<script type="text/javascript">

$(document).ready(function () {

    $('#example').DataTable({
        "scrollX": true,
        order: [[0, 'desc']],
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,
                filename: 'feedback_report',
                customize: function (xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var downrows = 5;

                    // Shift rows
                    var clRow = $('row', sheet);
                    clRow.each(function () {
                        var ind = parseInt($(this).attr('r'));
                        $(this).attr("r", ind + downrows);
                    });

                    $('row c', sheet).each(function () {
                        var pre = $(this).attr('r').substring(0, 1);
                        var ind = parseInt($(this).attr('r').substring(1));
                        $(this).attr("r", pre + (ind + downrows));
                    });

                    // Helper function to add Excel rows
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // ---------- PHP VALUES FOR EXPORT ----------

                    var reportTitle = "Feedback Report";
                    var reportType = "<?php echo strtoupper($_GET['type'] ?? 'TOTAL'); ?>";
                    var zone = "<?php echo ($_REQUEST['ZoneId']=='all'?'All Zones':($_REQUEST['ZoneId']??'All Zones')); ?>";
                    var subzone = "<?php echo ($_REQUEST['SubZoneId']=='all'?'All Sub Zones':($_REQUEST['SubZoneId']??'All Sub Zones')); ?>";
                    var franchise = "<?php echo ($_REQUEST['UserId']=='all'?'All Franchise':($_REQUEST['UserId']??'All Franchise')); ?>";
                    var fromDate = "<?php echo $_REQUEST['FromDate'] ?? date('Y-m-d'); ?>";
                    var toDate   = "<?php echo $_REQUEST['ToDate'] ?? date('Y-m-d'); ?>";

                    // ---------- HEADER ROWS ----------
                    var r1 = AddRow(1, [{ cell: 'A', text: "MAHA CHAI PVT LTD" }]);
                    var r2 = AddRow(2, [{ cell: 'A', text: "Customer Feedback Report (" + reportType + ")" }]);
                    var r3 = AddRow(3, [{ cell: 'A', text: "Date Range: " + fromDate + " to " + toDate }]);
                    var r4 = AddRow(4, [{ cell: 'A', text: "Zone: " + zone + " | Sub Zone: " + subzone + " | Franchise: " + franchise }]);
                    var r5 = AddRow(5, [{ cell: 'A', text: "" }]);

                    // Insert rows
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        r1 + r2 + r3 + r4 + r5 + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });

});

</script>

</body>
</html>
