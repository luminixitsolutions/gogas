<?php 
session_start();
include_once '../config.php';
include_once '../auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?></title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
<link rel="stylesheet" href="../assets/fonts/fontawesome.css">
<link rel="stylesheet" href="../assets/fonts/ionicons.css">
<link rel="stylesheet" href="../assets/fonts/linearicons.css">
<link rel="stylesheet" href="../assets/fonts/open-iconic.css">
<link rel="stylesheet" href="../assets/fonts/pe-icon-7-stroke.css">
<link rel="stylesheet" href="../assets/fonts/feather.css">
<link rel="stylesheet" href="../assets/css/bootstrap-material.css">
<link rel="stylesheet" href="../assets/css/shreerang-material.css">
<link rel="stylesheet" href="../assets/css/uikit.css">
<link rel="stylesheet" href="../assets/libs/datatables/datatables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="../assets/libs/select2/select2.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-select/bootstrap-select.css">
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php //include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Total Product List
</h4>

<div class="card" style="padding: 10px;">
    <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

  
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
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Product Type <span class="text-danger">*</span></label>
                                            <select class="form-control" name="ProdType2" id="ProdType2">
                                                <option selected="" value="all">All</option>
                                               
                                                <option <?php if($_REQUEST['ProdType2']==1){ ?> selected <?php } ?>
                                                    value="1">MRP</option>
                                                <option <?php if($_REQUEST['ProdType2']==2){ ?> selected <?php } ?>
                                                    value="2">Making</option>
                                                <option <?php if($_REQUEST['ProdType2']==4){ ?> selected <?php } ?>
                                                    value="4">Raw</option>
                                                <option <?php if($_REQUEST['ProdType2']==3){ ?> selected <?php } ?>
                                                    value="3">Other</option>
                                               
                                            </select>
                                        </div>
                                        
                                      

