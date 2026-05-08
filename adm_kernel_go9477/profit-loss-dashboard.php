<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$MainPage = "Profit-Loss";
$Page = "Profit-Loss-Dashboard";

$month = isset($_POST['month']) ? $_POST['month'] : date('m');
$year  = isset($_POST['year'])  ? $_POST['year']  : date('Y');
$frid  = isset($_POST['frid'])  ? $_POST['frid']  : 'all';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Profit Loss Dashboard</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include_once 'header_script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

<div class="container-fluid mt-4">

<h4 class="mb-3 font-weight-bold">📊 Outlet Performance Dashboard</h4>

<!-- ================= FILTER ================= -->
<form method="post" class="card p-3 mb-4">
<div class="row">

<div class="col-md-4">
<label>Franchise</label>
<select name="frid" class="form-control">
<option value="all">All</option>
<?php
$fr = getList("SELECT id,ShopName FROM tbl_users_bill WHERE Status=1");
foreach($fr as $f){
?>
<option value="<?php echo $f['id']; ?>" <?php if($frid==$f['id']) echo "selected"; ?>>
<?php echo $f['ShopName']; ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-3">
<label>Month</label>
<select name="month" class="form-control">
<?php for($m=1;$m<=12;$m++){
$mm = sprintf("%02d",$m);
?>
<option value="<?php echo $mm; ?>" <?php if($month==$mm) echo "selected"; ?>>
<?php echo date("M", mktime(0,0,0,$m,1)); ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-3">
<label>Year</label>
<select name="year" class="form-control">
<option value="2025" <?php if($year==2025) echo "selected"; ?>>2025</option>
<option value="2024" <?php if($year==2024) echo "selected"; ?>>2024</option>
</select>
</div>

<div class="col-md-2 align-self-end">
<button class="btn btn-primary btn-block">Search</button>
</div>

</div>
</form>

<?php
$typeA=$typeB=$typeC=0;
$typeA_list=$typeB_list=$typeC_list=[];

$sql="SELECT * FROM tbl_users_bill WHERE Status=1";
if($frid!='all'){
    $sql.=" AND id='$frid'";
}
$res=$conn->query($sql);

while($row=$res->fetch_assoc()){

$FrId=$row['id'];
$invshareper=($row['OwnFranchise']==2)?85:12;

$row5=getRecord("SELECT COALESCE(SUM(NetAmount),0) NetAmount FROM tbl_customer_invoice_2025 WHERE FrId='$FrId' AND MONTH(InvoiceDate)='$month' AND YEAR(InvoiceDate)='$year'");
$row2=getRecord("SELECT COALESCE(SUM(AccAmount),0) TotPetty FROM tbl_expense_request WHERE FrId='$FrId' AND AdminStatus=1 AND MONTH(ExpenseDate)='$month' AND YEAR(ExpenseDate)='$year'");
$row3=getRecord("SELECT COALESCE(SUM(PerDaySalary*30),0) MonthlySalary FROM tbl_users WHERE UnderFrId='$FrId'");
$row4=getRecord("SELECT COALESCE(SUM(MonthlyRent),0) MonthlyRent FROM tbl_users_bill WHERE id='$FrId'");

$invshare=($row5['NetAmount']*$invshareper)/100;
$gst=($row5['NetAmount']*5)/100;
$ho=($row5['NetAmount']*5)/100;

$balance=$row5['NetAmount']-$row2['TotPetty']-$row3['MonthlySalary']-$row4['MonthlyRent']-$invshare-$gst-$ho;

$performance=($row5['NetAmount']>0)?($balance/$row5['NetAmount'])*100:0;
$performance=number_format($performance,2);

if($performance>=100){
    $typeA++; $typeA_list[]=['n'=>$row['ShopName'],'p'=>$performance];
}elseif($performance>=70){
    $typeB++; $typeB_list[]=['n'=>$row['ShopName'],'p'=>$performance];
}else{
    $typeC++; $typeC_list[]=['n'=>$row['ShopName'],'p'=>$performance];
}
}
?>

<!-- ================= SUMMARY ================= -->
<div class="row mb-4">
<div class="col-md-4"><div class="card text-center border-success"><div class="card-body"><h5 class="text-success">Type A</h5><h2><?php echo $typeA;?></h2></div></div></div>
<div class="col-md-4"><div class="card text-center border-warning"><div class="card-body"><h5 class="text-warning">Type B</h5><h2><?php echo $typeB;?></h2></div></div></div>
<div class="col-md-4"><div class="card text-center border-danger"><div class="card-body"><h5 class="text-danger">Type C</h5><h2><?php echo $typeC;?></h2></div></div></div>
</div>

<!-- ================= GRAPH ================= -->
<div class="card mb-4">
<div class="card-body">
<canvas id="chart"></canvas>
</div>
</div>

<script>
new Chart(document.getElementById('chart'),{
type:'doughnut',
data:{
labels:['Type A','Type B','Type C'],
datasets:[{
data:[<?php echo $typeA;?>,<?php echo $typeB;?>,<?php echo $typeC;?>],
backgroundColor:['#16a34a','#f97316','#dc2626']
}]
}
});
</script>

</div>

<?php include_once 'footer_script.php'; ?>
</body>
</html>
