<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Report";
$Page = "Daily-Sale-Report-2";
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

<?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">




<?php 
function calMonth($fromdate,$todate){
$date1 = $fromdate;
$date2 = $todate;
$ts1 = strtotime($date1);
$ts2 = strtotime($date2);
$year1 = date('Y', $ts1);
$year2 = date('Y', $ts2);
$month1 = date('m', $ts1);
$month2 = date('m', $ts2);
$diff = (($year2 - $year1) * 12) + ($month2 - $month1);
if($diff > 0){
    $totmonth = $diff;
}
else{
    $totmonth = 0;
}
return $totmonth;
}

function getPayTypeCondition($paymode) {
    $conditions = [
        'cash'    => " AND PayType = 'Cash' ",
        'zomato'  => " AND PayType IN ('Swiggy','Zomato') ",
        'credit'  => " AND PayType = 'Borrowing' ",
        'default' => " AND PayType IN ('UPI','Phone Pay','Paytm','Online Payment','Other UPI') "
    ];

    $paymode = strtolower(trim($paymode));
    return $conditions[$paymode] ?? $conditions['default'];
}

function ftdRevenue($frid, $fromdate, $todate, $paymode) {
    global $conn;
    $payTypeSQL = $paymode !== '' ? getPayTypeCondition($paymode) : '';

    $sql = "
        SELECT SUM(TotalInv) AS TotalInv FROM (
            SELECT COUNT(*) AS TotalInv FROM tbl_customer_invoice 
            WHERE FrId = '$frid' AND InvoiceDate BETWEEN '$fromdate' AND '$todate' $payTypeSQL
            UNION ALL
            SELECT COUNT(*) AS TotalInv FROM tbl_customer_invoice_2025 
            WHERE FrId = '$frid' AND InvoiceDate BETWEEN '$fromdate' AND '$todate' $payTypeSQL
        ) AS a
    ";

    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    return $row['TotalInv'] ?? 0;
}

function ftdRevenueAmt($frid, $fromdate, $todate, $paymode) {
    global $conn;
    $payTypeSQL = $paymode !== '' ? getPayTypeCondition($paymode) : '';

    $sql = "
        SELECT SUM(NetAmount) AS NetAmount FROM (
            SELECT SUM(NetAmount) AS NetAmount FROM tbl_customer_invoice 
            WHERE FrId = '$frid' AND InvoiceDate BETWEEN '$fromdate' AND '$todate' $payTypeSQL
            UNION ALL
            SELECT SUM(NetAmount) AS NetAmount FROM tbl_customer_invoice_2025 
            WHERE FrId = '$frid' AND InvoiceDate BETWEEN '$fromdate' AND '$todate' $payTypeSQL
        ) AS a
    ";

    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    return $row['NetAmount'] ?? 0;
}
?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Franchise Sale Report
  
</h4>

