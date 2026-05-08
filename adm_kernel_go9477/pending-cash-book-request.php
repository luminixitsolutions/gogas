<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Cash-Book";
$Page = "Pending-Cash-Book-Request";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?></title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

<?php include_once 'header_script.php'; ?>
</head>
<body>

<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

<?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

<div class="layout-container">
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Pending Cash Book Request</h4>

<div class="card p-2">
<div class="card-datatable table-responsive">
<?php 
if(isset($_POST['submit']) && !empty($_POST['selected_ids'])){

    $ApproveDate    = addslashes(trim($_POST["ApproveDate"]));
    $ApproveComment = addslashes(trim($_POST["ApproveComment"]));
    $ApproveStatus  = addslashes(trim($_POST["ApproveStatus"]));

    foreach($_POST['selected_ids'] as $id){

        $query2 = "UPDATE tbl_cash_book 
                   SET ApproveDate='$ApproveDate',
                       ApproveComment='$ApproveComment',
                       ApproveStatus='$ApproveStatus',
                       ApproveBy='$user_id' 
                   WHERE id='$id'";

        $conn->query($query2);
    }

    echo "<script>
            alert('Selected Cash Book Records Updated Successfully!');
            window.location.href='pending-cash-book-request.php';
          </script>";
}
?>

<form method="post" action="">

<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
    <th><input type="checkbox" id="checkAll"></th>
    <th>Cash Book Id</th>
    <th>Admin Approve</th>
    <th>Franchise Name</th>
    <th>Mobile No</th>
    <th>Amount</th>
    <th>Upload Date</th>
    <th>Transfer Date</th>
    <th>Narration</th>
    <th>Receipt</th>
    <th>Bank Name</th>
    <th>Account No</th>
</tr>
</thead>

<tbody>
<?php 
$sql = "SELECT tcb.*,tu.ShopName,tu.Phone 
        FROM tbl_cash_book tcb 
        INNER JOIN tbl_users tu ON tu.id=tcb.FrId 
        WHERE tcb.ApproveStatus=0 
        ORDER BY tcb.CreatedDate DESC";

$res = $conn->query($sql);
while($row = $res->fetch_assoc())
{
?>
<tr>
<td>
<input type="checkbox" class="rowCheckbox" 
       name="selected_ids[]" 
       value="<?php echo $row['id']; ?>" 
       data-amount="<?php echo $row['Amount']; ?>">
</td>

<td><?php echo $row['id'];?></td>

<td>
<?php 
if($row['ApproveStatus']=='1'){ 
    echo "<span style='color:green;'>Approved</span>"; 
}
else if($row['ApproveStatus']=='2'){ 
    echo "<span style='color:red;'>Rejected</span>"; 
}
else{
?>
<a href="approve-cash-book-by-admin.php?id=<?php echo $row['id']; ?>" style="color:orange;">Pending</a>
<?php } ?>
</td>

<td><?php echo $row['ShopName']; ?></td>
<td><?php echo $row['Phone']; ?></td>
<td><?php echo $row['Amount']; ?></td>
<td><?php echo date("d/m/Y", strtotime($row['CreatedDate'])); ?></td>
<td><?php echo date("d/m/Y", strtotime($row['TransferDate'])); ?></td>
<td><?php echo $row['Narration']; ?></td>

<td>
<?php if($row["Files"] != '' && file_exists('../uploads/'.$row["Files"])){ ?>
<a href="../uploads/<?php echo $row["Files"];?>" target="_blank">View</a>
<?php } else { ?>
<span style="color:red;">No Receipt</span>
<?php } ?>
</td>

<td><?php echo $row['BankName']; ?></td>
<td><?php echo $row['AccountNo']; ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<!-- ✅ PAYMENT PANEL -->
<div class="row mt-3">

<div class="form-group col-md-4">
<label>Total Amount</label>
<input type="text" id="TotPayAmount" name="TotPayAmount" class="form-control" readonly>
</div>

<div class="form-group col-md-4">
<label class="form-label">Approve Date</label>
<input type="date" name="ApproveDate" class="form-control"
       value="<?php echo date('Y-m-d'); ?>" required readonly>
</div>

<div class="form-group col-md-4">
<label class="form-label">Status <span class="text-danger">*</span></label>
<select class="form-control" id="ApproveStatus" name="ApproveStatus" required>
    <option disabled selected value="">Select Status</option>
    <option value="1">Approved</option>
    <option value="0">Pending</option>
    <option value="2">Reject</option>
</select>
</div>

<div class="form-group col-md-12">
<label class="form-label">Comment</label>
<textarea name="ApproveComment" class="form-control"></textarea>
</div>


<div class="col-md-12 mt-3">
<button type="submit" name="submit" class="btn btn-success">
Approve Selected
</button>
</div>

</div>

</form>

</div>
</div>
</div>

<?php include_once 'footer.php'; ?>
</div>
</div>
</div>

<div class="layout-overlay layout-sidenav-toggle"></div>

<?php include_once 'footer_script.php'; ?>

<!-- ✅ DATATABLE -->
<script>
$(document).ready(function() {
    $('#example').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        order: [[1, 'asc']],
        buttons: [{
            extend: 'excelHtml5',
            filename: 'all_pending_cashbook_requests'
        }]
    });
});
</script>

<!-- ✅ SELECT ALL + TOTAL CALCULATION -->
<script>
document.getElementById("checkAll").addEventListener("change", function () {
    let checked = this.checked;
    document.querySelectorAll(".rowCheckbox").forEach(cb => cb.checked = checked);
    calculateTotal();
});

document.querySelectorAll(".rowCheckbox").forEach(cb => {
    cb.addEventListener("change", function () {
        calculateTotal();
    });
});

function calculateTotal() {
    let total = 0;
    document.querySelectorAll(".rowCheckbox:checked").forEach(cb => {
        total += parseFloat(cb.dataset.amount);
    });
    document.getElementById("TotPayAmount").value = total.toFixed(2);
}
</script>

</body>
</html>
