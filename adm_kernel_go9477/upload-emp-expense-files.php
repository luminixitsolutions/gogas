<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Expense-Request";
$Page = "Expense-Request";
/*$sql = "SELECT GROUP_CONCAT(id) AS ids
FROM tbl_expense_request
WHERE Narration LIKE '%''%'";
$row = getRecord($sql);
echo $row['ids'];*/
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Raw Stock
    </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />

    <?php include_once 'header_script.php'; ?>
    <script src="ckeditor/ckeditor.js"></script>
</head>

<body>
  <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }
    
    table, td, th {  
  border: 1px solid #ddd;
  text-align: left;
}

table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 5px;
}
    </style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

                <?php 
$id = $_GET['id']; 
$val = $_GET['val'];
$sql7 = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto FROM tbl_expense_request te LEFT JOIN tbl_users tu ON tu.id=te.UserId WHERE te.id='$id'";
$row7 = getRecord($sql7);
$EmpId = $row7['UserId'];

$sql88 = "SELECT SUM(creditAmt) As Credit,SUM(debitAmt) As Debit FROM (SELECT (case when Status='Cr' then sum(Amount) else 0 end) as creditAmt,(case when Status='Dr' then sum(Amount) else 0 end) as debitAmt FROM wallet WHERE UserId='$EmpId' GROUP BY Status) as a";
    $row88 = getRecord($sql88);
    $WalletBal = $row88['Credit'] - $row88['Debit'];


function uploadFile($inputName, &$fields, $uploadPath)
{
    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === 0) {

        $ext = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
        $filename = time() . "_" . uniqid() . "." . $ext;

        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $uploadPath . $filename)) {
            $fields[$inputName] = $filename;
        }
    }
}

if (isset($_POST['saveDocs'])) {

    $ExpItemId = $_POST['ExpItemId'];
    $uploadPath = "../uploads/employee_expenses/";

    $fields = [];

    uploadFile("PdfLink", $fields, $uploadPath);
    uploadFile("Photo3", $fields, $uploadPath);
    uploadFile("Photo", $fields, $uploadPath);
    uploadFile("Photo2", $fields, $uploadPath);
    uploadFile("Photo4", $fields, $uploadPath);

    /*echo "<pre>";
    print_r($fields); // ✔ MUST SHOW FILLED VALUES NOW
    echo "</pre>";*/


    if (!empty($fields)) {

        $setValues = "";
        foreach ($fields as $col => $val) {
            $setValues .= "$col='" . mysqli_real_escape_string($conn, $val) . "',";
        }

        $setValues = rtrim($setValues, ",");

         $updateQuery = "UPDATE tbl_expense_request_items SET $setValues WHERE id='$ExpItemId'";
        mysqli_query($conn, $updateQuery);
    }
    
    echo "<script>alert('Documents Uploaded Successfully');window.location.href='upload-emp-expense-files.php?id=$id';</script>";
}




?>

<style>
    .unchecked-row {
    background-color: #ffe5e5 !important; 
}

</style>
                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Attach Expense Documents</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                 <form id="validation-form" method="post" autocomplete="off">
                                <div class="row">

                                    <div class="col-lg-12">
                                <div id="alert_message"></div>
                               
                                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                    <input type="hidden" name="UserId" value="<?php echo $EmpId;?>" id="UserId">
                                    <div class="form-row">
                                    
                                     
 <div class="form-group col-md-2">
    <label class="form-label">Expense Id</label>

    <div class="input-group">
        <input type="text" class="form-control" id="searchExpenseId"
               placeholder="Enter Expense ID" value="<?php echo $row7['id']; ?>">

        <span class="input-group-text" style="cursor:pointer;" id="searchExpBtn">
            <i class="fa fa-search"></i>
        </span>
    </div>
</div>

