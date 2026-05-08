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
<h4 class="font-weight-bold py-3 mb-0">Stock Available Report
    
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
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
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
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
        <th>Sr No</th>
        <th>Date</th>
        <th>Outlet Location</th>
        <th>Product Category</th>
        <th>Product Name</th>
        <th>Qty</th>
        <th>Purchase Price</th>
        <th>Amount</th>
    </tr>
        </thead>
        <tbody>
<?php 
$i = 1;
$sql = "SELECT 
    DATE_FORMAT(tc.StockDate, '%d/%m/%Y') AS StockDate,
    tu.ShopName,
    CASE 
        WHEN tc.ProdType = 1 THEN tp.ProductName
        ELSE tp2.ProductName
    END AS ProductName,
    CASE 
        WHEN tc.ProdType = 1 THEN tc2.Name
        ELSE tc3.Name
    END AS CategoryName,
    CASE 
        WHEN tc.ProdType = 1 THEN tc.Qty2
        ELSE tc.Qty
    END AS Qty,
    CASE 
        WHEN tc.ProdType = 1 THEN tc.Unit2
        ELSE tp2.Unit
    END AS Unit,
    tc.PurchasePrice,
    (CASE 
        WHEN tc.ProdType = 1 THEN (tc.Qty2 * tc.PurchasePrice)
        ELSE (tc.Qty * tc.PurchasePrice)
    END) AS Amount
FROM tbl_mrp_available_stock tc
INNER JOIN tbl_users tu ON tu.id = tc.FrId 
LEFT JOIN tbl_cust_products2 tp ON tp.id = tc.ProdId 
LEFT JOIN tbl_cust_products_2025 tp2 ON tp2.id = tc.ProdId 
LEFT JOIN tbl_cust_category_2025 tc2 ON tc2.id = tp.CatId 
LEFT JOIN tbl_cust_category_2025 tc3 ON tc3.id = tp2.CatId 
WHERE FrId!='8757'";

// Filters
if ($_POST['FromDate']) {
    $FromDate = $_POST['FromDate'];
    $sql .= " AND tc.StockDate >= '$FromDate'";
}
if ($_POST['ToDate']) {
    $ToDate = $_POST['ToDate'];
    $sql .= " AND tc.StockDate <= '$ToDate'";
}
if($_POST['UserId']){
    $UserId = $_POST['UserId'];
    if($UserId != 'all'){
        $sql.= " AND tc.FrId='$UserId'";
    }
}
if($_POST['ZoneId']){
    $ZoneId = $_POST['ZoneId'];
    if($ZoneId != 'all'){
        $sql.= " AND tu.ZoneId='$ZoneId'";
    }
}

$sql.= " ORDER BY tc.CreatedDate DESC";
$res = $conn->query($sql);

while($row = $res->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['StockDate']; ?></td>
        <td><?php echo $row['ShopName']; ?></td>
        <td><?php echo $row['CategoryName']; ?></td>
        <td><?php echo $row['ProductName']; ?></td>
        <td><?php echo $row['Qty'] . ' ' . $row['Unit']; ?></td>
        <td><?php echo number_format($row['PurchasePrice'], 2); ?></td>
        <td><?php echo number_format($row['Amount'], 2); ?></td>
    </tr>
<?php $i++; } ?>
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
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,   // remove default auto-title
                filename: 'stock_available_report',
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

                    // Custom headings
                    var title1    = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2    = AddRow(2, [{ cell: 'A', text: 'Stock Available Report' }]);
                    var zone      = AddRow(3, [{ cell: 'A', text: 'Zone: <?php echo ($_POST["ZoneId"]=="all" ? "All" : $_POST["ZoneId"]); ?>' }]);
                    var franchise = AddRow(4, [{ cell: 'A', text: 'Franchise: <?php echo ($_POST["UserId"]=="all" ? "All" : $_POST["UserId"]); ?>' }]);
                    var period    = AddRow(5, [{ cell: 'A', text: 'Period: <?php echo $_POST["FromDate"] ?? ""; ?> to <?php echo $_POST["ToDate"] ?? ""; ?>' }]);
                    var generated = AddRow(6, [{ cell: 'A', text: 'Generated on: <?php echo date("d/m/Y h:i A"); ?>' }]);
                    var blankRow  = AddRow(7, [{ cell: 'A', text: '' }]); // ✅ blank row

                    // Prepend our rows
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + zone + franchise + period + generated + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});
</script>

</body>
</html>
