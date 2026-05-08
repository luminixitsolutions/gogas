<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$user_id = $_SESSION['Admin']['id'];
$MainPage = "Report";
$Page = "Daily-Sale-Report-2";

/* ================= SAFE DATES ================= */
$FromDate = $_POST['FromDate'] ?? date('Y-m-01');
$ToDate   = $_POST['ToDate'] ?? date('Y-m-d');

if (strtotime($FromDate) > strtotime($ToDate)) {
    [$FromDate, $ToDate] = [$ToDate, $FromDate];
}

$previousFromDate = date("Y-m-d", strtotime("$FromDate -1 month"));
$previousToDate   = date("Y-m-d", strtotime("$ToDate -1 month"));
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title>Daily Sale Report - <?php echo $Proj_Title; ?></title>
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

<h4 class="font-weight-bold py-3 mb-0">Daily Sale Report</h4>

<!-- ================= FILTER FORM ================= -->
<div class="card p-2">
<form method="post">

<div class="form-row">

<div class="form-group col-md-3">
<label>Franchise</label>
<select name="frid" class="select2-demo form-control">
<option value="all">All</option>
<?php foreach(getList("SELECT id,ShopName,Phone FROM tbl_users_bill WHERE Roll=5") as $r){ ?>
<option value="<?= $r['id'] ?>" <?= ($_POST['frid']??'')==$r['id']?'selected':'' ?>>
<?= $r['ShopName']." (".$r['Phone'].")" ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group col-md-2">
<label>Zone</label>
<select name="ZoneId" class="form-control">
<option value="all">All</option>
<?php foreach(getList("SELECT id,Name FROM tbl_zone WHERE Status=1") as $r){ ?>
<option value="<?= $r['id'] ?>" <?= ($_POST['ZoneId']??'')==$r['id']?'selected':'' ?>>
<?= $r['Name'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group col-md-2">
<label>Sub Zone</label>
<select name="SubZoneId" class="form-control">
<option value="all">All</option>
</select>
</div>

<div class="form-group col-md-2">
<label>From Date</label>
<input type="date" name="FromDate" value="<?= $FromDate ?>" class="form-control">
</div>

<div class="form-group col-md-2">
<label>To Date</label>
<input type="date" name="ToDate" value="<?= $ToDate ?>" class="form-control">
</div>

<div class="form-group col-md-1 mt-4">
<button class="btn btn-primary" name="Search">Search</button>
</div>

</div>
</form>
</div>

<?php
/* ================= HELPER FUNCTIONS ================= */
function calMonth($from,$to){
    return max(0, ((date('Y',strtotime($to))-date('Y',strtotime($from)))*12)+(date('m',strtotime($to))-date('m',strtotime($from))));
}
function payTypes($m){
    $m = strtolower($m);

    switch ($m) {
        case 'cash':
            return ['Cash'];

        case 'upi':
            return ['UPI','Phone Pay','Paytm','Online Payment','Other UPI'];

        case 'zomato':
            return ['Swiggy','Zomato'];

        case 'credit':
            return ['Borrowing'];

        default:
            return null;
    }
}

function sumInv($rev,$id,$p,$t=null){
    $s=0; if(!isset($rev[$id][$p])) return 0;
    foreach($rev[$id][$p] as $pt=>$v){ if(!$t||in_array($pt,$t)) $s+=$v['inv']; }
    return $s;
}
function sumAmt($rev,$id,$p,$t=null){
    $s=0; if(!isset($rev[$id][$p])) return 0;
    foreach($rev[$id][$p] as $pt=>$v){ if(!$t||in_array($pt,$t)) $s+=$v['amt']; }
    return round($s,2);
}
function franchiseBadge($c){
    switch ((string)$c) {
        case '1':
            return '<span class="badge badge-success">COCO</span>';

        case '2':
            return '<span class="badge badge-warning">FOFO</span>';

        case '3':
            return '<span class="badge badge-info">FOCO</span>';

        case '4':
            return '<span class="badge badge-danger">COFO</span>';

        default:
            return '<span class="badge badge-secondary">NA</span>';
    }
}

?>

<?php
/* ================= LOAD DATA ONLY ON SEARCH ================= */
if(isset($_POST['Search'])){

$sqlRevenue = "
SELECT FrId,PayType,Roll,Status,
CASE WHEN InvoiceDate BETWEEN '$FromDate' AND '$ToDate' THEN 'CUR'
     WHEN InvoiceDate BETWEEN '$previousFromDate' AND '$previousToDate' THEN 'PRE' END period,
COUNT(*) inv, SUM(NetAmount) amt
FROM (
 SELECT FrId,InvoiceDate,PayType,NetAmount,Roll,Status FROM tbl_customer_invoice
 UNION ALL
 SELECT FrId,InvoiceDate,PayType,NetAmount,Roll,Status FROM tbl_customer_invoice_2025
) a
WHERE InvoiceDate BETWEEN '$previousFromDate' AND '$ToDate' AND Roll=2 AND Status=1
GROUP BY FrId,PayType,period
";
$rev=[]; foreach(getList($sqlRevenue) as $r){
$rev[$r['FrId']][$r['period']][$r['PayType']]['inv']=($rev[$r['FrId']][$r['period']][$r['PayType']]['inv']??0)+$r['inv'];
$rev[$r['FrId']][$r['period']][$r['PayType']]['amt']=($rev[$r['FrId']][$r['period']][$r['PayType']]['amt']??0)+$r['amt'];
}

$sql="
SELECT u.*,z.Name ZoneName,sz.Name SubZoneName,st.Name StateName,tu.Fname ManagerName
FROM tbl_users u
LEFT JOIN tbl_zone z ON z.id=u.ZoneId
LEFT JOIN tbl_sub_zone sz ON sz.id=u.SubZoneId
LEFT JOIN tbl_state st ON st.id=u.StateId
LEFT JOIN tbl_users tu ON tu.UnderFrId=u.id
WHERE u.Roll=5 AND u.Status=1
";
if($_POST['ZoneId']!='all') $sql.=" AND u.ZoneId='{$_POST['ZoneId']}'";
if($_POST['SubZoneId']!='all') $sql.=" AND u.SubZoneId='{$_POST['SubZoneId']}'";
if($_POST['frid']!='all') $sql.=" AND u.id='{$_POST['frid']}'";
$sql.=" GROUP BY u.id";
$outlets=getList($sql);
?>

<div class="card-datatable table-responsive mt-3">
<table id="example" class="table table-bordered">
<thead>
<tr>
<th>Outlet ID</th><th>Name</th><th>State</th><th>Location</th><th>Zone</th><th>SubZone</th>
<th>Franchise</th><th>Open Date</th><th>Vintage</th><th>Manager</th>
<th>MTD Inv</th><th>MTD Amt</th><th>PMSD Inv</th><th>PMSD Amt</th>
<th>%Inv</th><th>%Amt</th>
<th>Cash Inv</th><th>Cash Amt</th>
<th>UPI Inv</th><th>UPI Amt</th>
<th>Zomato Inv</th><th>Zomato Amt</th>
<th>Credit Inv</th><th>Credit Amt</th>
</tr>
</thead>
<tbody>
<?php foreach($outlets as $o):
$mtdInv=sumInv($rev,$o['id'],'CUR');
$mtdAmt=sumAmt($rev,$o['id'],'CUR');
if($mtdAmt<=30) continue;
$pInv=sumInv($rev,$o['id'],'PRE');
$pAmt=sumAmt($rev,$o['id'],'PRE');
?>
<tr>
<td><?= $o['CustomerId'] ?></td>
<td><?= $o['ShopName'] ?></td>
<td><?= $o['StateName'] ?></td>
<td><?= $o['Location'] ?></td>
<td><?= $o['ZoneName'] ?></td>
<td><?= $o['SubZoneName'] ?></td>
<td><?= franchiseBadge($o['OwnFranchise']) ?></td>
<td><?= date('d/m/Y',strtotime($o['SellDate'])) ?></td>
<td><?= calMonth($o['SellDate'],date('Y-m-d')) ?></td>
<td><?= $o['ManagerName'] ?></td>
<td><?= $mtdInv ?></td>
<td><?= $mtdAmt ?></td>
<td><?= $pInv ?></td>
<td><?= $pAmt ?></td>
<td><?= $pInv?round((($mtdInv-$pInv)/$pInv)*100,2):0 ?>%</td>
<td><?= $pAmt?round((($mtdAmt-$pAmt)/$pAmt)*100,2):0 ?>%</td>
<td><?= sumInv($rev,$o['id'],'CUR',payTypes('cash')) ?></td>
<td><?= sumAmt($rev,$o['id'],'CUR',payTypes('cash')) ?></td>
<td><?= sumInv($rev,$o['id'],'CUR',payTypes('upi')) ?></td>
<td><?= sumAmt($rev,$o['id'],'CUR',payTypes('upi')) ?></td>
<td><?= sumInv($rev,$o['id'],'CUR',payTypes('zomato')) ?></td>
<td><?= sumAmt($rev,$o['id'],'CUR',payTypes('zomato')) ?></td>
<td><?= sumInv($rev,$o['id'],'CUR',payTypes('credit')) ?></td>
<td><?= sumAmt($rev,$o['id'],'CUR',payTypes('credit')) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<?php } ?>

</div>
</div></div>

<?php include_once 'footer.php'; ?>
</div></div></div>

<?php include_once 'footer_script.php'; ?>
<script>
$(function(){
 if($('#example').length){
  $('#example').DataTable({scrollX:true,pageLength:50,dom:'Bfrtip',buttons:['excelHtml5']});
 }
});
</script>
</body>
</html>
