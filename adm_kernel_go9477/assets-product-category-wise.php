<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Assets-Management";
$Page = "Assets-Product-Category-Wise";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | Product Category Wise</title>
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
<h4 class="font-weight-bold py-3 mb-0">Product Category Wise
<span style="float: right;">
<button type="button" class="btn btn-secondary btn-round" data-toggle="modal" data-target="#modals-default" id="add_button"><i class="ion ion-md-add mr-2"></i> Add More</button></span>
</h4><br>

<div class="modal fade insert_frm" id="modals-default">
<div class="modal-dialog modal-lg">
<form class="modal-content" id="validation-form" method="post" autocomplete="off">
<div class="modal-header">
<h5 class="modal-title">Add <span class="font-weight-light">Product (Category Wise)</span></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
</div>
<div class="modal-body">
<input type="hidden" name="action" id="action" value="Add">
<input type="hidden" name="id" id="id" />

<div class="form-row">
<div class="form-group col-md-6">
<label class="form-label">Category <span class="text-danger">*</span></label>
<select class="form-control" name="category_id" id="category_id" required>
<option value="" selected disabled>Select Category</option>
<?php 
$row1 = array();
$sql1 = "SELECT * FROM tbl_asset_category WHERE status=1 ORDER BY name ASC";
$res1 = @$conn->query($sql1);
if ($res1 && $res1->num_rows > 0) {
    while ($result = $res1->fetch_assoc()) {
        $row1[] = $result;
    }
}
foreach ($row1 as $result) {
?>
<option value="<?php echo $result['id']; ?>"><?php echo htmlspecialchars($result['name']); ?></option>
<?php } ?>
</select>
</div>
<div class="form-group col-md-6">
<label class="form-label">Product Name <span class="text-danger">*</span></label>
<input type="text" name="product_name" id="product_name" class="form-control" placeholder="Product Name" required>
</div>
</div>

<div class="form-row">
<div class="form-group col-md-6">
<label class="form-label">Product Code</label>
<input type="text" name="product_code" id="product_code" class="form-control" placeholder="Product Code">
</div>
<div class="form-group col-md-3">
<label class="form-label">Quantity</label>
<input type="number" name="quantity" id="quantity" class="form-control" placeholder="0" value="0" min="0">
</div>
<div class="form-group col-md-3">
<label class="form-label">Unit Price</label>
<input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control" placeholder="0.00" value="0" min="0">
</div>
</div>

<div class="form-row">
<div class="form-group col-md-12">
<label class="form-label">Description</label>
<textarea name="description" id="description" class="form-control" rows="2" placeholder="Description"></textarea>
</div>
</div>

<div class="form-row">
<div class="form-group col-md-6">
<label class="form-label">Status <span class="text-danger">*</span></label>
<select class="form-control" id="Status" name="Status" required>
<option value="1" selected>Active</option>
<option value="0">Inactive</option>
</select>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
<button type="submit" class="btn btn-danger" id="submit" name="submit">Submit</button>
</div>
</form>
</div>
</div>

<div class="card">
<div class="card-datatable table-responsive" id="custresult"></div>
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
function product_lists() {
    $.ajax({
        type: "POST",
        url: "ajax_files/ajax_assets_product_category_wise.php",
        data: { action: 'view' },
        success: function(data) {
            $('#custresult').html(data);
        }
    });
}

function success_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.success({ title: 'Success', message: 'Product added successfully!', location: isRtl ? 'tl' : 'tr' });
}
function update_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.success({ title: 'Success', message: 'Product updated successfully!', location: isRtl ? 'tl' : 'tr' });
}

$(document).ready(function() {
    product_lists();

    $('#add_button').click(function() {
        $('.modal-title').html("Add <span class='font-weight-light'>Product (Category Wise)</span>");
        $('#action').val("Add");
        $('#id').val('');
        $('#category_id').val('');
        $('#product_name').val('');
        $('#product_code').val('');
        $('#description').val('');
        $('#quantity').val('0');
        $('#unit_price').val('0');
        $('#Status').val('1');
        $('#submit').text('Submit');
    });

    $('#validation-form').on('submit', function(e) {
        e.preventDefault();
        var action = $('#action').val();
        if ($('#validation-form').valid()) {
            $.ajax({
                url: "ajax_files/ajax_assets_product_category_wise.php",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit').attr('disabled', 'disabled');
                    $('#submit').text('Please Wait...');
                },
                success: function(data) {
                    if (data == 1) {
                        if (action == 'Edit') update_toast();
                        else success_toast();
                        $('.insert_frm').modal('hide');
                    }
                    product_lists();
                    $('#submit').attr('disabled', false);
                    $('#submit').text('Submit');
                    $('#action').val("Add");
                }
            });
        }
    });

    $(document).on("click", ".update", function(e) {
        e.preventDefault();
        var id = $(this).attr("data-id");
        $.ajax({
            url: "ajax_files/ajax_assets_product_category_wise.php",
            method: "POST",
            data: { action: 'fetch_record', id: id },
            dataType: "json",
            success: function(data) {
                $('#id').val(data.id);
                $('#category_id').val(data.category_id);
                $('#product_name').val(data.product_name);
                $('#product_code').val(data.product_code);
                $('#description').val(data.description);
                $('#quantity').val(data.quantity);
                $('#unit_price').val(data.unit_price);
                $('#Status').val(data.status);
                $('#action').val('Edit');
                $('#submit').text("Update");
                $('.insert_frm').modal('show');
                $('.modal-title').html("Update <span class='font-weight-light'>Product (Category Wise)</span>");
            }
        });
    });

    $(document).on("click", ".delete", function(e) {
        e.preventDefault();
        var id = $(this).attr("data-id");
        if (confirm('Are you sure you want to delete this product?')) {
            $.ajax({
                url: "ajax_files/ajax_assets_product_category_wise.php",
                method: "POST",
                data: { action: 'delete', id: id },
                success: function() {
                    product_lists();
                }
            });
        }
    });
});
</script>
</body>
</html>