<script>
document.getElementById("searchExpBtn").onclick = function() {
    var id = document.getElementById("searchExpenseId").value.trim();

    if(id === "") {
        alert("Please enter Expense ID");
        return;
    }

    // Redirect to the upload page
    window.location.href = "upload-emp-expense-files.php?id=" + id;
};
</script>
<?php if($_GET['id']!=''){?>
 <div class="form-group col-md-3">
                                            <label class="form-label">Employee Name</label>
                                            <input type="text" name="TaskDate" class="form-control"
                                                placeholder="" value="<?php echo $row7['Fname']." ".$row7['Lname']; ?>" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-2">
                                            <label class="form-label">Wallet Amount</label>
                                            <input type="text" class="form-control" id="WalletBal"
                                                placeholder="" value="<?php echo $WalletBal; ?>" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-3">
                                            <label class="form-label">Expense Amount</label>
                                            <input type="text" name="TaskDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["Amount"]; ?>" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                      
                                        
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Expense Date</label>
                                            <input type="date" name="TaskDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["ExpenseDate"]; ?>" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-12">
                                            <label class="form-label">Expense For</label>
                                            <input type="text" name="TaskDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["Narration"]; ?>" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                            
                            
                        
                         </div>

<?php 
$sql2 = "SELECT tve.*,tu.ShopName 
         FROM tbl_expense_request_items tve 
         LEFT JOIN tbl_users tu ON tu.id=tve.FrId 
         WHERE tve.ExpId='" . $_GET['id'] . "'";

$rowData = getList($sql2);

$approved = [];
$rejected = [];
$pending = [];

foreach ($rowData as $r) {
     $approved[] = $r;
}

function renderExpenseTable($data, $title) {
    if (count($data) == 0) return;
           
    ?>
    <br>
    <h5 style="font-size: 15px;color: blue;padding-left: 10px;"><?php echo $title; ?></h5>

    <div style="width:100%; overflow-x:auto; white-space: nowrap;">
    <table class="table table-bordered table-hover" style="min-width:1500px; white-space: nowrap;">
        <tr>
           
            <th>Sr.No</th>
            <th>Upload Documents</th>
            <th>Franchise Name</th>
            <th>Amount</th>
            <th>Expense Date</th>
            <th>Expense Category</th>
            <th>Inventory Products</th>
            <th>Payment Type</th>
            <th>Vendor Mobile No</th>
            
            <th>GST</th>
            

           

            <th>Download PDF</th>
            <th>Attach PDF</th>
            <th>Receipt</th>
            <th>Payment Receipt</th>
            <th>Product Image</th>
            <th>Narration</th>
        </tr>

        <?php 
        $i = 1;
        foreach ($data as $result) {

            $sql_11 = "SELECT Name FROM tbl_expenses_category WHERE id='" . $result['ExpCatId'] . "'";
            $row_11 = getRecord($sql_11);

            $sql22 = "SELECT * FROM tbl_emp_expense_prod_items 
                      WHERE ExpId='" . $_GET['id'] . "' 
                      AND ExpItemId='" . $result['id'] . "'";
            $rnct22 = getRow($sql22);
        ?>

        <tr>
            

            <td><?php echo $i; ?></td>
             <td>
    <button type="button" class="btn btn-primary btn-sm uploadDocsBtn"
        data-id="<?php echo $result['id']; ?>"
        data-bs-toggle="modal"
        data-bs-target="#uploadDocsModal">
        Upload
    </button>
</td>
            <td><?php echo $result['ShopName']; ?></td>
            <td><?php echo $result['Amount']; ?></td>
            <td><?php echo $result['ExpenseDate']; ?></td>

            <td>
                <a href="#"
                   class="edit-category"
                   data-id="<?php echo $result['id']; ?>"
                   data-currentcat="<?php echo $row_11['Name']; ?>"
                   data-catid="<?php echo $result['ExpCatId']; ?>"
                   data-bs-toggle="modal"
                   data-bs-target="#editCategoryModal">
                   <?php echo $row_11['Name']; ?>
                </a>
            </td>

            <?php if ($rnct22 > 0) { ?>
                <td><a href="view-expense-product-list.php?expid=<?php echo $_GET['id']; ?>&expitemid=<?php echo $result['id']; ?>" target="_blank">View Products</a></td>
            <?php } else { ?>
                <td style="color:red;">Product Not Added!</td>
            <?php } ?>

            <td><?php echo $result['PaymentMode']; ?></td>
            <td><?php echo $result['VedPhone']; ?></td>
            
            <td><?php echo $result['Gst']; ?></td>
            

            <td>
                <?php if ($result['PdfLink'] == '') { ?>
                    <span style="color:red;">No PDF Found</span>
                <?php } else { ?>
                    <a href="<?php echo $result['PdfLink']; ?>" target="_blank">Download</a>
                <?php } ?>
            </td>

            <td>
                <?php if ($result["Photo3"] == '') { ?>
                    <span style="color:red;">No File Found</span>
                <?php } else if (file_exists('../uploads/employee_expenses/'.$result["Photo3"])) { ?>
                    <a href="../uploads/employee_expenses/<?php echo $result["Photo3"]; ?>" target="_blank">View File</a>
                <?php } else { ?>
                    <span style="color:red;">No File Found</span>
                <?php } ?>
            </td>

            <td>
                <?php if ($result["Photo"] == '') { ?>
                    <span style="color:red;">No Receipt Found</span>
                <?php } else if (file_exists('../uploads/employee_expenses/'.$result["Photo"])) { ?>
                    <a href="../uploads/employee_expenses/<?php echo $result["Photo"]; ?>" target="_blank">View Receipt</a>
                <?php } else { ?>
                    <span style="color:red;">No Receipt Found</span>
                <?php } ?>
            </td>

            <td>
                <?php if ($result["Photo2"] == '') { ?>
                    <span style="color:red;">No Receipt Found</span>
                <?php } else if (file_exists('../uploads/employee_expenses/'.$result["Photo2"])) { ?>
                    <a href="../uploads/employee_expenses/<?php echo $result["Photo2"]; ?>" target="_blank">View Receipt</a>
                <?php } else { ?>
                    <span style="color:red;">No Receipt Found</span>
                <?php } ?>
            </td>

            <td>
                <?php if ($result["Photo4"] == '') { ?>
                    <span style="color:red;">No Image Found</span>
                <?php } else if (file_exists('../uploads/employee_expenses/'.$result["Photo4"])) { ?>
                    <a href="../uploads/employee_expenses/<?php echo $result["Photo4"]; ?>" target="_blank">View Image</a>
                <?php } else { ?>
                    <span style="color:red;">No Image Found</span>
                <?php } ?>
            </td>
            <td><?php echo $result['Narration']; ?></td>

        </tr>

        <?php $i++; } ?>
    </table>
    </div>
<?php 
}  // END FUNCTION
?>


<!-- RENDER TABLE 1: APPROVED -->
<?php renderExpenseTable($approved, "All Expenses"); ?>

<!-- Upload Documents Modal -->



 <?php 
                                        $sql2 = "SELECT tve.*,tcp.ProductName FROM tbl_emp_expense_prod_items tve INNER JOIN tbl_cust_products2 tcp ON tcp.id=tve.MainProdId WHERE tve.ExpId='".$_GET['id']."'";
                                        $rncnt2 = getRow($sql2);
                                        if($rncnt2 > 0){?>
                                        <br>
                                            <div class="form-row">
    <h5 style="font-size: 15px;color: blue;padding-left: 10px;">All Expense Products</h5>
<table>
  <tr>
            <th>Sr.No</th>
            <th>Product Name</th>
            <th>Qty</th>
            <th>Purchase Price (Per Qty)</th>
            <th>Total Price</th>
        </tr>
  <?php 
  $i=1;
  
  $row2 = getList($sql2);
  foreach($row2 as $result){
  $total = $result['Qty2'] * $result['PurchasePrice'];
            $grandTotal += $total;
  ?>
  <tr>
    <td><?php echo $i;?></td>
   <td><?php echo $result['ProductName']; ?></td>
            <td><?php echo $result['Qty2'] . " " . $result['Unit2']; ?></td>
            <td><?php echo $result['PurchasePrice']; ?></td>
            <td><?php echo round($total); ?></td>
  
                     
  </tr>
  <?php $i++;} ?>
  <tfoot>
        <tr>
            <td colspan="4" style="text-align: right;"><strong>Grand Total:</strong></td>
            <td><strong><?php echo round($grandTotal); ?></strong></td>
        </tr>
    </tfoot>
</table>
                                            </div>
<br>
<?php } ?>


  


                                   <div class="form-row">
                                    <!--<div class="form-group col-md-2">
                                    <button type="submit" name="submit" class="btn btn-primary btn-finish" id="submit">Approve</button>
                                    </div>-->

                
                                    </div>
                               </div>


 <div class="col-lg-5" id="emidetails" style="display:none;">
    

 </div>

  <?php } ?>
                                

 </div>
 </form>

