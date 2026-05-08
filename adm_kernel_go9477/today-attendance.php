<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$optStr = '';
if (!empty($_SESSION['Admin']['Options2'])) {
    $optStr = (string)$_SESSION['Admin']['Options2'];
} elseif (!empty($_SESSION['Admin']['Options'])) {
    $optStr = (string)$_SESSION['Admin']['Options'];
}
$pageOptions = array();
foreach (explode(',', $optStr) as $op) {
    $op = trim($op);
    if ($op !== '') {
        $pageOptions[] = $op;
    }
}
if (!in_array('183', $pageOptions) && !in_array('115', $pageOptions)) {
    header('Location: dashboard.php');
    exit;
}
$MainPage = "Employee";
$Page = "View-Employee";
list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);

$from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-d');
$to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');
$frId = isset($_GET['frId']) ? trim((string)$_GET['frId']) : '';
if ($frId !== '' && !isPumpIdInDivisionScope($frId, $allowedZoneIds, $allowedSubZoneIds)) {
    $frId = '';
}
list($_REQUEST['ZoneId'], $_REQUEST['SubZoneId']) = sanitizeDivisionFilterSelection(
    isset($_REQUEST['ZoneId']) ? $_REQUEST['ZoneId'] : 'all',
    isset($_REQUEST['SubZoneId']) ? $_REQUEST['SubZoneId'] : 'all',
    $allowedZoneIds,
    $allowedSubZoneIds
);

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "E".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/

/*$sql = "SELECT UnderFrId,id FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63,3) ";
$row = getList($sql);
foreach($row as $result){
    $UnderFrId = $result['UnderFrId'];
    $sql55 = "SELECT ZoneId,SubZoneId FROM tbl_users WHERE id='$UnderFrId'";
    $row55 = getRecord($sql55);
    $ZoneId = $row55['ZoneId'];
    $SubZoneId = $row55['SubZoneId'];
    $sql = "UPDATE tbl_users SET ZoneId='$ZoneId',SubZoneId='$SubZoneId' WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | View Employee Account List</title>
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




<style>
.attendance-cell {
    min-width: 160px;
    max-width: 220px;
}

.badge-group {
    display: flex;
    flex-wrap: wrap;      /* ðŸ‘ˆ THIS MAKES IT COMPACT */
    gap: 6px;
}

.badge-group .badge {
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 6px;
    white-space: nowrap;
}
</style>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">
Attendance Employees
<?php if($frId){ ?>
<span class="badge badge-info ml-2">Pump ID: <?php echo htmlspecialchars($frId, ENT_QUOTES, 'UTF-8'); ?></span>
<?php } ?>
</h4>
<div class="card" style="padding: 10px;">
   <div class="card mb-3" style="padding:15px;">
