<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Report-New";
$Page = "Daily-Sale-Report";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> </title>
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
/* ==========================================
   MONTH CALCULATION (UNCHANGED)
========================================== */
function calMonth($fromdate, $todate){
    $ts1 = strtotime($fromdate);
    $ts2 = strtotime($todate);

    $year1  = date('Y', $ts1);
    $year2  = date('Y', $ts2);
    $month1 = date('m', $ts1);
    $month2 = date('m', $ts2);

    $diff = (($year2 - $year1) * 12) + ($month2 - $month1);
    return ($diff > 0) ? $diff : 0;
}

/* ==========================================
   LOAD ALL REVENUE DATA (RUNS ONCE)
========================================== */
function loadRevenueData($fromDate, $toDate){
    global $conn;

    $sql = "
    SELECT 
        FrId,
        DATE(InvoiceDate) AS inv_date,
        PayType,
        COUNT(*) AS invoices,
        SUM(NetAmount) AS amount
    FROM tbl_customer_invoice
    WHERE InvoiceDate BETWEEN '$fromDate' AND '$toDate'
    GROUP BY FrId, inv_date, PayType

    UNION ALL

    SELECT 
        FrId,
        DATE(InvoiceDate) AS inv_date,
        PayType,
        COUNT(*) AS invoices,
        SUM(NetAmount) AS amount
    FROM tbl_customer_invoice_2025
    WHERE InvoiceDate BETWEEN '$fromDate' AND '$toDate'
    GROUP BY FrId, inv_date, PayType
    ";

    $res = $conn->query($sql);

    $data = [];
    while($r = $res->fetch_assoc()){
        $fid  = $r['FrId'];
        $date = $r['inv_date'];
        $pay  = $r['PayType'];

        $data[$fid][$date][$pay]['inv'] =
            ($data[$fid][$date][$pay]['inv'] ?? 0) + $r['invoices'];

        $data[$fid][$date][$pay]['amt'] =
            ($data[$fid][$date][$pay]['amt'] ?? 0) + $r['amount'];

        // TOTAL (ALL payment types)
        $data[$fid][$date]['ALL']['inv'] =
            ($data[$fid][$date]['ALL']['inv'] ?? 0) + $r['invoices'];

        $data[$fid][$date]['ALL']['amt'] =
            ($data[$fid][$date]['ALL']['amt'] ?? 0) + $r['amount'];
    }

    return $data;
}

/* ==========================================
   FAST INVOICE COUNT (NO DB)
========================================== */
function ftdRevenueFast($data, $frid, $fromdate, $todate, $paymode=''){

    $payTypes = ['ALL'];

    if($paymode != ''){
        if($paymode == 'Cash'){
            $payTypes = ['Cash'];
        } else {
            $payTypes = [
                'UPI','Phone Pay','Paytm',
                'Online Payment','Other UPI'
            ];
        }
    }

    $total = 0;
    for($d=strtotime($fromdate); $d<=strtotime($todate); $d+=86400){
        $date = date('Y-m-d', $d);
        foreach($payTypes as $p){
            $total += $data[$frid][$date][$p]['inv'] ?? 0;
        }
    }
    return $total;
}

/* ==========================================
   FAST AMOUNT SUM (NO DB)
========================================== */
function ftdRevenueAmtFast($data, $frid, $fromdate, $todate, $paymode=''){

    $payTypes = ['ALL'];

    if($paymode != ''){
        if($paymode == 'Cash'){
            $payTypes = ['Cash'];
        } else {
            $payTypes = [
                'UPI','Phone Pay','Paytm',
                'Online Payment','Other UPI',
                'Borrowing','Swiggy','Zomato'
            ];
        }
    }

    $total = 0;
    for($d=strtotime($fromdate); $d<=strtotime($todate); $d+=86400){
        $date = date('Y-m-d', $d);
        foreach($payTypes as $p){
            $total += $data[$frid][$date][$p]['amt'] ?? 0;
        }
    }
    return round($total, 2);
}
?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Daily Sale Report
  
</h4>

<div class="card" style="padding: 10px;">
  <?php 
  $yesterday = date('Y-m-d', strtotime('-1 day'));
$monthStart = date('Y-m').'-01';

$lastMonth = date('Y-m', strtotime('-1 month'));
//$lastmonth_startdate = $lastMonth.'-01';
//$lastmonth_enddate   = date('Y-m-t', strtotime('-1 month'));

$lastmonth_startdate = date('Y-m-01', strtotime('-1 month'));
$lastmonth_enddate   = date('Y-m-d', strtotime('-1 month -1 day'));


/* Load revenue ONCE */
$revenueData = loadRevenueData($lastmonth_startdate, $yesterday);