<div class="modal fade" id="uploadDocsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <form method="POST" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Upload Expense Documents</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="ExpItemId" id="ExpItemId">


        <div class="row">

            <!--<div class="col-md-6 mb-3">
                <label>PDF File</label>
                <input type="file" name="PdfLink" class="form-control">
            </div>-->

            <div class="col-md-6 mb-3">
                <label>Attach PDF (Photo3)</label>
                <input type="file" name="Photo3" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Receipt (Photo)</label>
                <input type="file" name="Photo" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Payment Receipt (Photo2)</label>
                <input type="file" name="Photo2" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Product Image (Photo4)</label>
                <input type="file" name="Photo4" class="form-control">
            </div>

        </div>

      </div>

      <div class="modal-footer">
        <button type="submit" name="saveDocs" class="btn btn-success">Save Documents</button>
      </div>

      </form>

    </div>
  </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editCategoryLabel">Edit Expense Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="updateCategoryForm">
          <input type="hidden" id="expenseId" name="expenseId">

          <div class="mb-3">
            <label for="currentCategory" class="form-label">Current Category</label>
            <input type="text" id="currentCategory" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label for="newCategory" class="form-label">Select New Category</label><br>
            <select id="newCategory" name="newCategory" class="form-control" required>
              <option value="">-- Select Category --</option>
              <?php 
                $catList = getList("SELECT id, Name FROM tbl_expenses_category ORDER BY Name ASC");
                foreach($catList as $cat){
                  echo "<option value='".$cat['id']."'>".$cat['Name']."</option>";
                }
              ?>
            </select>
          </div>

          <button type="submit" class="btn btn-success w-100">Update Category</button>
        </form>
      </div>
    </div>
  </div>
