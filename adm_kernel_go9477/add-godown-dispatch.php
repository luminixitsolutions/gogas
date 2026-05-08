<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "COFO Details";
$Page = "Add-COFO-Details";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php echo ($_GET['id']) ? 'Edit' : 'Add'; ?> COFO Details</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <?php include_once 'header_script.php'; ?>
</head>

<body>
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

            <?php include_once 'top_header.php';
            include_once 'sidebar.php'; ?>

            <div class="layout-container">

                <?php
                $id = $_GET['id'] ?? '';
                $row = [];
                if ($id) {
                    $sql = "SELECT * FROM tbl_godown_dispatch WHERE id='$id'";
                    $row = getRecord($sql);
                }

                if(isset($_POST['submit'])){

    $SrNo = $_POST['SrNo'];
    $DispatchDate = $_POST['DispatchDate'];
    $FranchiseId = $_POST['FranchiseId'];
    $FranchiseName = $_POST['FranchiseName'];
    $VendorName = $_POST['VendorName'];
    $ItemCode = $_POST['ItemCode'];
    $ItemName = $_POST['ItemName'];
    $QtyDispatch = $_POST['QtyDispatch'];
    $SourceIndent = $_POST['SourceIndent'];
    $ViaType = $_POST['ViaType'];
    $Status = $_POST['Status'] ?? 1;

    $CreatedDate = date("Y-m-d H:i:s");
    $ModifiedDate = date("Y-m-d H:i:s");

    if($id == ""){

        $sql = "INSERT INTO tbl_godown_dispatch SET
            SrNo='$SrNo',
            DispatchDate='$DispatchDate',
            FranchiseId='$FranchiseId',
            FranchiseName='$FranchiseName',
            VendorName='$VendorName',
            ItemCode='$ItemCode',
            ItemName='$ItemName',
            QtyDispatch='$QtyDispatch',
            SourceIndent='$SourceIndent',
            ViaType='$ViaType',
            Status='$Status',
            CreatedBy='$user_id',
            CreatedDate='$CreatedDate'
        ";
        $conn->query($sql);

        echo "<script>alert('Dispatch Added Successfully!');window.location.href='view-godown-dispatch.php';</script>";

    } else {

        $sql = "UPDATE tbl_godown_dispatch SET
            SrNo='$SrNo',
            DispatchDate='$DispatchDate',
            FranchiseId='$FranchiseId',
            FranchiseName='$FranchiseName',
            VendorName='$VendorName',
            ItemCode='$ItemCode',
            ItemName='$ItemName',
            QtyDispatch='$QtyDispatch',
            SourceIndent='$SourceIndent',
            ViaType='$ViaType',
            Status='$Status',
            ModifiedBy='$user_id',
            ModifiedDate='$ModifiedDate'
            WHERE id='$id'
        ";
        $conn->query($sql);

        echo "<script>alert('Dispatch Updated Successfully!');window.location.href='view-godown-dispatch.php';</script>";
    }
}

                ?>

                <div class="layout-content">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php echo ($_GET['id']) ? 'Edit' : 'Add'; ?> COFO Details</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        
                                         <div class="form-group col-md-4">
                                            <label class="form-label">Franchise</label>
                                            <select class="select2-demo form-control" name="FrId" id="FrId" onchange="getFrDetails(this.value)">
                                                <option selected="" value="all">All</option>
                                                <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND OwnFranchise IN(1,3) ORDER BY ShopName";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['FrId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="DispatchDate" class="form-control" value="<?php echo $row['DispatchDate']; ?>" required>
        </div>

                                       <div class="form-group col-md-4">
            <label class="form-label">Vendor Name</label>
            <input type="text" name="VendorName" class="form-control" value="<?php echo $row['VendorName']; ?>" required>
        </div>

        <div class="form-group col-md-3">
            <label class="form-label">Item Code</label>
            <input type="text" name="ItemCode" class="form-control" value="<?php echo $row['ItemCode']; ?>" required>
        </div>

        <div class="form-group col-md-5">
            <label class="form-label">Item Name</label>
            <input type="text" name="ItemName" class="form-control" value="<?php echo $row['ItemName']; ?>" required>
        </div>

        <div class="form-group col-md-3">
            <label class="form-label">Quantity Dispatch</label>
            <input type="number" name="QtyDispatch" class="form-control" value="<?php echo $row['QtyDispatch']; ?>" required>
        </div>

        <div class="form-group col-md-4">
            <label class="form-label">Source Indent</label>
            <input type="text" name="SourceIndent" class="form-control" value="<?php echo $row['SourceIndent']; ?>" required>
        </div>

        <div class="form-group col-md-3">
            <label class="form-label">Via</label>
            <select name="ViaType" class="form-control" required>
                <option value="Courier" <?php if($row['ViaType']=="Courier") echo "selected"; ?>>Courier</option>
                <option value="Self" <?php if($row['ViaType']=="Self") echo "selected"; ?>>Self</option>
            </select>
        </div>

        <div class="form-group col-md-2">
            <label class="form-label">Status</label>
            <select name="Status" class="form-control">
                <option value="1" <?php if ($row['Status']=='1') echo 'selected'; ?>>Active</option>
                <option value="0" <?php if ($row['Status']=='0') echo 'selected'; ?>>Inactive</option>
            </select>
        </div>

                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary mt-3">Submit</button>
                                </form>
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
</body>
</html>
<script>
    function getFrDetails(id){
         var action = "getCustDetails";
            $.ajax({
                url: "ajax_files/ajax_customer_account.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                dataType:"json",  
                success: function(data) {
                     $('#OutletID').val(data.CustomerId);  
                     $('#OutletName').val(data.ShopName);  
                }
            });
    }
</script>