/* Outlets */
$sql = "
SELECT 
    u.id,
    u.CustomerId,
    u.ShopName,
    u.Location,
    u.SellDate,
    u.OwnFranchise,
    z.Name AS ZoneName,
    sz.Name AS SubZoneName
FROM tbl_users u
LEFT JOIN tbl_zone z ON z.id = u.ZoneId
LEFT JOIN tbl_sub_zone sz ON sz.id = u.SubZoneId
WHERE u.Roll = 5 AND u.Status = 1
";
$outlets = getList($sql);

function franchiseBadge($code){
    switch((string)$code){
        case '1': return '<span class="badge badge-success">COCO</span>';
        case '2': return '<span class="badge badge-warning">FOFO</span>';
        case '3': return '<span class="badge badge-info">FOCO</span>';
        case '4': return '<span class="badge badge-danger">COFO</span>';
        default:  return '<span class="badge badge-secondary">NA</span>';
    }
}
?>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
    <th>Outlet ID</th>
    <th>Outlet Name</th>
    <th>Location</th>
    <th>Zone</th>
    <th>Sub Zone</th>
    <th>Franchise</th>
    <th>Opening Date</th>
    <th>Vintage (Months)</th>
    <th>FTD Inv</th>
    <th>FTD Amt</th>
    <th>MTD Inv</th>
    <th>MTD Amt</th>
    <th>PMSD Inv</th>
    <th>PMSD Amt</th>
    <th>% Growth Inv</th>
    <th>% Growth Amt</th>
    <th>Cash Inv</th>
    <th>Cash Amt</th>
    <th>UPI Inv</th>
    <th>UPI Amt</th>
</tr>
</thead>

<tbody>
<?php foreach($outlets as $o):

    /* ----------- CALCULATIONS ----------- */

    $ftd_inv = ftdRevenueFast($revenueData, $o['id'], $yesterday, $yesterday);
    $ftd_amt = ftdRevenueAmtFast($revenueData, $o['id'], $yesterday, $yesterday);

    $mtd_inv = ftdRevenueFast($revenueData, $o['id'], $monthStart, $yesterday);
    $mtd_amt = ftdRevenueAmtFast($revenueData, $o['id'], $monthStart, $yesterday);

    $pmsd_inv = ftdRevenueFast($revenueData, $o['id'], $lastmonth_startdate, $lastmonth_enddate);
    $pmsd_amt = ftdRevenueAmtFast($revenueData, $o['id'], $lastmonth_startdate, $lastmonth_enddate);

    $growth_inv = ($pmsd_inv > 0)
        ? round((($mtd_inv - $pmsd_inv) / $pmsd_inv) * 100, 2)
        : 0;

    $growth_amt = ($pmsd_amt > 0)
        ? round((($mtd_amt - $pmsd_amt) / $pmsd_amt) * 100, 2)
        : 0;

    $cash_inv = ftdRevenueFast($revenueData, $o['id'], $monthStart, $yesterday, 'Cash');
    $cash_amt = ftdRevenueAmtFast($revenueData, $o['id'], $monthStart, $yesterday, 'Cash');

    $upi_inv = ftdRevenueFast($revenueData, $o['id'], $monthStart, $yesterday, 'UPI');
    $upi_amt = ftdRevenueAmtFast($revenueData, $o['id'], $monthStart, $yesterday, 'UPI');
?>

<tr>
    <td><?= $o['CustomerId'] ?></td>
    <td><?= $o['ShopName'] ?></td>
    <td><?= $o['Location'] ?></td>
    <td><?= $o['ZoneName'] ?? '-' ?></td>
    <td><?= $o['SubZoneName'] ?? '-' ?></td>
    <td class="text-center"><?= franchiseBadge($o['OwnFranchise']) ?></td>
    <td><?= date('d/m/Y', strtotime($o['SellDate'])) ?></td>
    <td><?= calMonth($o['SellDate'], date('Y-m-d')) ?></td>
    <td><?= $ftd_inv ?></td>
    <td><?= number_format($ftd_amt,2) ?></td>
    <td><?= $mtd_inv ?></td>
    <td><?= number_format($mtd_amt,2) ?></td>
    <td><?= $pmsd_inv ?></td>
    <td><?= number_format($pmsd_amt,2) ?></td>
    <td><?= $growth_inv ?>%</td>
    <td><?= $growth_amt ?>%</td>
    <td><?= $cash_inv ?></td>
    <td><?= number_format($cash_amt,2) ?></td>
    <td><?= $upi_inv ?></td>
    <td><?= number_format($upi_amt,2) ?></td>
</tr>

<?php endforeach; ?>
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
 function changeStatus(id,val){
     window.location.href='expense-request.php?action=changestatus&id='+id+'&status='+val;
 }
    $(document).ready(function() {
    $('#example').DataTable({
         "scrollX": true,
         "pageLength":50,
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5'
        ]
    });
});
</script>
</body>
</html>