</div>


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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script>
 $(document).on("click", ".uploadDocsBtn", function() {
    let id = $(this).data("id");
    $("#ExpItemId").val(id);
});
 function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.expenseCheckbox:checked').forEach(cb => {
        total += parseFloat(cb.getAttribute("data-amount"));
    });
    document.querySelector("input[name='AccAmount']").value = total;
}

document.getElementById("submit").addEventListener("click", function (e) {

    let isAnyChecked = document.querySelectorAll('.expenseCheckbox:checked').length > 0;

    if (!isAnyChecked) {
        e.preventDefault(); // Stop form submit
        alert("Please check at least one expense before submitting!");
        return false;
    }

});


document.addEventListener('DOMContentLoaded', function () {

  // --- Helper: safe call to calculateTotal if it's defined ---
  function safeCalculateTotal(){
    if (typeof calculateTotal === 'function') {
      calculateTotal();
    }
  }

  // Attach change listeners to ALL expense checkboxes (global across tables).
  document.querySelectorAll('.expenseCheckbox').forEach(cb => {
    cb.addEventListener('change', function () {
      // update the select-all checkbox for this row's parent table (if any)
      const table = this.closest('table');
      if (table) {
        const header = table.querySelector('.selectAllTable');
        if (header) {
          const boxes = Array.from(table.querySelectorAll('.expenseCheckbox'));
          const allChecked = boxes.every(b => b.checked);
          const noneChecked = boxes.every(b => !b.checked);
          header.checked = allChecked;
          header.indeterminate = !allChecked && !noneChecked;
        }
      }
      safeCalculateTotal();
    });
  });

  // Attach listeners to each table's "select all" checkbox
  document.querySelectorAll('.selectAllTable').forEach(headerCb => {
    headerCb.addEventListener('change', function () {
      const table = this.closest('table');
      if (!table) return;
      const checked = this.checked;
      table.querySelectorAll('.expenseCheckbox').forEach(cb => cb.checked = checked);
      // clear indeterminate when user clicks header
      this.indeterminate = false;
      safeCalculateTotal();
    });

    // initialize header state based on current rows (checked / indeterminate)
    (function initHeaderState(h) {
      const table = h.closest('table');
      if (!table) return;
      const boxes = Array.from(table.querySelectorAll('.expenseCheckbox'));
      if (boxes.length === 0) {
        h.checked = false;
        h.indeterminate = false;
        return;
      }
      const allChecked = boxes.every(b => b.checked);
      const noneChecked = boxes.every(b => !b.checked);
      h.checked = allChecked;
      h.indeterminate = !allChecked && !noneChecked;
    })(headerCb);
  });

  // Final initial total calc
  safeCalculateTotal();

});
     function checkWalletBal(){
         var UserId = $('#UserId').val();
         
         var action = "checkWalletBal";
            $.ajax({
                url: "ajax_files/ajax_wallet.php",
                method: "POST",
                data: {
                    action: action,
                    UserId: UserId
                    
                },
                success: function(data) {
                  //alert(data);
                  //console.log(data);
                    $('#WalletBal').val(data);
                }
            });
     }
     
      $(document).ready(function() {
   setInterval(function(){  
           checkWalletBal();
        }, 1000);
    });
    
    $(document).ready(function(){

  // When user clicks category link
  $('.edit-category').click(function(){
    var expid = $(this).data('id');
    var catname = $(this).data('currentcat');
    var catid = $(this).data('catid');
    $('#expenseId').val(expid);
    $('#currentCategory').val(catname);
    $('#newCategory').val(catid);
  });

  // When user submits the form
  $('#updateCategoryForm').submit(function(e){
    e.preventDefault();

    $.ajax({
      url: 'update_expense_category.php',
      type: 'POST',
      data: $(this).serialize(),
      success: function(response){
         //console.log(response);
        if(response.trim() === 'success'){
          alert('Category updated successfully!');
          location.reload(); // Reload page to reflect changes
        } else {
          alert('Error updating category: ' + response);
        }
      }
    });
  });

});
 </script>
</body>

</html>