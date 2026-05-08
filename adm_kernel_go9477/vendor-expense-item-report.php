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
<title>Daily Sale Report - <?php echo $Proj_Title; ?> </title>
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
<h4 class="font-weight-bold py-3 mb-0">Vendor Purhase Item Report
  
</h4>

<div class="card" style="padding: 10px;">
  <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

       
  <div class="form-group col-md-3">
                                                        <label class="form-label"> Franchise<span class="text-danger">*</span></label>
                                                        <select class="select2-demo form-control" name="frid" id="frid" required>
                                                            <option selected value="all">All </option>
                                                            <?php
                                                            $sql1 = "SELECT * FROM tbl_users_bill WHERE Roll=5";
                                                            $row1 = getList($sql1);
                                                            foreach ($row1 as $result) {

                                                            ?>
                                                                <option <?php if ($_POST['frid'] == $result['id']) { ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['ShopName'] . " (" . $result['Phone'] . ")"; ?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>

<div class="form-group col-md-2">
                                            <label class="form-label">Zone </label>
                                            <select class="form-control" id="ZoneId" name="ZoneId" onchange="getSubZone(this.value)">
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
                                        
                                              
 <div class="form-group col-md-2">
                                            <label class="form-label">Sub Zone </label>
                                            <select class="form-control" id="SubZoneId" name="SubZoneId" >
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_sub_zone WHERE CatId='".$_POST["ZoneId"]."' AND Status=1";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_POST["SubZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>

<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off">
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top: 30px;">
    <label class="form-label">&nbsp;</label>
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_POST['Search'])) {?>
<div class="form-group col-md-1">
<label class="form-label">&nbsp;</label>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" data-toggle="tooltip" data-placement="top" data-original-title="Clear Filter">X</a>
</div>
<?php } ?>
</div>

