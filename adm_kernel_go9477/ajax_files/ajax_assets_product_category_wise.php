<?php 
session_start();
include_once '../config.php';
include_once 'incuserdetails.php';
$user_id = $_SESSION['Admin']['id'];

if ($_POST['action'] == 'Add') {
    $category_id = (int) $_POST['category_id'];
    $product_name = $conn->real_escape_string(trim($_POST['product_name']));
    $product_code = $conn->real_escape_string(trim($_POST['product_code'] ?? ''));
    $description = $conn->real_escape_string(trim($_POST['description'] ?? ''));
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $unit_price = (float) ($_POST['unit_price'] ?? 0);
    $status = (int) ($_POST['Status'] ?? 1);
    $created_date = date('Y-m-d H:i:s');

    $q = "INSERT INTO tbl_assets_product_category_wise SET category_id='$category_id', product_name='$product_name', product_code='$product_code', description='$description', quantity='$quantity', unit_price='$unit_price', status='$status', created_by='$user_id', created_date='$created_date'";
    $conn->query($q);
    echo 1;
}

if ($_POST['action'] == 'fetch_record') {
    $id = (int) $_POST['id'];
    $query = "SELECT * FROM tbl_assets_product_category_wise WHERE id = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    echo json_encode($row);
}

if ($_POST['action'] == 'Edit') {
    $id = (int) $_POST['id'];
    $category_id = (int) $_POST['category_id'];
    $product_name = $conn->real_escape_string(trim($_POST['product_name']));
    $product_code = $conn->real_escape_string(trim($_POST['product_code'] ?? ''));
    $description = $conn->real_escape_string(trim($_POST['description'] ?? ''));
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $unit_price = (float) ($_POST['unit_price'] ?? 0);
    $status = (int) ($_POST['Status'] ?? 1);
    $modified_date = date('Y-m-d H:i:s');

    $q = "UPDATE tbl_assets_product_category_wise SET category_id='$category_id', product_name='$product_name', product_code='$product_code', description='$description', quantity='$quantity', unit_price='$unit_price', status='$status', modified_date='$modified_date' WHERE id='$id'";
    $conn->query($q);
    echo 1;
}

if ($_POST['action'] == 'delete') {
    $id = (int) $_POST['id'];
    $conn->query("DELETE FROM tbl_assets_product_category_wise WHERE id = '$id'");
    echo "Delete Successfully";
}

if ($_POST['action'] == 'view') {
    $srno = 1;
    $sql = "SELECT p.*, c.name AS category_name FROM tbl_assets_product_category_wise p 
            LEFT JOIN tbl_asset_category c ON c.id = p.category_id 
            ORDER BY p.id DESC";
    $rx = $conn->query($sql);
?>
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Category</th>
            <th>Product Name</th>
            <th>Product Code</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    while ($nx = $rx->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $srno; ?></td>
            <td><?php echo htmlspecialchars($nx['category_name'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars($nx['product_name']); ?></td>
            <td><?php echo htmlspecialchars($nx['product_code'] ?? '-'); ?></td>
            <td><?php echo (int)$nx['quantity']; ?></td>
            <td><?php echo number_format((float)$nx['unit_price'], 2); ?></td>
            <td><?php echo ($nx['status'] == 1) ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>'; ?></td>
            <td>
                <a data-id="<?php echo $nx['id']; ?>" href="javascript:void(0);" class="update" title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>
                <a data-id="<?php echo $nx['id']; ?>" href="javascript:void(0);" class="delete" title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
            </td>
        </tr>
    <?php 
    $srno++;
    } 
    ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable({ responsive: true });
});
</script>
<?php
}
?>
