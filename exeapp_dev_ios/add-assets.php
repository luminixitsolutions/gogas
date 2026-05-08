<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Assets";
$UserId = (int) $_SESSION['User']['id'];

$products = [];
$sql = "SELECT p.id, p.product_name, p.product_code, p.unit_price, c.name AS category_name
        FROM tbl_assets_product_category_wise p
        LEFT JOIN tbl_asset_category c ON c.id = p.category_id
        WHERE p.status = 1
        ORDER BY c.name ASC, p.product_name ASC";
$res = @$conn->query($sql);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
}

if (isset($_POST['submit'])) {
    $product_id = (int) ($_POST['product_id'] ?? 0);
    $qty = (int) ($_POST['qty'] ?? 0);
    $PurchaseDate = $conn->real_escape_string(trim($_POST['PurchaseDate'] ?? ''));
    $remark = $conn->real_escape_string(trim($_POST['remark'] ?? ''));

    if ($product_id > 0 && $qty > 0 && $PurchaseDate !== '') {
        $pq = $conn->query("SELECT p.* FROM tbl_assets_product_category_wise p WHERE p.id='$product_id' AND p.status=1 LIMIT 1");
        $prod = $pq ? $pq->fetch_assoc() : null;
        if ($prod) {
            $ProductName = $conn->real_escape_string($prod['product_name']);
            $unit = (float) $prod['unit_price'];
            $Price = $unit * $qty;
            $Phone = '';
            $EmailId = '';
            $Gst = 'No';
            $ShopName = 'Qty: ' . $qty;
            $Address = $remark !== '' ? $remark : '-';
            $Photo = '';
            $WarrantyDate = '';
            $OtherName = '';
            $CreatedDate = date('Y-m-d');

            $approvalCols = '';
            $chk = @$conn->query("SHOW COLUMNS FROM tbl_assets LIKE 'state_head_status'");
            if ($chk && $chk->num_rows > 0) {
                $approvalCols = ",state_head_status='0',finance_status='0'";
            }

            $sql73 = "INSERT INTO tbl_assets SET UserId='$UserId',ProductName='$ProductName',Phone='$Phone',EmailId='$EmailId',Price='$Price',Gst='$Gst',ShopName='$ShopName',Address='$Address',PurchaseDate='$PurchaseDate',CreatedDate='$CreatedDate',Photo='$Photo',CreatedBy='$UserId',WarrantyDate='$WarrantyDate',OtherName='$OtherName'" . $approvalCols;
            $conn->query($sql73);
            ?>
 <script type="text/javascript">
        setTimeout(function () {
swal({
  title: "Success",
  text: "New Asset Created Successfully!",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-assets.php";
  }
}); });</script>
<?php
        }
    }
}
?>
<!doctype html>
<html lang="en" class="h-100">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">
                <div class="card mb-4">

                       <form id="validation-form" method="post" autocomplete="off">

                    <div class="card-body">
                         <div id="alert_message"></div>
                          <div class="form-row">

                                <div class="form-group col-md-12">
<label class="form-label">Product <span class="text-danger">*</span></label>
  <select class="form-control" id="product_id" name="product_id" required>
      <option value="" selected disabled>Select Product</option>
     <?php foreach ($products as $p) {
         $label = trim(($p['category_name'] ?? '') . ' — ' . ($p['product_name'] ?? ''));
         if (($p['product_code'] ?? '') !== '') {
             $label .= ' (' . $p['product_code'] . ')';
         }
         ?>
    <option value="<?php echo (int) $p['id']; ?>"><?php echo htmlspecialchars($label); ?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Quantity <span class="text-danger">*</span></label>
<input type="number" name="qty" id="qty" class="form-control" min="1" value="1" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Date <span class="text-danger">*</span></label>
<input type="date" name="PurchaseDate" id="PurchaseDate" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Remark</label>
<textarea name="remark" id="remark" class="form-control" rows="3" placeholder="Optional"></textarea>
<div class="clearfix"></div>
</div>

                                        </div>

                    </div>

                    <div class="card-footer">
                        <button class="btn btn-block btn-default rounded" type="submit" name="submit">Submit</button>
                    </div>
                </form>
                </div>

            </div>


        </div>
    </main>

    <!-- footer-->


 <!-- Required jquery and libraries -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>


    <!-- page level custom script -->
    <script src="js/app.js"></script>

</body>

</html>
