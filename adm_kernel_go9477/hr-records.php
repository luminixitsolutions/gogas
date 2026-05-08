<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id   = $_SESSION['Admin']['id'];
$MainPage  = "Report";
$Page      = "Daily-Sale-Report-2";

$today      = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd   = date('Y-m-t');

// ----------------- Filters -----------------
$dateFilter     = " AND a.CreatedDate='$today' ";
$userDateFilter = "";
$extraFilter    = " WHERE tu.Roll NOT IN(1,5,55,9,22,23,63,3) AND tu.Status=1 ";

$calendar = $_REQUEST['calendar'] ?? "Today";

if ($calendar == "yesterday") {
    $yesterday = date('Y-m-d', strtotime("-1 day"));
    $dateFilter = " AND a.CreatedDate='$yesterday' ";
    $userDateFilter = " AND tu.JoinDate='$yesterday' ";
}
elseif ($calendar == "week") {
    $weekStart = date('Y-m-d', strtotime('monday this week'));
    $dateFilter = " AND a.CreatedDate BETWEEN '$weekStart' AND '$today' ";
    $userDateFilter = " AND tu.JoinDate BETWEEN '$weekStart' AND '$today' ";
}
elseif ($calendar == "month") {
    $dateFilter = " AND a.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
    $userDateFilter = " AND tu.JoinDate BETWEEN '$monthStart' AND '$today' ";
}
elseif ($calendar == "custom" && !empty($_REQUEST['FromDate']) && !empty($_REQUEST['ToDate'])) {
    $from = $_REQUEST['FromDate'];
    $to   = $_REQUEST['ToDate'];
    $dateFilter = " AND a.CreatedDate BETWEEN '$from' AND '$to' ";
    $userDateFilter = " AND tu.JoinDate BETWEEN '$from' AND '$to' ";
}

// Zone/SubZone/Franchise
if (!empty($_REQUEST['ZoneId']) && $_REQUEST['ZoneId'] != "all") {
    $extraFilter .= " AND tu.ZoneId='" . $_REQUEST['ZoneId'] . "' ";
}
if (!empty($_REQUEST['SubZoneId']) && $_REQUEST['SubZoneId'] != "all") {
    $extraFilter .= " AND tu.SubZoneId='" . $_REQUEST['SubZoneId'] . "' ";
}
if (!empty($_REQUEST['FrId']) && $_REQUEST['FrId'] != "all") {
    $extraFilter .= " AND tu.UnderFrId='" . $_REQUEST['FrId'] . "' ";
}

// ----------------- HR Report Type -----------------
$type = $_GET['type'] ?? 'total';

$sqlBase = "SELECT tu.*,tut.Name,tu2.Fname As UnderName,tu3.ShopName As UnderFrName,
               tu4.Fname AS UserByEmpName,tc.Name AS CityName,tu5.Fname As ModifiedName
        FROM tbl_users tu 
        LEFT JOIN tbl_user_type tut ON tut.id=tu.Roll 
        LEFT JOIN tbl_users tu2 ON tu.UnderUser=tu2.id 
        LEFT JOIN tbl_users tu3 ON tu3.id=tu.UnderFrId 
        LEFT JOIN tbl_city tc ON tc.id=tu.CityId 
        LEFT JOIN tbl_users tu5 ON tu5.id=tu.ModifiedBy
        LEFT JOIN tbl_users tu4 ON tu4.id=tu.UnderByUser ";

switch ($type) {
    case 'present':
        $sql = $sqlBase . " INNER JOIN tbl_attendance a ON a.UserId=tu.id
                  $extraFilter $dateFilter AND a.Type=1 AND a.Status=1 ";
        break;
    case 'leave':
        $sql = $sqlBase . " $extraFilter AND tu.id NOT IN (
                    SELECT UserId FROM tbl_attendance 
                    WHERE CreatedDate='$today' AND Type=1 AND Status=1
                 ) ";
        break;
    case 'new_hires':
        $sql = $sqlBase . " $extraFilter $userDateFilter ";
        break;
    case 'res_today':
        $sql = $sqlBase . " $extraFilter AND tu.ResignDate='$today' ";
        break;
    case 'res_month':
        $sql = $sqlBase . " $extraFilter AND tu.ResignDate BETWEEN '$monthStart' AND '$today' ";
        break;
    case 'res_year':
        $sql = $sqlBase . " $extraFilter AND YEAR(tu.ResignDate)=YEAR(CURDATE()) ";
        break;
    case 'below6':
        $sql = "SELECT * FROM (".$sqlBase.$extraFilter.") t WHERE TIMESTAMPDIFF(MONTH,t.JoinDate,CURDATE())<6";
        break;
    case 'six_to_one':
        $sql = "SELECT * FROM (".$sqlBase.$extraFilter.") t WHERE TIMESTAMPDIFF(MONTH,t.JoinDate,CURDATE()) BETWEEN 6 AND 12";
        break;
    case 'above1':
        $sql = "SELECT * FROM (".$sqlBase.$extraFilter.") t WHERE TIMESTAMPDIFF(MONTH,t.JoinDate,CURDATE())>12";
        break;
    default:
        $sql = $sqlBase . " $extraFilter ";
}

