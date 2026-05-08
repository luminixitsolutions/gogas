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
<h4 class="font-weight-bold py-3 mb-0">Daily Wise Sale Report
    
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
             <th>Outlet Id</th>
            <th>Outlet Name</th>
            <th>Model Type</th>
            <th>Zone</th>
            <th>Sub Zone</th>
            <th>BDM</th>
            <th>Date</th>
            <th>Amount</th>
            <th>No Of Invoice</th>
            <th>PMSD Invoice</th>
            <th>PMSD Amount</th>
            <th>Cash</th>
            <th>Cash Invoice</th>
            <th>UPI</th>
            <th>UPI Invoices</th>
            <th>Swiggy</th>
            <th>Swiggy Invoices</th>
            <th>Zomato</th>
            <th>Zomato Invoices</th>
            <th>Credit</th>
            <th>Credit Invoices</th>
            <th>QSR Kitchen sale</th>
            <th>Pack food sales</th>
            <th>Cross Sales</th>
            <th>Total Discount</th>
        </tr>
    </thead>
    <tbody>
<?php 
$i=1;

// Base SQL with filters
$where = " WHERE Roll=5 AND Status=1 AND ShopName!='' AND id!=8757 ";

// Zone filter
if (!empty($_POST['ZoneId']) && $_POST['ZoneId'] != 'all') {
    $zoneId = mysqli_real_escape_string($conn, $_POST['ZoneId']);
    $where .= " AND ZoneId = '$zoneId' ";
}

// Franchise filter
if (!empty($_POST['UserId']) && $_POST['UserId'] != 'all') {
    $userId = mysqli_real_escape_string($conn, $_POST['UserId']);
    $where .= " AND id = '$userId' ";
}

$sql = "SELECT id,ShopName,ZoneId,SubZoneId,OwnFranchise,UnderByBdm,CustomerId FROM tbl_users $where";
$row = getList($sql);

$from = mysqli_real_escape_string($conn, $_REQUEST['FromDate']);
$to   = mysqli_real_escape_string($conn, $_REQUEST['ToDate']);

