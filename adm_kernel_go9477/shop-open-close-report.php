<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title>Stock Available Report</title>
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




<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Shop Session Report
    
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
                                                <option value="<?php echo $result['id'];?>" <?php if($_POST["ZoneId"]==$result['id']) {?> selected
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
<label class="form-label"> Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off" required>
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off" required>
</div>

<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top:30px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_POST['Search'])) {?>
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
   <?php 
   // Helpers
function franchiseBadge($code) {
  switch ((string)$code) {
    case '1': return '<span class="badge badge-pill" style="background:#28a745;color:#fff;">COCO</span>';
    case '2': return '<span class="badge badge-pill" style="background:#ff9800;color:#fff;">FOFO</span>';
    case '3': return '<span class="badge badge-pill" style="background:#17a2b8;color:#fff;">FOCO</span>';
    case '4': return '<span class="badge badge-pill" style="background:#dc3545;color:#fff;">COFO</span>';
    default:  return '<span class="badge badge-pill" style="background:#6c757d;color:#fff;">Not Assigned</span>';
  }
}
?>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Sr No</th>
            <th>Session UID</th>
            <th>Franchise</th>
            <th>User</th>
            <th>Opened At</th>
            <!--<th>Opening Cash</th>
            <th>Opening Note</th>-->
            <th>Closed At</th>
            <!--<th>Closing Cash</th>
            <th>Closing Note</th>-->
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
    </thead>
    <tbody>
<?php
$i = 1;

$sql = "SELECT ts.*, tu.ShopName, tu.ZoneId, tu2.Fname 
        FROM tbl_shop_sessions ts 
        LEFT JOIN tbl_users tu ON ts.FrId = tu.id 
        LEFT JOIN tbl_users_bill tu2 ON ts.UserId = tu2.id 
        WHERE 1=1 ";   // base WHERE to safely append filters

// Zone filter
if (!empty($_POST['ZoneId']) && $_POST['ZoneId'] != 'all') {
    $zoneId = mysqli_real_escape_string($conn, $_POST['ZoneId']);
    $sql .= " AND tu.ZoneId = '$zoneId' ";
}

// Franchise filter
if (!empty($_POST['UserId']) && $_POST['UserId'] != 'all') {
    $userId = mysqli_real_escape_string($conn, $_POST['UserId']);
    $sql .= " AND tu.id = '$userId' ";
}

// From Date filter
if (!empty($_POST['FromDate'])) {
    $FromDate = mysqli_real_escape_string($conn, $_POST['FromDate']);
    $sql .= " AND DATE(ts.OpenedAt) >= '$FromDate' ";
}

// To Date filter
if (!empty($_POST['ToDate'])) {
    $ToDate = mysqli_real_escape_string($conn, $_POST['ToDate']);
    $sql .= " AND DATE(ts.OpenedAt) <= '$ToDate' ";
}

$sql .= " ORDER BY ts.id DESC";

$row = getList($sql);

foreach ($row as $result) { ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo htmlspecialchars($result['session_uid']); ?></td>
        <td><?php echo $result['ShopName']; ?></td>
        <td><?php echo $result['Fname']; ?></td>
        <td><?php echo ($result['OpenedAt'] && $result['OpenedAt'] != '0000-00-00 00:00:00') 
                    ? date("d/m/Y h:i a", strtotime($result['OpenedAt'])) : '-'; ?></td>
       <!-- <td><?php echo number_format($result['OpeningCash'] ?? 0, 2); ?></td>
        <td><?php echo htmlspecialchars($result['OpeningNote']); ?></td>-->
        <td><?php echo ($result['ClosedAt'] && $result['ClosedAt'] != '0000-00-00 00:00:00') 
                    ? date("d/m/Y h:i a", strtotime($result['ClosedAt'])) : '-'; ?></td>
        <!--<td><?php echo number_format($result['ClosingCash'] ?? 0, 2); ?></td>
        <td><?php echo htmlspecialchars($result['ClosingNote']); ?></td>-->
        <td><?php echo date("d/m/Y h:i a", strtotime($result['CreatedAt'])); ?></td>
        <td><?php echo date("d/m/Y h:i a", strtotime($result['UpdatedAt'])); ?></td>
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
$(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        order: [[0, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,   // remove default auto-title
                filename: 'shop_sessions_report',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];

                    // Add custom header rows
                    var downrows = 6;  // push table down by 6 rows
                    var clRow = $('row', sheet);

                    // Shift all rows down
                    clRow.each(function() {
                        var attr = $(this).attr('r');
                        var ind = parseInt(attr);
                        ind = ind + downrows;
                        $(this).attr("r", ind);
                    });

                    // Update row references in cells
                    $('row c', sheet).each(function() {
                        var attr = $(this).attr('r');
                        var pre = attr.substring(0, 1);
                        var ind = parseInt(attr.substring(1));
                        ind = ind + downrows;
                        $(this).attr("r", pre + ind);
                    });

                    // Helper to insert new rows
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is>';
                            row += '</c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // Custom headings for Shop Sessions Report
                    var title1    = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2    = AddRow(2, [{ cell: 'A', text: 'Shop Sessions Report' }]);
                    var franchise = AddRow(3, [{ cell: 'A', text: 'Franchise: <?php echo ($_POST["UserId"]=="all" ? "All" : $_POST["UserId"]); ?>' }]);
                    var period    = AddRow(4, [{ cell: 'A', text: 'Date: <?php echo !empty($_POST["FromDate"]) ? date("d/m/Y", strtotime($_POST["FromDate"])) : "All"; ?>' }]);
                    var generated = AddRow(5, [{ cell: 'A', text: 'Generated on: <?php echo date("d/m/Y h:i A"); ?>' }]);
                    var blankRow  = AddRow(6, [{ cell: 'A', text: '' }]);

                    // Prepend our rows
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + franchise + period + generated + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});
</script>

</body>
</html>