</form>
                                            </div>
                                        </div>
                                    </div>
   </div>
   <?php if(isset($_POST['Search'])) {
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
                <th>Outlet ID</th>
                <th>Outlet Name</th>
                <th>Zone</th>
                <th>Sub Zone</th>
                <th>Franchise Type</th>
                 <th>Product Id</th>
                <th>Product Name</th>
                <th>Product Type</th>
                <th>Last Purchase Date</th>
                <th>Purchase Price</th>
                <th>Total Qty Purchase</th>
                
                 <th>Total Sale</th>
                 <th>Balance</th>
               <th>Unit</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            
$FromDate = $_POST['FromDate'] ?? '';
$ToDate = $_POST['ToDate'] ?? '';
               $sql = "SELECT tc.FrId,tc.ProdId,tc.Unit FROM `tbl_cust_prod_stock_2025` tc INNER JOIN tbl_users tu ON tu.id=tc.FrId WHERE tc.VedExpItem='Yes' AND tc.VedExpId!=0 AND tc.FrId NOT IN(0,8757) AND tc.ProdType=0 AND tc.Status='Cr' "; 
               if (!empty($FromDate)) $sql .= " AND tc.StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql .= " AND tc.StockDate <= '$ToDate'";
 if($_POST['ZoneId']){
                $ZoneId = $_POST['ZoneId'];
                if($ZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.ZoneId='$ZoneId'";
                }
                }
                
                if($_POST['SubZoneId']){
                $SubZoneId = $_POST['SubZoneId'];
                if($SubZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.SubZoneId='$SubZoneId'";
                }
                }
                
                if($_POST['frid']){
                $frid = $_POST['frid'];
                if($frid == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tc.FrId='$frid'";
                }
                }
$sql.=" GROUP BY tc.ProdId";
//echo $sql;
               $row = getList($sql);
               foreach($row as $result){
                   $row3 = getRecord("SELECT id,CustomerId,ShopName,OwnFranchise,ZoneId,SubZoneId FROM tbl_users WHERE id='".$result['FrId']."'");
                   $row2  = getRecord("SELECT Name FROM tbl_zone WHERE id='".$row3['ZoneId']."'");
                   $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='".$row3['SubZoneId']."'");
                   $row4 = getRecord("SELECT ProductName,id FROM tbl_cust_products_2025 WHERE id='".$result['ProdId']."' AND ProdType=0 AND ProdType2!=2");
                   if($row4['ProductName']!=''){
                       $sql5 = "SELECT SUM(Qty) AS TotalQty FROM tbl_cust_prod_stock_2025 WHERE ProdId='".$row4['id']."'";
                        if (!empty($FromDate)) $sql5 .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql5 .= " AND StockDate <= '$ToDate'";
                       $row5 = getRecord($sql5);
                       if($row5['TotalQty']>0){
                           $sql6 = "SELECT COALESCE(SUM(Qty),0) AS SellQty FROM tbl_customer_invoice_details_2025 WHERE ProdId='".$row4['id']."'";
                             if (!empty($FromDate)) $sql6 .= " AND CreatedDate >= '$FromDate'";
if (!empty($ToDate)) $sql6 .= " AND CreatedDate <= '$ToDate'";
                           $row6 = getRecord($sql6);
                           
                           $sql7 = "SELECT PurchasePrice,StockDate FROM `tbl_cust_prod_stock_2025` WHERE Status='Cr' AND ProdId='".$row4['id']."' AND ProdType=0 ORDER BY StockDate DESC, id DESC LIMIT 1";
                           $row7 = getRecord($sql7);
                   
            ?>
            <tr>
                <td><?php echo $row3['CustomerId'];?></td>
                <td><?php echo $row3['ShopName'];?></td>
                 
            
                 <td><?php echo htmlspecialchars($row2['Name'] ?? '-'); ?></td>
      <td><?php echo htmlspecialchars($row21['Name'] ?? '-'); ?></td>
       <td class="text-center"><?php echo franchiseBadge($row3['OwnFranchise']); ?></td>
       <td><?php echo $result['ProdId'];?></td>
            <td><?php echo $row4['ProductName'];?></td>
            <td>MRP</td>
            <td><?php echo date("d/m/Y", strtotime($row7['StockDate'])); ?></td>
            <td><?php echo number_format($row7['PurchasePrice'],2);?></td>
             <td><?php echo $row5['TotalQty'];?></td>
             <td><?php echo $row6['SellQty'];?></td>
             <td><?php echo $row5['TotalQty']-$row6['SellQty'];?></td>
                <td><?php echo $result['Unit'];?></td>
            </tr>
          <?php }}}  ?>
          
          
         <!-- Raw Product-->
         <?php 
            
$FromDate = $_POST['FromDate'] ?? '';
$ToDate = $_POST['ToDate'] ?? '';
               $sql = "SELECT tc.FrId,tc.ProdId,tc.Unit2 FROM `tbl_cust_prod_stock_2025` tc INNER JOIN tbl_vendor_expenses tv ON tc.VedExpId=tv.id 
                       INNER JOIN tbl_users tu ON tu.id=tc.FrId WHERE tc.VedExpItem='Yes' AND tc.VedExpId!=0 AND tc.FrId NOT IN(0,8757) AND tc.ProdType=1 AND tc.Status='Cr' AND tv.NewProd='No' "; 
               if (!empty($FromDate)) $sql .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql .= " AND StockDate <= '$ToDate'";
if($_POST['ZoneId']){
                $ZoneId = $_POST['ZoneId'];
                if($ZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.ZoneId='$ZoneId'";
                }
                }
                
                if($_POST['SubZoneId']){
                $SubZoneId = $_POST['SubZoneId'];
                if($SubZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.SubZoneId='$SubZoneId'";
                }
                }
                
                if($_POST['frid']){
                $frid = $_POST['frid'];
                if($frid == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tc.FrId='$frid'";
                }
                }
$sql.=" GROUP BY tc.ProdId";
//echo $sql;
               $row = getList($sql);
               foreach($row as $result){
                   $row3 = getRecord("SELECT id,CustomerId,ShopName,OwnFranchise,ZoneId,SubZoneId FROM tbl_users WHERE id='".$result['FrId']."'");
                   $row2  = getRecord("SELECT Name FROM tbl_zone WHERE id='".$row3['ZoneId']."'");
                   $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='".$row3['SubZoneId']."'");
                   $row4 = getRecord("SELECT ProductName FROM tbl_cust_products2 WHERE id='".$result['ProdId']."' AND ProdType=1");
                   if($row4['ProductName']!=''){
                       $sql5 = "SELECT SUM(Qty2) AS TotalQty FROM tbl_cust_prod_stock_2025 WHERE ProdId='".$result['ProdId']."'";
                        if (!empty($FromDate)) $sql5 .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql5 .= " AND StockDate <= '$ToDate'";
                       $row5 = getRecord($sql5);
                       if($row5['TotalQty']>0){
                           
                           $sql6 = "SELECT COALESCE(SUM(Qty2),0) AS SellQty FROM tbl_cust_prod_stock_2025 WHERE ProdId='".$result['ProdId']."' AND ProdType=1 AND Status='Dr'";
                             if (!empty($FromDate)) $sql6 .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql6 .= " AND StockDate <= '$ToDate'";
                           $row6 = getRecord($sql6);
                           
                           $sql7 = "SELECT PurchasePrice,StockDate FROM `tbl_cust_prod_stock_2025` WHERE Status='Cr' AND ProdId='".$result['ProdId']."' AND ProdType=1 ORDER BY StockDate DESC, id DESC LIMIT 1";
                           $row7 = getRecord($sql7);
                   
            ?>
            <tr>
                <td><?php echo $row3['CustomerId'];?></td>
                <td><?php echo $row3['ShopName'];?></td>
                 
            
                 <td><?php echo htmlspecialchars($row2['Name'] ?? '-'); ?></td>
      <td><?php echo htmlspecialchars($row21['Name'] ?? '-'); ?></td>
       <td class="text-center"><?php echo franchiseBadge($row3['OwnFranchise']); ?></td>
        <td><?php echo $result['ProdId'];?></td>
            <td><?php echo $row4['ProductName'];?></td>
            <td>Raw</td>
            <td><?php echo date("d/m/Y", strtotime($row7['StockDate'])); ?></td>
            <td><?php echo number_format($row7['PurchasePrice'],2);?></td>
             <td><?php echo number_format($row5['TotalQty'],2);?></td>
              <td><?php echo number_format($row6['SellQty'],2);?></td>
               <td><?php echo number_format($row5['TotalQty']-$row6['SellQty'],2);?></td>
                 <td><?php echo $result['Unit2'];?></td>
            </tr>
          <?php }}}  ?>
          
          
          <!-- New Raw Product-->
         <?php 
            
$FromDate = $_POST['FromDate'] ?? '';
$ToDate = $_POST['ToDate'] ?? '';
              $sql = "SELECT tc.FrId,tc.ProdId,tc.Unit2 FROM `tbl_cust_prod_stock_2025` tc INNER JOIN tbl_vendor_expenses tv ON tc.VedExpId=tv.id 
                       INNER JOIN tbl_users tu ON tu.id=tc.FrId WHERE tc.VedExpItem='Yes' AND tc.VedExpId!=0 AND tc.FrId NOT IN(0,8757) AND tc.ProdType=1 AND tc.Status='Cr' AND tv.NewProd='Yes' "; 
               if (!empty($FromDate)) $sql .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql .= " AND StockDate <= '$ToDate'";
if($_POST['ZoneId']){
                $ZoneId = $_POST['ZoneId'];
                if($ZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.ZoneId='$ZoneId'";
                }
                }
                
                if($_POST['SubZoneId']){
                $SubZoneId = $_POST['SubZoneId'];
                if($SubZoneId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tu.SubZoneId='$SubZoneId'";
                }
                }
                
                if($_POST['frid']){
                $frid = $_POST['frid'];
                if($frid == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND tc.FrId='$frid'";
                }
                }
$sql.=" GROUP BY tc.ProdId";
//echo $sql;
               $row = getList($sql);
               foreach($row as $result){
                   $row3 = getRecord("SELECT id,CustomerId,ShopName,OwnFranchise,ZoneId,SubZoneId FROM tbl_users WHERE id='".$result['FrId']."'");
                   $row2  = getRecord("SELECT Name FROM tbl_zone WHERE id='".$row3['ZoneId']."'");
                   $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='".$row3['SubZoneId']."'");
                   $row4 = getRecord("SELECT ProductName FROM tbl_cust_products_2025 WHERE id='".$result['ProdId']."' AND ProdType=1");
                   if($row4['ProductName']!=''){
                       $sql5 = "SELECT SUM(Qty2) AS TotalQty FROM tbl_cust_prod_stock_2025 WHERE ProdId='".$result['ProdId']."'";
                        if (!empty($FromDate)) $sql5 .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql5 .= " AND StockDate <= '$ToDate'";
                       $row5 = getRecord($sql5);
                       if($row5['TotalQty']>0){
                            $sql6 = "SELECT COALESCE(SUM(Qty2),0) AS SellQty FROM tbl_cust_prod_stock_2025 WHERE ProdId='".$result['ProdId']."' AND ProdType=1 AND Status='Dr'";
                             if (!empty($FromDate)) $sql6 .= " AND StockDate >= '$FromDate'";
if (!empty($ToDate)) $sql6 .= " AND StockDate <= '$ToDate'";
                           $row6 = getRecord($sql6);
                           
                           $sql7 = "SELECT PurchasePrice,StockDate FROM `tbl_cust_prod_stock_2025` WHERE Status='Cr' AND ProdId='".$result['ProdId']."' AND ProdType=1 ORDER BY StockDate DESC, id DESC LIMIT 1";
                           $row7 = getRecord($sql7);
                   
            ?>
            <tr>
                <td><?php echo $row3['CustomerId'];?></td>
                <td><?php echo $row3['ShopName'];?></td>
                 
            
                 <td><?php echo htmlspecialchars($row2['Name'] ?? '-'); ?></td>
      <td><?php echo htmlspecialchars($row21['Name'] ?? '-'); ?></td>
       <td class="text-center"><?php echo franchiseBadge($row3['OwnFranchise']); ?></td>
        <td><?php echo $result['ProdId'];?></td>
            <td><?php echo $row4['ProductName'];?></td>
            <td>New Raw</td>
            <td><?php echo date("d/m/Y", strtotime($row7['StockDate'])); ?></td>
            <td><?php echo number_format($row7['PurchasePrice'],2);?></td>
             <td><?php echo number_format($row5['TotalQty'],2);?></td>
              <td><?php echo number_format($row6['SellQty'],2);?></td>
              <td><?php echo number_format($row5['TotalQty']-$row6['SellQty'],2);?></td>
                 <td><?php echo $result['Unit2'];?></td>
            </tr>
          <?php }}}  ?>
        </tbody>
    </table>
</div>
<?php } ?>
</div>
</div>