$employees = getList($sql);
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> - HR Report</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include_once 'header_script.php'; ?>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">
<?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>
<div class="layout-container">
<div class="layout-content">
<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">HR Report</h4>
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">
    <div class="form-group col-md-2">
        <label class="form-label">Zone </label>
        <select class="form-control" id="ZoneId" name="ZoneId">
            <option value="all">All</option>
            <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["ZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
            <?php } ?>
        </select>
    </div>
                                        
    <div class="form-group col-md-2">
        <label class="form-label">Sub Zone </label>
        <select class="form-control" id="SubZoneId" name="SubZoneId">
            <option value="all">All</option>
            <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["SubZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
            <?php } ?>
        </select>
    </div>
                           
    <div class="form-group col-md-4">
        <label class="form-label">Franchise </label>
        <select class="select2-demo form-control" id="FrId" name="FrId">
            <option value="all">All</option>
            <?php $sql = "SELECT id,ShopName FROM tbl_users_bill WHERE Roll = 5 AND Status = 1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["FrId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['ShopName'];?></option>
            <?php } ?>
        </select>
    </div>  

    <div class="form-group col-lg-2">
        <label class="form-label">Select Report</label>
        <select class="form-control" id="ReportType" name="calendar" onchange="showdate(this.value)">
            <option value="Today" <?php if ($_REQUEST['calendar'] == 'Today') { ?> selected <?php } ?>>Today</option>
            <option value="yesterday" <?php if ($_REQUEST['calendar'] == 'yesterday') { ?> selected <?php } ?>>Yesterday</option>
            <option value="week" <?php if ($_REQUEST['calendar'] == 'week') { ?> selected <?php } ?>>This Week</option>
            <option value="month" <?php if ($_REQUEST['calendar'] == 'month') { ?> selected <?php } ?>>This Month</option>
            <option value="custom" <?php if ($_REQUEST['calendar'] == 'custom') { ?> selected <?php } ?>>Custom</option>
        </select>
    </div>

    <div class="form-group col-md-2 customfmdt" <?php if ($_REQUEST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">From Date </label>
        <input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
    </div>
    <div class="form-group col-md-2 customtodt" <?php if ($_REQUEST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">To Date</label>
        <input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off">
    </div>

    <input type="hidden" name="Search" value="Search">
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
    </div>
    <?php if(isset($_REQUEST['Search'])) {?>
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" title="Clear Filter">X</a>
    </div>
    <?php } ?>
</div>
</form><br>
                                            </div>
                                        </div>
                                    </div>

<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
   <th>Photo</th>
   <th>Employee ID</th>
   <th>Employee Name</th>
   <th>Zone</th>
   <th>Today Attendance</th>
   <th>Joining Date</th>
   <th>Since Joining</th>
   <th>Contact No</th>
   <th>Another Contact No</th>
   <th>Status</th>
   <th>Under By Employee</th>
   <th>Under Franchises</th>
   <th>Roll</th>
   <th>Reporting Manager</th>
   <th>Under By Reporting Manager</th>
   <th>Email Id</th>
   <th>Address</th>
   <th>Date of Join</th>
   <th>Per Day Salary</th>
   <th>Register Date</th>
   <th>City</th>
   <th>Date Of Birth</th>
   <th>Aadhar Card No</th>
   <th>Blood Group</th>
   <th>Bank Holder Name</th>
   <th>Bank Name</th>
   <th>Account No</th>
   <th>Branch</th>
   <th>IFSC Code</th>
   <th>UPI ID</th>
   <th>Referal Code</th>
   <th>Referral Name</th>
   <th>Reference Mobile No</th>
   <th>Reference Mobile No 2</th>
   <th>Reference Email Id</th>
   <th>Nominee Name</th>
   <th>Nominee Relation</th>
   <th>Nominee Contact No</th>
   <th>Nominee Aadhar Card No</th>
   <th>Monthly Salary</th>
   <th>Resignation Date</th>
   <th>Rejoin Date</th>
   <th>Approve By</th>
</tr>
</thead>
<tbody>
<?php
foreach ($employees as $row) {
    // Attendance check
    $attQuery = "SELECT id FROM tbl_attendance 
                 WHERE CreatedDate='$today' AND Type=1 AND Status=1 AND UserId='".$row['id']."' ";
    $isPresent = getRow($attQuery);
    $attstatus = ($isPresent > 0) ? "P" : "A";

    // zone name
    $zoneRow = getRecord("SELECT Name FROM tbl_zone WHERE id='".$row['ZoneId']."'");
    $zoneName = $zoneRow['Name'];

    // duration
    $joinDate = $row['JoinDate'];
    $date1 = new DateTime($joinDate);
    $date2 = new DateTime($today);
    $interval = $date1->diff($date2);
    $duration = ($interval->y>0?$interval->y." yr ":"")
              . ($interval->m>0?$interval->m." mo ":"")
              . ($interval->d>0?$interval->d." d":"");
    if ($duration=="") $duration="0 days";
?>
<tr>
   <td><?php if(empty($row["Photo"]) || !file_exists('../uploads/'.$row["Photo"])) { ?>
         <img src="user_icon.jpg" style="width:40px;height:40px;">
       <?php } else { ?>
         <img src="../uploads/<?php echo $row["Photo"];?>" style="width:40px;height:40px;">
       <?php } ?>
   </td>
   <td><?= $row['CustomerId']; ?></td>
   <td><?= $row['Fname']." ".$row['Lname']; ?></td>
   <td><?= $zoneName; ?></td>
   <td><?= $attstatus; ?></td>
   <td><?= date("d/m/Y", strtotime($joinDate)); ?></td>
   <td><?= $duration; ?></td>
   <td><?= $row['Phone']; ?></td>
   <td><?= $row['Phone2']; ?></td>
   <td><?= ($row['Status']=='1'?"<span style='color:green;'>Active</span>":"<span style='color:red;'>Inactive</span>"); ?></td>
   <td><?= $row['UserByEmpName']; ?></td>
   <td><?= $row['UnderFrName']; ?></td>
   <td><?= $row['Name']; ?></td>
   <td><?= ($row['ReportingMgr']=='1'?"<span style='color:green;'>Yes</span>":"<span style='color:red;'>No</span>"); ?></td>
   <td><?= ($row['UnderUser']==0?"NA":$row['UnderName']); ?></td>
   <td><?= $row['EmailId']; ?></td>
   <td><?= $row['Address']; ?></td>
   <td><?= $row['JoinDate']; ?></td>
   <td><?= $row['PerDaySalary']; ?></td>
   <td><?= date("d/m/Y", strtotime($row['CreatedDate'])); ?></td>
   <td><?= $row['CityName']; ?></td>
   <td><?php if (!empty($row['Dob']) && $row['Dob'] != '0000-00-00') echo date("d/m/Y", strtotime($row['Dob'])); ?></td>
   <td><?= $row['AadharNo']; ?></td>
   <td><?= $row['BloodGroup']; ?></td>
   <td><?= $row['AccountName']; ?></td>
   <td><?= $row['BankName']; ?></td>
   <td><?= $row['AccountNo']; ?></td>
   <td><?= $row['Branch']; ?></td>
   <td><?= $row['IfscCode']; ?></td>
   <td><?= $row['UpiNo']; ?></td>
   <td><?= $row['ReferCode']; ?></td>
   <td><?= $row['ReferName']; ?></td>
   <td><?= $row['RefPhone']; ?></td>
   <td><?= $row['RefPhone2']; ?></td>
   <td><?= $row['RefEmailId']; ?></td>
   <td><?= $row['NomineeName']; ?></td>
   <td><?= $row['NomineeRelation']; ?></td>
   <td><?= $row['NomineePhone']; ?></td>
   <td><?= $row['NomineeAadharNo']; ?></td>
   <td><?= $row['MonthlySalary']; ?></td>
   <td><?php if (!empty($row['ResignDate']) && $row['ResignDate'] != '0000-00-00') echo date("d/m/Y", strtotime($row['ResignDate'])); ?></td>
   <td><?php if (!empty($row['ReJoinDate']) && $row['ReJoinDate'] != '0000-00-00') echo date("d/m/Y", strtotime($row['ReJoinDate'])); ?></td>
   <td><?= $row['ApproveBy']; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<?php include_once 'footer_script.php'; ?>
<script>
function showdate(val){
    if(val == 'custom'){
        $('.customfmdt').show();
        $('.customtodt').show();
    } else {
        $('.customfmdt').hide();
        $('.customtodt').hide();
        $('#FromDate').val('');
        $('#ToDate').val('');
    }
}
$(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        order: [[4, 'desc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,
                filename: 'hr_report',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var downrows = 5;
                    var clRow = $('row', sheet);
                    clRow.each(function() {
                        var ind = parseInt($(this).attr('r'));
                        $(this).attr("r", ind + downrows);
                    });
                    $('row c', sheet).each(function() {
                        var pre = $(this).attr('r').substring(0,1);
                        var ind = parseInt($(this).attr('r').substring(1));
                        $(this).attr("r", pre + (ind + downrows));
                    });
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }
                    var title1    = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2    = AddRow(2, [{ cell: 'A', text: 'HR Report' }]);
                    var period    = AddRow(3, [{ cell: 'A', text: '<?php echo date("d M Y"); ?>' }]);
                    var generated = AddRow(4, [{ cell: 'A', text: 'Generated On: <?php echo date("d-m-Y H:i:s"); ?>' }]);
                    var blankRow  = AddRow(5, [{ cell: 'A', text: '' }]);
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + period + generated + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});
</script>

</body>
</html>
