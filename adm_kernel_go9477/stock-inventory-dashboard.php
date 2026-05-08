<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "Inventory";
$Page = "Stock & Inventory Dashboard";

$user_id = $_SESSION['Admin']['id'];
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);
$Roll = $row77['Roll'];
$UserCat = $row77['CatId'];
$Options = explode(',', $row77['Options']);

// ---------- DATE FILTER ----------
$dateFilter = "";
$godownDateFilter = "";
$transferDateFilter = "";

if (isset($_POST['calendar'])) {
    if ($_POST['calendar'] == "Today") {
        // Up to today
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only today
        $transferDateFilter = " AND DATE(StockDate) = CURDATE() ";
    }
    elseif ($_POST['calendar'] == "yesterday") {
        // Up to yesterday
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() - INTERVAL 1 DAY ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() - INTERVAL 1 DAY ";
        // Transfer only yesterday
        $transferDateFilter = " AND DATE(StockDate) = CURDATE() - INTERVAL 1 DAY ";
    }
    elseif ($_POST['calendar'] == "week") {
        // Up to today (week cumulative)
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only current week
        $transferDateFilter = " AND YEARWEEK(StockDate,1) = YEARWEEK(CURDATE(),1) ";
    }
    elseif ($_POST['calendar'] == "month") {
        // Up to today (month cumulative)
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only current month
        $transferDateFilter = " AND DATE_FORMAT(StockDate,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m') ";
    }
    elseif ($_POST['calendar'] == "custom") {
        if (!empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
            $from = $_POST['FromDate'];
            $to   = $_POST['ToDate'];
            // Up to custom end date
            $dateFilter       = " AND DATE(p.CreatedDate) <= '$to' ";
            $godownDateFilter = " AND DATE(g.StockDate) <= '$to' ";
            // Transfer only between custom range
            $transferDateFilter = " AND DATE(StockDate) BETWEEN '$from' AND '$to' ";
        }
    }
}




// ---------- STOCK QUERIES ----------
$filterApplied = (
    (isset($_POST['ZoneId']) && $_POST['ZoneId'] != "all") || 
    (isset($_POST['SubZoneId']) && $_POST['SubZoneId'] != "all") || 
    (isset($_POST['FrId']) && $_POST['FrId'] != "all") || 
    (isset($_POST['GodownId']) && $_POST['GodownId'] != "all")
);