<?php include_once 'footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>
<?php 
$period = "Period: " . date("d-M-Y", strtotime($_POST['FromDate'])) . " to " . date("d-M-Y", strtotime($_POST['ToDate']));
$generated = "Generated on: " . date("d-M-Y h:i A");
?>
<script type="text/javascript">
 function changeStatus(id,val){
     window.location.href='expense-request.php?action=changestatus&id='+id+'&status='+val;
 }
    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        order: [[0, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,
                filename: 'vendor_purchase_item_report',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];

                    var downrows = 5;
                    var clRow = $('row', sheet);

                    // Shift all rows down by 'downrows' to make space for the header rows
                    clRow.each(function() {
                        var ind = parseInt($(this).attr('r'));
                        $(this).attr("r", ind + downrows);
                    });

                    // Update each cell's row reference
                    $('row c', sheet).each(function() {
                        var pre = $(this).attr('r').substring(0,1);
                        var ind = parseInt($(this).attr('r').substring(1));
                        $(this).attr("r", pre + (ind + downrows));
                    });

                    // Function to add custom rows
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // Define header rows (you can adjust PHP variables as needed)
                    var title1    = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2    = AddRow(2, [{ cell: 'A', text: 'Vendor Purchase Item Report' }]);
                    var period    = AddRow(3, [{ cell: 'A', text: '<?php echo $period ?? ""; ?>' }]);
                    var generated = AddRow(4, [{ cell: 'A', text: '<?php echo $generated ?? "Generated on: " . date("d-M-Y h:i A"); ?>' }]);
                    var blankRow  = AddRow(5, [{ cell: 'A', text: '' }]);

                    // Insert new rows at top
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + period + generated + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});

function getSubZone(zoneid){

            var action = "getSubZone2";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: zoneid
                },
                success: function(data) {
                    console.log(data);
                    $('#SubZoneId').html(data);
                }
            });
        }
</script>
</body>
</html>