<form method="GET">
  <div class="form-row align-items-end">

    <div class="col-md-3">
      <label><b>From Date</b></label>
      <input type="date" name="from" value="<?php echo $from; ?>" class="form-control" required>
    </div>

    <div class="col-md-3">
      <label><b>To Date</b></label>
      <input type="date" name="to" value="<?php echo $to; ?>" class="form-control" required>
    </div>

 <div class="form-group col-md-3">
                                                        <label class="form-label">Division </label>
                                                        <select class="select2-demo form-control" id="ZoneId" name="ZoneId"
                                                            required="">
                                                            <option selected="" value="all">All</option>
                                                            <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($allowedZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                            <option value="<?php echo $result['id'];?>"
                                                                <?php if(isset($_REQUEST['ZoneId']) && (string)$_REQUEST['ZoneId'] === (string)$result['id']) {?> selected
                                                                <?php } ?>><?php echo $result['Name'];?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                    
                                                     <div class="form-group col-md-3">
                                                        <label class="form-label">Sub Division </label>
                                                        <select class="select2-demo form-control" id="SubZoneId" name="SubZoneId"
                                                            required="">
                                                            <option selected="" value="all">All</option>
                                                            <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1" . buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                            <option value="<?php echo $result['id'];?>"
                                                                <?php if(isset($_REQUEST['SubZoneId']) && (string)$_REQUEST['SubZoneId'] === (string)$result['id']) {?> selected
                                                                <?php } ?>><?php echo $result['Name'];?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                    
    <div class="col-md-3">
      <label><b>Pump</b></label>
      <select name="frId" class="select2-demo form-control">
        <option value="">All Pumps</option>
        <?php
        $pumpSql = "SELECT id,ShopName FROM tbl_users WHERE Roll=5 AND Status=1";
        $pumpSql .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
        $pumpList = getList($pumpSql);
        foreach($pumpList as $pump){
        ?>
        <option value="<?php echo $pump['id']; ?>" <?php if($frId==$pump['id']) echo 'selected'; ?>>
          <?php echo $pump['ShopName']; ?>
        </option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-2">
      <button type="submit" class="btn btn-primary btn-block">
        <i class="fa fa-filter"></i> Filter
      </button>
    </div>

    <div class="col-md-1">
      <a href="today-attendance.php" class="btn btn-secondary btn-block">Reset</a>
    </div>

  </div>
</form>
<?php 
$reqZoneId = isset($_REQUEST['ZoneId']) ? $_REQUEST['ZoneId'] : 'all';
$reqSubZoneId = isset($_REQUEST['SubZoneId']) ? $_REQUEST['SubZoneId'] : 'all';
$sql33 = "SELECT count(*) as TotEmp FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
if($frId){
    $sql33 .= " AND UnderFrId='" . $conn->real_escape_string($frId) . "'";
}
$sql33 .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
if ($reqZoneId !== '' && $reqZoneId !== 'all') {
    $sql33 .= " AND ZoneId='" . $conn->real_escape_string((string)$reqZoneId) . "'";
}
if ($reqSubZoneId !== '' && $reqSubZoneId !== 'all') {
    $sql33 .= " AND SubZoneId='" . $conn->real_escape_string((string)$reqSubZoneId) . "'";
}
$row33 = getRecord($sql33);
if (!is_array($row33)) {
    $row33 = array('TotEmp' => 0);
}

$sql44 = "SELECT COUNT(DISTINCT ta.UserId) AS cnt FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.PumpId WHERE ta.attendance_type='CHECK_IN' AND ta.CreatedDate BETWEEN '$from' AND '$to'";
if($frId){
    $sql44 .= " AND ta.PumpId='" . $conn->real_escape_string($frId) . "'";
}
$sql44 .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
if ($reqZoneId !== '' && $reqZoneId !== 'all') {
    $sql44 .= " AND tu.ZoneId='" . $conn->real_escape_string((string)$reqZoneId) . "'";
}
if ($reqSubZoneId !== '' && $reqSubZoneId !== 'all') {
    $sql44 .= " AND tu.SubZoneId='" . $conn->real_escape_string((string)$reqSubZoneId) . "'";
}
$row44 = getRecord($sql44);
$rncnt44 = (is_array($row44) && isset($row44['cnt'])) ? (int)$row44['cnt'] : 0;

$divisionBreakdown = array();
$zoneRowsBreak = getList("SELECT id, Name FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($allowedZoneIds) . " ORDER BY Name");
if ($reqZoneId !== '' && $reqZoneId !== 'all') {
    $zoneRowsBreak = array_values(array_filter($zoneRowsBreak, function ($r) use ($reqZoneId) {
        return (string)$r['id'] === (string)$reqZoneId;
    }));
}
foreach ($zoneRowsBreak as $zr) {
    $zid = (int)$zr['id'];
    $sqe = "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1 AND ZoneId='" . $conn->real_escape_string((string)$zid) . "'";
    if ($frId) {
        $sqe .= " AND UnderFrId='" . $conn->real_escape_string($frId) . "'";
    }
    $sqe .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
    if ($reqSubZoneId !== '' && $reqSubZoneId !== 'all') {
        $sqe .= " AND SubZoneId='" . $conn->real_escape_string((string)$reqSubZoneId) . "'";
    }
    $empC = getRecord($sqe);
    $te = (is_array($empC) && isset($empC['c'])) ? (int)$empC['c'] : 0;

    $sqa = "SELECT COUNT(DISTINCT ta.UserId) AS c FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.PumpId WHERE ta.attendance_type='CHECK_IN' AND ta.CreatedDate BETWEEN '$from' AND '$to' AND tu.ZoneId='" . $conn->real_escape_string((string)$zid) . "'";
    if ($frId) {
        $sqa .= " AND ta.PumpId='" . $conn->real_escape_string($frId) . "'";
    }
    $sqa .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
    if ($reqSubZoneId !== '' && $reqSubZoneId !== 'all') {
        $sqa .= " AND tu.SubZoneId='" . $conn->real_escape_string((string)$reqSubZoneId) . "'";
    }
    $attC = getRecord($sqa);
    $ac = (is_array($attC) && isset($attC['c'])) ? (int)$attC['c'] : 0;
    $divisionBreakdown[] = array(
        'name' => $zr['Name'],
        'tot' => $te,
        'pres' => $ac,
        'abs' => $te - $ac,
    );
}
?>
<br>
<h5>Total Employee : <?php echo $row33['TotEmp'];?> | Total Attendance: <?php echo $rncnt44;?> | Total Absent: <?php echo $row33['TotEmp']-$rncnt44;?></h5>
<?php if (!empty($divisionBreakdown)) { ?>
<div class="table-responsive mt-2 mb-2">
<table class="table table-sm table-bordered mb-0">
<thead class="thead-light"><tr><th>Division</th><th>Total employees</th><th>Attendance</th><th>Absent</th></tr></thead>
<tbody>
<?php foreach ($divisionBreakdown as $dr) { ?>
<tr>
<td><?php echo htmlspecialchars($dr['name'], ENT_QUOTES, 'UTF-8'); ?></td>
<td><?php echo (int)$dr['tot']; ?></td>
<td><?php echo (int)$dr['pres']; ?></td>
<td><?php echo (int)$dr['abs']; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php } ?>
</div>


<div class="card-datatable table-responsive">
   

<div class="card p-3">
<div class="table-responsive">
<table id="example" class="table table-bordered table-striped">
<thead class="thead-dark">
<tr>
    <th>Emp ID</th>
    <th>Employee Name</th>
    <th>Pump Name</th>
    <th>Division</th>
    <th>Sub Division</th>
    <th>State Name</th>
    <th>Date</th>
    <th>Check-In</th>
    <th>Break-In</th>
    <th>Break-Out</th>
    <th>Check-Out</th>
</tr>
</thead>
<tbody>
<?php

$sql = "SELECT ta.*,tu.ZoneId,tu.SubZoneId FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.PumpId
        WHERE ta.CreatedDate BETWEEN '$from' AND '$to'";

if($frId){
    $sql .= " AND ta.PumpId='$frId'";
}
$sql .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');

if($_REQUEST['ZoneId']){
                $ZoneId = $_REQUEST['ZoneId'];
                if($ZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.ZoneId='$ZoneId'";
                }
            }
            
            if($_REQUEST['SubZoneId']){
                $SubZoneId = $_REQUEST['SubZoneId'];
                if($SubZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.SubZoneId='$SubZoneId'";
                }
            }

$sql .= " ORDER BY ta.EmpId, ta.CreatedDate, ta.CreatedTime";
//echo $sql;
$res = $conn->query($sql);

$data = [];
$zoneNameCache = [];
$subZoneNameCache = [];

if (!$res) {
    echo '<div class="alert alert-danger m-3">Unable to load attendance data. Please try again or contact support.</div>';
    if (!empty($conn->error)) {
        echo '<!-- SQL error: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') . ' -->';
    }
}

while ($res && ($row = $res->fetch_assoc())) {
    $emp = $row['EmpId'] ?: $row['UserId'];
    $PumpId = $row['PumpId'];
    
    // Name handling
    if(!empty($row['EmpName'])){
        $name = $row['EmpName'];
    } else {
        $user = getRecord("SELECT ShopName,Lname,UnderFrId FROM tbl_users WHERE id='".$row['UserId']."'");
        $name = $user['ShopName'];
    }

     // Pump Name
    $pump = getRecord("SELECT ShopName,StateId FROM tbl_users WHERE id='$PumpId'");
    $pumpName = $pump['ShopName'];
    $StateId = $pump['StateId'];
    $state = getRecord("SELECT Name FROM tbl_state WHERE id='$StateId'");
    $stateName = $state['Name'];

    $date = $row['CreatedDate'];
    $type = strtoupper(trim($row['attendance_type']));
    $time = date("h:i A", strtotime($row['CreatedTime']));

    $data[$emp][$date]['name'] = $name;
    $data[$emp][$date]['pump'] = $pumpName;
    $data[$emp][$date]['state'] = $stateName;

    $zid = isset($row['ZoneId']) && $row['ZoneId'] !== '' && $row['ZoneId'] !== null ? (int) $row['ZoneId'] : 0;
    $szid = isset($row['SubZoneId']) && $row['SubZoneId'] !== '' && $row['SubZoneId'] !== null ? (int) $row['SubZoneId'] : 0;
    if (!array_key_exists($zid, $zoneNameCache)) {
        if ($zid > 0) {
            $zr = getRecord("SELECT Name FROM tbl_zone WHERE id='" . $zid . "'");
            $zoneNameCache[$zid] = isset($zr['Name']) ? $zr['Name'] : '—';
        } else {
            $zoneNameCache[$zid] = '—';
        }
    }
    if (!array_key_exists($szid, $subZoneNameCache)) {
        if ($szid > 0) {
            $szr = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='" . $szid . "'");
            $subZoneNameCache[$szid] = isset($szr['Name']) ? $szr['Name'] : '—';
        } else {
            $subZoneNameCache[$szid] = '—';
        }
    }
    $data[$emp][$date]['division'] = $zoneNameCache[$zid];
    $data[$emp][$date]['subdivision'] = $subZoneNameCache[$szid];

    $data[$emp][$date][$type][] = [
        'time'  => $time,
        'photo' => '../' . $row['Photo']
    ];
}

foreach($data as $empId => $dates){
    foreach($dates as $date => $att){

        echo "<tr>";
        echo "<td><b>$empId</b></td>";
        echo "<td>{$att['name']}</td>";
        echo "<td>{$att['pump']}</td>";
        echo "<td>" . htmlspecialchars($att['division'] ?? '—', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($att['subdivision'] ?? '—', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>{$att['state']}</td>";
        echo "<td>".date('d M Y', strtotime($date))."</td>";

        $types = ['CHECK_IN','BREAK_IN','BREAK_OUT','CHECK_OUT'];

        foreach($types as $t){
    echo "<td class='attendance-cell'>";

    if(!empty($att[$t])){
        echo "<div class='badge-group'>";
       foreach($att[$t] as $entry){
    $time  = $entry['time'];
    $photo = $entry['photo'];

    if(!empty($photo)){
        echo "<span class='badge badge-success attendance-badge' 
                data-photo='$photo' 
                style='cursor:pointer;'>$time</span>";
    } else {
        echo "<span class='badge badge-secondary'>$time</span>";
    }
}
        echo "</div>";
    } else {
        echo "<span class='text-muted'>-</span>";
    }

    echo "</td>";
}


        echo "</tr>";
    }
}
?>
</tbody>
</table>
</div>
</div>

<!-- Attendance Photo Modal -->
<div class="modal fade" id="attendancePhotoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title">Attendance Photo</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <img id="attendancePhotoPreview" src="" class="img-fluid rounded shadow" />
      </div>
    </div>
  </div>
</div>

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
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".attendance-badge").forEach(function(badge) {
        badge.addEventListener("click", function () {
            var photo = this.getAttribute("data-photo");
            document.getElementById("attendancePhotoPreview").src = photo;
            $('#attendancePhotoModal').modal('show');
        });
    });
});
</script>

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: ['excelHtml5'],
        order: [[2,'desc']]
    });
});
</script>
</body>
</html>