foreach($row as $result){
    $row2  = getRecord("SELECT Name FROM tbl_zone WHERE id='".$result['ZoneId']."'");
    $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='".$result['SubZoneId']."'");
    $row22 = getRecord("SELECT Fname FROM tbl_users WHERE id='".$result['UnderByBdm']."'");

    // 🔹 Fetch invoices date-wise
    $sqlInv = "
       SELECT 
          DATE(InvoiceDate) as InvDate,
          SUM(NetAmount) as totalAmount,
          COUNT(*) as totalInvoices,
          SUM(CASE WHEN PayType='Cash' THEN NetAmount ELSE 0 END) as totalCash,
          SUM(CASE WHEN PayType='Cash' THEN 1 ELSE 0 END) as cashInvoices,
          SUM(CASE WHEN PayType IN ('UPI','Other UPI','Paytm','Phone Pay') THEN NetAmount ELSE 0 END) as totalUPI,
          SUM(CASE WHEN PayType IN ('UPI','Other UPI','Paytm','Phone Pay') THEN 1 ELSE 0 END) as upiInvoices,
          SUM(CASE WHEN PayType='Swiggy' THEN NetAmount ELSE 0 END) as totalSwiggy,
          SUM(CASE WHEN PayType='Swiggy' THEN 1 ELSE 0 END) as swiggyInvoices,
          SUM(CASE WHEN PayType='Zomato' THEN NetAmount ELSE 0 END) as totalZomato,
          SUM(CASE WHEN PayType='Zomato' THEN 1 ELSE 0 END) as zomatoInvoices,
          SUM(CASE WHEN PayType='Borrowing' THEN NetAmount ELSE 0 END) as totalCredit,
          SUM(CASE WHEN PayType='Borrowing' THEN 1 ELSE 0 END) as creditInvoices,
          SUM(Discount) as totalDiscount
       FROM tbl_customer_invoice_2025
       WHERE FrId='".$result['id']."' 
       AND DATE(InvoiceDate) BETWEEN '$from' AND '$to' 
       GROUP BY DATE(InvoiceDate)
       ORDER BY DATE(InvoiceDate)
    ";
    $rowInvs = getList($sqlInv);

    foreach($rowInvs as $rowInv){

        $invDate = $rowInv['InvDate'];

        // 🔹 PMSD logic (same day last month)
        $pmsdDate = date("Y-m-d", strtotime("-1 month", strtotime($invDate)));
        $sqlPMSD = "
           SELECT 
              COUNT(*) as PMSDInvoices,
              SUM(NetAmount) as PMSDAmount
           FROM tbl_customer_invoice_2025
           WHERE FrId='".$result['id']."' 
           AND DATE(InvoiceDate)='$pmsdDate'
        ";
        $rowPMSD = getRecord($sqlPMSD);

        // 🔹 Product sales breakdown (QSR / Pack / Cross)
        $sqlDatewise = "
            SELECT 
                IFNULL(SUM(CASE WHEN tp.ProdType2 = 2 AND tp.ProdType = 0 AND tp.CrossSell != 1 THEN tc.Total END),0) AS QSR_Kitchen_Sale,
                IFNULL(SUM(CASE WHEN tp.ProdType2 = 2 AND tp.ProdType = 0 AND tp.CrossSell != 1 THEN tc.Qty END),0) AS QSR_Kitchen_Qty,

                IFNULL(SUM(CASE WHEN tp.ProdType2 = 1 AND tp.ProdType = 0 AND tp.CrossSell != 1 THEN tc.Total END),0) AS Pack_Food_Sale,
                IFNULL(SUM(CASE WHEN tp.ProdType2 = 1 AND tp.ProdType = 0 AND tp.CrossSell != 1 THEN tc.Qty END),0) AS Pack_Food_Qty,

                IFNULL(SUM(CASE WHEN tp.CrossSell = 1 AND tp.ProdType = 0 THEN tc.Total END),0) AS Cross_Sale,
                IFNULL(SUM(CASE WHEN tp.CrossSell = 1 AND tp.ProdType = 0 THEN tc.Qty END),0) AS Cross_Qty
            FROM tbl_customer_invoice_details_2025 tc
            INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
            WHERE tc.FrId = '".$result['id']."' 
            AND DATE(tc.CreatedDate) = '$invDate'
        ";
        $rows = getRecord($sqlDatewise);
?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $result['CustomerId']; ?></td>
    <td><?php echo $result['ShopName']; ?></td>
    <td class="text-center"><?php echo franchiseBadge($result['OwnFranchise']); ?></td>
    <td><?php echo htmlspecialchars($row2['Name'] ?? '-'); ?></td>
    <td><?php echo htmlspecialchars($row21['Name'] ?? '-'); ?></td>
    <td><?php echo htmlspecialchars($row22['Fname'] ?? '-'); ?></td>
    <td><?php echo date("d/m/Y", strtotime($invDate)); ?></td>
    <td><?php echo number_format($rowInv['totalAmount'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['totalInvoices'] ?? 0; ?></td>
    <td><?php echo $rowPMSD['PMSDInvoices'] ?? 0; ?></td>
    <td><?php echo number_format($rowPMSD['PMSDAmount'] ?? 0, 2); ?></td>
    <td><?php echo number_format($rowInv['totalCash'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['cashInvoices'] ?? 0; ?></td>
    <td><?php echo number_format($rowInv['totalUPI'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['upiInvoices'] ?? 0; ?></td>
    <td><?php echo number_format($rowInv['totalSwiggy'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['swiggyInvoices'] ?? 0; ?></td>
    <td><?php echo number_format($rowInv['totalZomato'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['zomatoInvoices'] ?? 0; ?></td>
    <td><?php echo number_format($rowInv['totalCredit'] ?? 0, 2); ?></td>
    <td><?php echo $rowInv['creditInvoices'] ?? 0; ?></td>

    <td title="Qty: <?php echo $rows['QSR_Kitchen_Qty']; ?>">
        <?php echo number_format($rows['QSR_Kitchen_Sale'] ?? 0, 2); ?>
    </td>
    <td title="Qty: <?php echo $rows['Pack_Food_Qty']; ?>">
        <?php echo number_format($rows['Pack_Food_Sale'] ?? 0, 2); ?>
    </td>
    <td title="Qty: <?php echo $rows['Cross_Qty']; ?>">
        <?php echo number_format($rows['Cross_Sale'] ?? 0, 2); ?>
    </td>

    <td><?php echo number_format($rowInv['totalDiscount'] ?? 0, 2); ?></td>
</tr>
<?php 
    } // end foreach $rowInvs
} // end foreach $row
?>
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
                filename: 'daily_wise_sale_report',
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
                    var title2    = AddRow(2, [{ cell: 'A', text: 'Daily Wise Sale Report' }]);
                    var zone      = AddRow(3, [{ cell: 'A', text: 'Zone: <?php echo ($_POST["ZoneId"]=="all" ? "All" : $_POST["ZoneId"]); ?>' }]);
                    var franchise = AddRow(4, [{ cell: 'A', text: 'Franchise: <?php echo ($_POST["UserId"]=="all" ? "All" : $_POST["UserId"]); ?>' }]);
                    var period    = AddRow(5, [{ cell: 'A', text: 'Date: <?php echo !empty($_POST["FromDate"]) ? date("d/m/Y", strtotime($_POST["FromDate"])) : ""; ?>' }]);
                    var generated = AddRow(6, [{ cell: 'A', text: 'Generated on: <?php echo date("d/m/Y h:i A"); ?>' }]);
                    var blankRow  = AddRow(7, [{ cell: 'A', text: '' }]);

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