<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top:30px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_REQUEST['Search'])) {?>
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
             <th>Id</th>
                <th>Product name</th>
                <!-- <th>Sell Qty</th>-->
                <th>Barcode No</th>
                <th>Category</th>
                <th>Sub Category</th>
             <th>Product Type</th>
            <th>Purchase Price</th>
             <th>Total Price</th>
             <th>Discount %</th>
             <th>Discount Amt</th>
                   <th>Sell Price</th>

                <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $today = date('Y-m-d');

        // Base SQL
        $sql = "SELECT p.*,c.Name As Category,cs.Name As SubCatName FROM tbl_cust_products2 p 
                    LEFT JOIN tbl_cust_category_2025 c ON c.id=p.CatId 
                    LEFT JOIN tbl_cust_sub_category_2025 cs ON cs.id=p.SubCatId WHERE p.Status=1 AND p.ProdType=0";

        // Filters
        if (!empty($_REQUEST['UserId']) && $_REQUEST['UserId'] != 'all') {
            $sql .= " AND p.CreatedBy = '{$_REQUEST['UserId']}'";
        }

        
        if (!empty($_REQUEST['ProdType2']) && $_REQUEST['ProdType2'] != 'all') {
            $sql .= " AND p.ProdType2 = '{$_REQUEST['ProdType2']}'";
        }
       
        $sql .= " ORDER BY p.id DESC";
        $res = $conn->query($sql);

        while ($row = $res->fetch_assoc()) {
           /*$sql3 = "SELECT SUM(Qty) AS SellQty FROM tbl_customer_invoice_details_2025 WHERE MainProdId='".$row['id']."'";
            $row3 = getRecord($sql3);*/
        ?>

        <tr>
            <!-- Photo -->
           <td><?php echo $row['id'];?></td>
                <td><?php echo $row['ProductName']; ?></td>
                  <!-- <td><?php echo $row3['SellQty'];?></td>-->
              <td><?php echo $row['BarcodeNo']; ?></td>
               
                <td><?php echo $row['Category']; ?></td>
                <td><?php echo $row['SubCatName']; ?></td>
                <td><?php if($row['ProdType2']=='1'){ echo "<span style='color:green;'>MRP Product</span>";} else if($row['ProdType2']=='2'){ echo "<span style='color:red;'>Making Product</span>";} else { echo "<span style='color:orange;'>Other</span>";} ?></td>
                <td class="align-middle"><?php echo number_format($row["PurchasePrice"],2); ?></td>
                 <td class="align-middle"><?php echo number_format($row["SubTotal"],2); ?></td>
               <td class="align-middle"><?php echo number_format($row["DiscPer"],2); ?></td>
                <td class="align-middle"><?php echo number_format($row["Discount"],2); ?></td>
                <td>&#8377;<?php echo number_format($row["MinPrice"],2); ?></td>
                <td><?php if($row['Status']=='1'){ echo "<span style='color:green;'>Publish</span>";} else { echo "<span style='color:red;'>Not Publish</span>";} ?></td>
        </tr>

        <?php } ?>
        
        
       <!-- Raw Products-->
        <?php 
        $today = date('Y-m-d');

        // Base SQL
        $sql = "SELECT p.*,c.Name As Category,cs.Name As SubCatName FROM tbl_cust_products2 p 
                    LEFT JOIN tbl_cust_category_2025 c ON c.id=p.CatId 
                    LEFT JOIN tbl_cust_sub_category_2025 cs ON cs.id=p.SubCatId WHERE p.Status=1 AND p.ProdType=1 AND p.OldNew=1";

        // Filters
        if (!empty($_REQUEST['UserId']) && $_REQUEST['UserId'] != 'all') {
            $sql .= " AND p.CreatedBy = '{$_REQUEST['UserId']}'";
        }

        
        if (!empty($_REQUEST['ProdType2']) && $_REQUEST['ProdType2'] != 'all') {
            $sql .= " AND p.ProdType2 = '{$_REQUEST['ProdType2']}'";
        }
       
        $sql .= " ORDER BY p.id DESC";
        $res = $conn->query($sql);

        while ($row = $res->fetch_assoc()) {
           /*$sql3 = "SELECT SUM(Qty) AS SellQty FROM tbl_customer_invoice_details_2025 WHERE MainProdId='".$row['id']."'";
            $row3 = getRecord($sql3);*/
        ?>

        <tr>
            <!-- Photo -->
           <td><?php echo $row['id'];?></td>
                <td><?php echo $row['ProductName']; ?></td>
                  <!-- <td><?php echo $row3['SellQty'];?></td>-->
              <td><?php echo $row['BarcodeNo']; ?></td>
               
                <td><?php echo $row['Category']; ?></td>
                <td><?php echo $row['SubCatName']; ?></td>
                <td><span style='color:blue;'>RAW Product</span></td>
                <td class="align-middle"><?php echo number_format($row["PurchasePrice"],2); ?></td>
                 <td class="align-middle"><?php echo number_format($row["SubTotal"],2); ?></td>
               <td class="align-middle"><?php echo number_format($row["DiscPer"],2); ?></td>
                <td class="align-middle"><?php echo number_format($row["Discount"],2); ?></td>
                <td>&#8377;<?php echo number_format($row["MinPrice"],2); ?></td>
                <td><?php if($row['Status']=='1'){ echo "<span style='color:green;'>Publish</span>";} else { echo "<span style='color:red;'>Not Publish</span>";} ?></td>
        </tr>

        <?php } ?>
    </tbody>
</table>

</div>
</div>
</div>


<?php include_once '../footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="../assets/js/pace.js"></script>
<script src="../assets/libs/popper/popper.js"></script>
<script src="../assets/js/bootstrap.js"></script>
<script src="../assets/js/sidenav.js"></script>
<script src="../assets/js/layout-helpers.js"></script>
<script src="../assets/js/material-ripple.js"></script>
<script src="../assets/libs/datatables/datatables.js"></script>
<script src="../assets/js/pages/tables_datatables.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="../assets/libs/bootstrap-select/bootstrap-select.js"></script>
<script src="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.js"></script>
<script src="../assets/js/pages/forms_selects.js"></script>
<script src="../assets/libs/select2/select2.js"></script>

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        order: [[2, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null, // disable default title
                filename: 'category_wise_employee_list',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var downrows = 5;

                    // shift existing rows down
                    var clRow = $('row', sheet);
                    clRow.each(function() {
                        var ind = parseInt($(this).attr('r'));
                        $(this).attr("r", ind + downrows);
                    });

                    $('row c', sheet).each(function() {
                        var pre = $(this).attr('r').substring(0, 1);
                        var ind = parseInt($(this).attr('r').substring(1));
                        $(this).attr("r", pre + (ind + downrows));
                    });

                    // helper function to add rows
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // PHP variables or fallback defaults
                    var companyName = '<?php echo isset($companyName) ? $companyName : "Maha Chai Pvt. Ltd."; ?>';
                    var reportTitle = '<?php echo isset($reportTitle) ? $reportTitle : "Category Wise Employee List"; ?>';
                    var period = '<?php echo isset($period) ? $period : "As on " . date("d M Y"); ?>';
                    var generated = '<?php echo isset($generated) ? $generated : "Generated on: " . date("d M Y h:i A"); ?>';

                    // add header rows
                    var title1   = AddRow(1, [{ cell: 'A', text: companyName }]);
                    var title2   = AddRow(2, [{ cell: 'A', text: reportTitle }]);
                    var periodR  = AddRow(3, [{ cell: 'A', text: period }]);
                    var genRow   = AddRow(4, [{ cell: 'A', text: generated }]);
                    var blankRow = AddRow(5, [{ cell: 'A', text: '' }]);

                    // inject new rows at top
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + periodR + genRow + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});

</script>
</body>
</html>