if ($filterApplied) {
    // Use franchise products table with joins
    $join = " INNER JOIN tbl_users u ON u.id = p.CreatedBy WHERE p.Status=1 AND p.checkstatus=1";

    if ($_POST['ZoneId'] != "all") {
        $zoneId = $_POST['ZoneId'];
        $join .= " AND u.ZoneId='$zoneId' ";
    }
    if ($_POST['SubZoneId'] != "all") {
        $subZoneId = $_POST['SubZoneId'];
        $join .= " AND u.SubZoneId='$subZoneId' ";
    }
    if ($_POST['FrId'] != "all") {
        $frId = $_POST['FrId'];
        $join .= " AND p.CreatedBy='$frId' ";
    }
    if ($_POST['GodownId'] != "all") {
        $godownId = $_POST['GodownId'];
        $join .= " AND u.id='$godownId' ";
        $godownFilter = " AND GodownId='$godownId' ";
    } else {
        $godownFilter = "";
    }

    $totalProducts = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join $dateFilter")['c'];
    $mrpProducts     = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=1")['c'];
    $makingProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=2")['c'];
    $godownProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=3")['c'];
    $rawProd         = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=1")['c'];
    $crossSaleProd   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.CrossSell=1")['c'];

   $totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) -
        COALESCE(SUM(CASE WHEN g.Status='Dr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 IN (3)
")['qty'];

/*$totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 = 3
")['qty'];
*/


    // Transfer stock Godown → Franchise from same table
    $transferStock = getRecord("
    SELECT COALESCE(SUM(TotQty),0) AS qty 
    FROM tbl_transfer_godown_raw_prod_stock_2025 
    WHERE 1=1 $godownFilter $transferDateFilter
")['qty'];
    
    $availableStock   = getRecord("SELECT COALESCE(SUM(p.StockQty),0) AS qty FROM tbl_cust_products_2025 p $join")['qty'];
    $outOfStock       = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND (p.StockQty=0 OR p.StockQty IS NULL)")['c'];

} else {
    // Default on page load → Master table
    $totalProducts   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE Status=1")['c'];
    $mrpProducts     = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=1 AND Status=1")['c'];
    $makingProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=2 AND Status=1")['c'];
    $godownProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=3 AND Status=1")['c'];
    $rawProd         = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=1 AND Status=1")['c'];
    $crossSaleProd   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND CrossSell=1 AND Status=1")['c'];

     // Godown stock (all godowns)
 $totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) -
        COALESCE(SUM(CASE WHEN g.Status='Dr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 IN (3)
")['qty'];

/*$totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 = 3
")['qty'];*/

    // Transfer stock Godown → Franchise
   $transferStock = getRecord("
    SELECT COALESCE(SUM(TotQty),0) AS qty 
    FROM tbl_transfer_godown_raw_prod_stock_2025 
    WHERE 1=1 $godownFilter $transferDateFilter
")['qty'];
    
    $availableStock   = getRecord("SELECT COALESCE(SUM(StockQty),0) AS qty FROM tbl_cust_products2 WHERE Status=1")['qty'];
    $outOfStock       = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE Status=1 AND (StockQty=0 OR StockQty IS NULL)")['c'];
}


?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - Stock & Inventory Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
     <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            text-align: center;
            margin-bottom: 25px;
        }
        .dashboard-title {
            font-size: 15px;
            font-weight: 600;
            color: #555;
        }
        .dashboard-value {
            font-size: 24px;
            font-weight: bold;
            margin-top: 10px;
        }
        .page-title {
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 24px;
            color: #222;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        table th {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">

        <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

        <div class="layout-container">
            <div class="layout-content">
                <div class="container-fluid flex-grow-1 container-p-y">
<br>
                    <h4 class="page-title">Stock & Inventory Dashboard</h4>

                   <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">
    <div class="form-group col-md-2">
        <label class="form-label">Zone </label>
        <select class="form-control" id="ZoneId" name="ZoneId">
            <option value="all">All</option>
            <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_POST["ZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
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
            <option value="<?php echo $result['id'];?>" <?php if($_POST["SubZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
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
            <option value="<?php echo $result['id'];?>" <?php if($_POST["FrId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['ShopName'];?></option>
            <?php } ?>
        </select>
    </div>  
    
    <div class="form-group col-md-4">
<label class="form-label"> Godown <span class="text-danger">*</span></label>
 <select class="select2-demo form-control" name="GodownId" id="GodownId" required>

<option selected="" value="all">All</option>
<?php 
  $sql12 = "SELECT * FROM tbl_users_bill WHERE Roll=93";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($_REQUEST["GodownId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['Fname']; ?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>

    <div class="form-group col-lg-2">
        <label class="form-label">Select Report</label>
        <select class="form-control" id="ReportType" name="calendar" onchange="showdate(this.value)">
            <option value="Today" <?php if ($_POST['calendar'] == 'Today') { ?> selected <?php } ?>>Today</option>
            <option value="yesterday" <?php if ($_POST['calendar'] == 'yesterday') { ?> selected <?php } ?>>Yesterday</option>
            <option value="week" <?php if ($_POST['calendar'] == 'week') { ?> selected <?php } ?>>This Week</option>
            <option value="month" <?php if ($_POST['calendar'] == 'month') { ?> selected <?php } ?>>This Month</option>
            <option value="custom" <?php if ($_POST['calendar'] == 'custom') { ?> selected <?php } ?>>Custom</option>
        </select>
    </div>

    <div class="form-group col-md-2 customfmdt" <?php if ($_POST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">From Date </label>
        <input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
    </div>
    <div class="form-group col-md-2 customtodt" <?php if ($_POST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">To Date</label>
        <input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
    </div>

    <input type="hidden" name="Search" value="Search">
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
    </div>
    <?php if(isset($_POST['Search'])) {?>
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" title="Clear Filter">X</a>
    </div>
    <?php } ?>
</div>
</form><br>
                    <!-- Stock Dashboard Summary -->
 <div class="row">
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-primary">inventory_2</span>
                                <div class="dashboard-title">Total Products</div>
                                <div class="dashboard-value text-primary"><?= $totalProducts; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-success">sell</span>
                                <div class="dashboard-title">MRP Products</div>
                                <div class="dashboard-value text-success"><?= $mrpProducts; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-info">engineering</span>
                                <div class="dashboard-title">Making Products</div>
                                <div class="dashboard-value text-info"><?= $makingProd; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-warning">warehouse</span>
                                <div class="dashboard-title">Godown</div>
                                <div class="dashboard-value text-warning"><?= $godownProd; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-secondary">category</span>
                                <div class="dashboard-title">Raw Products</div>
                                <div class="dashboard-value text-secondary"><?= $rawProd; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-danger">swap_horiz</span>
                                <div class="dashboard-title">Cross Sale Products</div>
                                <div class="dashboard-value text-danger"><?= $crossSaleProd; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-primary">inventory</span>
                                <div class="dashboard-title">Total Product Stock in Godown</div>
                                <div class="dashboard-value text-primary">Qty : <?= $totalGodownStock; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-success">local_shipping</span>
                                <div class="dashboard-title">Transfer Stock Godown → Franchise</div>
                                <div class="dashboard-value text-success"><?= $transferStock; ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-info">check_circle</span>
                                <div class="dashboard-title">Available Stock</div>
                                <div class="dashboard-value text-info"><?= $totalGodownStock-$transferStock; ?></div>
                            </div>
                        </div>

                        <!--<div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <span class="material-icons text-danger">error_outline</span>
                                <div class="dashboard-title">Out Of Stock</div>
                                <div class="dashboard-value text-danger"><?= $outOfStock; ?></div>
                            </div>
                        </div>-->
                    </div>


                   


                </div>
                <?php include_once 'footer.php'; ?>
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
        }
        else{
            $('.customfmdt').hide();
            $('.customtodt').hide();
            $('#FromDate').val('');
            $('#ToDate').val('');
        }
    }
</script>

</body>
</html>