<div class="card" style="padding: 10px;">
     <ul class="nav nav-tabs" id="reportTab" role="tablist">
   <!-- <li class="nav-item">
      <a class="nav-link active" id="report-tab" data-toggle="tab" href="#report" role="tab">Report</a>
    </li>-->
    <!--<li class="nav-item">
      <a class="nav-link" id="graph-tab" data-toggle="tab" href="#graph" role="tab">Graph</a>
    </li>-->
  </ul>
  
  <div class="tab-content" id="reportTabContent">
    <!-- Report Tab -->
    <div class="tab-pane fade show active" id="report" role="tabpanel">
        <div id="accordion2">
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
   </div>
   <?php if(isset($_REQUEST['Search'])) {?>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Outlet Name</th>
            <th>Zone</th>
            <th>Sub Zone</th>
            <th>Franchise</th>
            <th>Total Sales (₹)</th>
            <th>Discount (₹)</th>
            <th>Invoices</th>
            <th>QSR Sales</th>
            <th>Pack Food Sales</th>
            <th>Cross Sales</th>
            <th>Cash (₹)</th>
            <th>UPI/Online (₹)</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $today = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd   = date('Y-m-t');

/** ---------- DEFAULT FILTERS ---------- */
$dateFilter     = " AND ci.InvoiceDate='$today' ";
$prodDateFilter = " AND tc.CreatedDate='$today' ";
$extraJoin      = " INNER JOIN tbl_users tu ON ci.FrId = tu.id ";
$extraJoin2     = " INNER JOIN tbl_users tu ON tc.FrId = tu.id ";
$extraFilter    = "";
$extraFilter2   = "";

/** ---------- WHEN SEARCH CLICKED ---------- */
if (isset($_REQUEST['Search'])) {
    $reportType = $_REQUEST['calendar'];

    if ($reportType == 'yesterday') {
        $yesterday = date('Y-m-d', strtotime("-1 day"));
        $dateFilter     = " AND ci.InvoiceDate='$yesterday' ";
        $prodDateFilter = " AND tc.CreatedDate='$yesterday' ";
    }
    elseif ($reportType == 'week') {
        $weekStart      = date('Y-m-d', strtotime('monday this week'));
        $dateFilter     = " AND ci.InvoiceDate BETWEEN '$weekStart' AND '$today' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$weekStart' AND '$today' ";
    }
    elseif ($reportType == 'month') {
        $dateFilter     = " AND ci.InvoiceDate BETWEEN '$monthStart' AND '$monthEnd' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
    }
    elseif ($reportType == 'custom' && !empty($_REQUEST['FromDate']) && !empty($_REQUEST['ToDate'])) {
        $from           = $_REQUEST['FromDate'];
        $to             = $_REQUEST['ToDate'];
        $dateFilter     = " AND ci.InvoiceDate BETWEEN '$from' AND '$to' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$from' AND '$to' ";
    }

    // Zone / SubZone / Franchise filters
    if ($_REQUEST['ZoneId'] != "all") {
        $zoneId = $_REQUEST['ZoneId'];
        $extraFilter  .= " AND tu.ZoneId='$zoneId' ";
        $extraFilter2 .= " AND tu.ZoneId='$zoneId' ";
    }
    if ($_REQUEST['SubZoneId'] != "all") {
        $subZoneId = $_REQUEST['SubZoneId'];
        $extraFilter  .= " AND tu.SubZoneId='$subZoneId' ";
        $extraFilter2 .= " AND tu.SubZoneId='$subZoneId' ";
    }
    if ($_REQUEST['FrId'] != "all") {
        $frId = $_REQUEST['FrId'];
        $extraFilter  .= " AND ci.FrId='$frId' ";
        $extraFilter2 .= " AND tc.FrId='$frId' ";
    }
}


    $sqlTable = "
    SELECT 
        tu.ShopName,
        (SELECT Name FROM tbl_zone z WHERE z.id=tu.ZoneId) AS ZoneName,
        (SELECT Name FROM tbl_sub_zone sz WHERE sz.id=tu.SubZoneId) AS SubZoneName,
        tu.id AS FrId,
        COALESCE(SUM(ci.NetAmount),0) AS Sales,
        COALESCE(SUM(ci.Discount),0) AS Discount,
        COUNT(ci.Unqid) AS Invoices,

        -- QSR Sales
        (
            SELECT COALESCE(SUM(tc.Qty),0)
            FROM tbl_customer_invoice_details_2025 tc
            INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
            INNER JOIN tbl_users tu2 ON tc.FrId = tu2.id
            WHERE tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1 
              AND tc.FrId=tu.id $prodDateFilter $extraFilter2
        ) AS QsrSales,

        -- Pack Food Sales
        (
            SELECT COALESCE(SUM(tc.Qty),0)
            FROM tbl_customer_invoice_details_2025 tc
            INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
            INNER JOIN tbl_users tu3 ON tc.FrId = tu3.id
            WHERE tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1 
              AND tc.FrId=tu.id $prodDateFilter $extraFilter2
        ) AS PackSales,

        -- Cross Sales
        (
            SELECT COALESCE(SUM(tc.Qty),0)
            FROM tbl_customer_invoice_details_2025 tc
            INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
            INNER JOIN tbl_users tu4 ON tc.FrId = tu4.id
            WHERE tp.CrossSell=1 
              AND tc.FrId=tu.id $prodDateFilter $extraFilter2
        ) AS CrossSales,

        -- Cash Sales
        (
            SELECT COALESCE(SUM(NetAmount),0)
            FROM (
                SELECT FrId,NetAmount,PayType,InvoiceDate FROM tbl_customer_invoice
                UNION ALL
                SELECT FrId,NetAmount,PayType,InvoiceDate FROM tbl_customer_invoice_2025
            ) sub
            INNER JOIN tbl_users tu5 ON sub.FrId = tu5.id
            WHERE sub.FrId=tu.id AND sub.PayType='Cash' $dateFilter $extraFilter
        ) AS CashSales,

        -- UPI/Online Sales
        (
            SELECT COALESCE(SUM(NetAmount),0)
            FROM (
                SELECT FrId,NetAmount,PayType,InvoiceDate FROM tbl_customer_invoice
                UNION ALL
                SELECT FrId,NetAmount,PayType,InvoiceDate FROM tbl_customer_invoice_2025
            ) sub
            INNER JOIN tbl_users tu6 ON sub.FrId = tu6.id
            WHERE sub.FrId=tu.id 
              AND sub.PayType IN ('Online','UPI','Paytm','Phone Pay','Website online') 
              $dateFilter $extraFilter
        ) AS UpiSales

    FROM (
        SELECT FrId, NetAmount, Discount, Unqid, InvoiceDate 
        FROM tbl_customer_invoice
        UNION ALL
        SELECT FrId, NetAmount, Discount, Unqid, InvoiceDate 
        FROM tbl_customer_invoice_2025
    ) ci
    INNER JOIN tbl_users tu ON ci.FrId = tu.id
    WHERE 1=1 $dateFilter $extraFilter
    GROUP BY tu.id
    ORDER BY Sales DESC
";


    $rows = getList($sqlTable);
    if ($rows) {
        foreach ($rows as $r) {
            echo "<tr>
                <td>{$r['ShopName']}</td>
                <td>{$r['ZoneName']}</td>
                <td>{$r['SubZoneName']}</td>
                <td>{$r['FrId']}</td>
                <td>".number_format($r['Sales'],2)."</td>
                <td>".number_format($r['Discount'],2)."</td>
                <td>{$r['Invoices']}</td>
                <td>{$r['QsrSales']}</td>
                <td>{$r['PackSales']}</td>
                <td>{$r['CrossSales']}</td>
                <td>".number_format($r['CashSales'],2)."</td>
                <td>".number_format($r['UpiSales'],2)."</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
    }
    ?>
    </tbody>
</table>
</div>

<?php } ?>
    </div>

    <!-- Graph Tab -->
 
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
    function showdate(val){
        if(val == 'custom'){
            $('.customfmdt').show();
            $('.customtodt').show();
        }
        else{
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
                filename: 'franchise_sale_report',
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

                    // update titles for Franchise Sale Report
                    var title1    = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2    = AddRow(2, [{ cell: 'A', text: 'Franchise Sale Report' }]);
                    var period    = AddRow(3, [{ cell: 'A', text: '<?php echo $period; ?>' }]);
                    var generated = AddRow(4, [{ cell: 'A', text: '<?php echo $generated; ?>' }]);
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
