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
    $sql = "SELECT * FROM tbl_cofo_details WHERE id='$id'";
    $row = getRecord($sql);
    $FrId = $row['FrId'];
}

if (isset($_POST['submit'])) {

     $ApproveDate = addslashes(trim($_POST["ApproveDate"]));
     $MannagerComment = addslashes(trim($_POST["MannagerComment"]));
     $ManagerStatus = addslashes(trim($_POST["ManagerStatus"]));
     $FrType = addslashes(trim($_POST["FrType"]));
     $query2 = "UPDATE tbl_cofo_details SET ApproveDate='$ApproveDate',ApproveComments='$MannagerComment',ApproveStatus='$ManagerStatus',ApproveBy='$user_id' WHERE id = '$id'";
  $conn->query($query2);
  
  if($FrType == 4){
            $sql = "UPDATE tbl_users SET cofofr=1,ModifiedDate='$CreatedDate',ModifiedBy='$user_id' WHERE UnderFrId='$FrId' AND Roll NOT IN (1,5,55,9,22,23,63,3)";
            if (!$conn->query($sql)) {
                throw new Exception("Error updating cofofr: " . $conn->error);
            }
        }
        
  echo "<script>window.location.href='pending-cofo-details.php';</script>";

    
}

                ?>

                <div class="layout-content">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Approve COFO Details</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        
                                        
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Outlet ID</label>
                                            <input type="text" name="OutletID" id="OutletID" class="form-control" value="<?php echo $row['OutletID']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="form-label">Outlet Name</label>
                                            <input type="text" name="OutletName" id="OutletName" class="form-control" value="<?php echo $row['OutletName']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Avg Month Sales</label>
                                            <input type="text" name="Last6MonthSales" id="Last6MonthSales" class="form-control" value="<?php echo $row['Last6MonthSales']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Franchise Type</label>
                                           <select class="form-control" name="FrType" id="FrType">
                                              
                                                <?php 
  $sql12 = "SELECT * FROM tbl_fr_model WHERE Status='1' AND id='".$row['FrType']."' ORDER BY id";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($row['FrType']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">30% Share</label>
                                            <input type="text" name="Share30Per" id="Share30Per" class="form-control" value="<?php echo $row['Share30Per']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">COFO Conversion Date</label>
                                            <input type="date" name="COFODate" class="form-control" value="<?php echo $row['COFODate']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Cofo Partner Name</label>
                                            <input type="text" name="PartnerName" class="form-control" value="<?php echo $row['PartnerName']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Contact Number</label>
                                            <input type="text" name="ContactNumber" class="form-control" value="<?php echo $row['ContactNumber']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Rent</label>
                                            <input type="number" name="Rent" id="Rent" class="form-control" value="<?php echo $row['Rent']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Franchise Fee / Non Refundable Deposit</label>
                                            <input type="number" name="FranchiseFee" class="form-control" value="<?php echo $row['FranchiseFee']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Refundable Deposit</label>
                                            <input type="number" name="RefundableDeposit" class="form-control" value="<?php echo $row['RefundableDeposit']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Total</label>
                                            <input type="number" name="Total" class="form-control" value="<?php echo $row['Total']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Minimum Gurantee</label>
                                            <input type="number" name="MinimumGaurantee" id="MinimumGaurantee" class="form-control" value="<?php echo $row['MinimumGaurantee']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Revenue Share Menu Based %</label>
                                            <input type="text" name="RevenueShareMenuPer" class="form-control" value="<?php echo $row['RevenueShareMenuPer']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Revenue Share Super Market %</label>
                                            <input type="text" name="RevenueShareSuperPercent" class="form-control" value="<?php echo $row['RevenueShareSuperPercent']; ?>" readonly>
                                        </div>

                                        <!--<div class="form-group col-md-3">
                                            <label class="form-label">Payout %</label>
                                            <input type="text" name="PayoutPercent" class="form-control" value="<?php echo $row['PayoutPercent']; ?>">
                                        </div>-->

                                       
                                        
                                        
                                        <div class="form-group col-md-3">
<label class="form-label">Account No </label>
<input type="text" name="AccountNumber" id="AccountNo" class="form-control" placeholder="" value="<?php echo $row7["AccountNo"]; ?>" oninput="getBankDetails()" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">IFSC Code </label>
<input type="text" name="IFSCCode" id="IfscCode" class="form-control" placeholder="" value="<?php echo $row7["IfscCode"]; ?>" oninput="getBankDetails()" readonly>
<div class="clearfix"></div>
</div>


                                    
                                       <div class="form-group col-md-3">
<label class="form-label">Bank Holder Name </label>
<input type="text" name="AccountName" id="AccountName" class="form-control" placeholder="" value="<?php echo $row7["AccountName"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Bank Name </label>
<input type="text" name="BankName" id="BankName" class="form-control" placeholder="" value="<?php echo $row7["BankName"]; ?>" readonly>
<div class="clearfix"></div>
</div>



<div class="form-group col-md-3">
<label class="form-label">Branch </label>
<input type="text" name="Branch" id="Branch" class="form-control" placeholder="" value="<?php echo $row7["Branch"]; ?>" readonly>
<div class="clearfix"></div>
</div>



                                     

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Payout Cycle</label>
                                            <input type="text" name="PayoutCycle" class="form-control" value="<?php echo $row['PayoutCycle']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">PAN Card Number</label>
                                            <input type="text" name="PanCardNo" class="form-control" value="<?php echo $row['PanCardNo']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">PAN Card</label>
                                         
                                            <input type="hidden" name="OldPANCard" value="<?php echo $row['PANCard']; ?>" >
                                            <?php if ($row['PANCard']) { ?>
                                                <a href="../cofo_files/<?php echo $row['PANCard']; ?>" target="_blank">View Existing</a>
                                            <?php } ?>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Bank Proof</label>
                                          
                                            <input type="hidden" name="OldBankProof" value="<?php echo $row['BankProof']; ?>">
                                            <?php if ($row['BankProof']) { ?>
                                                <a href="../cofo_files/<?php echo $row['BankProof']; ?>" target="_blank">View Existing</a>
                                            <?php } ?>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Agreement Status</label>
                                            <select name="Status" class="form-control" disabled>
                                                <option value="1" <?php if ($row['Status'] == '1') echo 'selected'; ?>>Done</option>
                                                <option value="0" <?php if ($row['Status'] == '0') echo 'selected'; ?>>Pending</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Deposite Received</label>
                                            <input type="text" name="DepositeReceived" class="form-control" value="<?php echo $row['DepositeReceived']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Deposite Received Details</label>
                                            <input type="text" name="DepositeReceivedDetails" class="form-control" value="<?php echo $row['DepositeReceivedDetails']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Approve Date <span class="text-danger">*</span></label>
                                            <input type="date" name="ApproveDate" class="form-control"
                                                placeholder="" value="<?php echo date('Y-m-d'); ?>" required readonly>
                                            <div class="clearfix"></div>
                                        </div>

 <div class="form-group col-md-3">
                                            <label class="form-label">Status <span class="text-danger">*</span></label>
                                            <select class="form-control" id="ManagerStatus" name="ManagerStatus" required="">
                                                <option selected="" disabled="" value="">Select Status</option>
                                                <option value="1" <?php if($row7["AdminStatus"]=='1') {?> selected
                                                    <?php } ?>>Approved</option>
                                                <option value="0" <?php if($row7["AdminStatus"]=='0') {?> selected
                                                    <?php } ?>>Pending</option>
                                                    <option value="2" <?php if($row7["AdminStatus"]=='2') {?> selected
                                                    <?php } ?>>Reject</option>
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
 <div class="form-group col-md-12">
                                            <label class="form-label">Comment</label>
                                            <textarea name="MannagerComment" class="form-control"
                                                placeholder=""><?php echo $row7["AdminComment"]; ?></textarea>
                                            <div class="clearfix"></div>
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
        calculateLastSixMonthSales(id);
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
                     $('#Rent').val((data.MonthlyRent * 150) / 100);
                     
                     var Share30Per = $('#Share30Per').val();
                     var Rent = $('#Rent').val();
                     if(Number(Share30Per) > Number(Rent)){
                         $('#MinimumGaurantee').val(Share30Per);
                     }
                     else{
                         $('#MinimumGaurantee').val(Rent);
                     }
                     
                }
            });
    }
    
    function calculateLastSixMonthSales(frid){
        var action = "getLastSixMonthSales";
            $.ajax({
                url: "ajax_files/ajax_customer_account.php",
                method: "POST",
                data: {
                    action: action,
                    frid: frid
                },
                success: function(data) {
                    console.log(data);
                    // Convert response to number
            let sales = parseFloat(data) || 0;

            // Set Last 6 Month Sales
           $('#Last6MonthSales').val(Math.round(sales / 6));

            // Calculate 30% Share
            let share30 = ((sales / 6) * 30) / 100;

            // Set 30% Share field
            $('#Share30Per').val(Math.round(share30));
                }
            });
    }
    
    function getBankDetails(){
     showLoader();
  var AccountNo = $('#AccountNo').val();
  var IfscCode = $('#IfscCode').val();
   var action = "BankAccountVerify";
   $.ajax({
        url: "ajax_files/ajax_api.php",
        method: "POST",
        data: {
            action: action,
            AccountNo: AccountNo,
            IfscCode:IfscCode
        },
        dataType: "json",
        success: function(data) {
            console.log("Response:", data); 
           hideLoader();
            
            if (data.account_status === 'VALID') {
                 $('#BankName').val(data.bank_name);
                 $('#AccountName').val(data.name_at_bank);
                 $('#Branch').val(data.branch);
                
            } else {
                // alert("Failed to send OTP: " + (data.message || "Unknown error"));
            }
        },
        error: function(xhr, status, error) {
            hideLoader();
            console.error("AJAX Error:", error);
            alert("An error occurred while sending OTP. Please try again.");
        }
    });
}
</script>