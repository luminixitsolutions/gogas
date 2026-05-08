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
}

if (isset($_POST['submit'])) {

    $FrId = addslashes(trim($_POST['FrId']));
    $OutletID = addslashes(trim($_POST['OutletID']));
    $OutletName = addslashes(trim($_POST['OutletName']));
    $Last6MonthSales = addslashes(trim($_POST['Last6MonthSales']));
    $Share30Per = addslashes(trim($_POST['Share30Per']));
    $COFODate = addslashes(trim($_POST['COFODate']));
    $PartnerName = addslashes(trim($_POST['PartnerName']));
    $ContactNumber = addslashes(trim($_POST['ContactNumber']));
    $FranchiseFee = addslashes(trim($_POST['FranchiseFee']));
    $RefundableDeposit = addslashes(trim($_POST['RefundableDeposit']));
    $Total = addslashes(trim($_POST['Total']));
    $Rent = addslashes(trim($_POST['Rent']));
    $MinimumGaurantee = addslashes(trim($_POST['MinimumGaurantee']));
    $RevenueShareMenuPer = addslashes(trim($_POST['RevenueShareMenuPer']));
    $RevenueShareSuperPercent = addslashes(trim($_POST['RevenueShareSuperPercent']));
    $FrType = addslashes(trim($_POST['FrType']));
    
    $PartnerName2 = addslashes(trim($_POST['PartnerName2']));
    $ContactNumber2 = addslashes(trim($_POST['ContactNumber2']));
    $PartnerName3 = addslashes(trim($_POST['PartnerName3']));
    $ContactNumber3 = addslashes(trim($_POST['ContactNumber3']));
    $PartnerName4 = addslashes(trim($_POST['PartnerName4']));
    $ContactNumber4 = addslashes(trim($_POST['ContactNumber4']));
    $PartnerName5 = addslashes(trim($_POST['PartnerName5']));
    $ContactNumber5 = addslashes(trim($_POST['ContactNumber5']));

    $BankName = addslashes(trim($_POST['BankName']));
    $AccountNumber = addslashes(trim($_POST['AccountNumber']));
    $IFSCCode = addslashes(trim($_POST['IFSCCode']));
    $AccountName = addslashes(trim($_POST['AccountName']));
    $Branch = addslashes(trim($_POST['Branch']));

    $PANCard = $_POST['OldPANCard'] ?? '';
    $BankProof = $_POST['OldBankProof'] ?? '';

    $PayoutCycle = addslashes(trim($_POST['PayoutCycle']));
    $PanCardNo = addslashes(trim($_POST['PanCardNo']));
    $DepositeReceived = addslashes(trim($_POST['DepositeReceived']));
    $DepositeReceivedDetails = addslashes(trim($_POST['DepositeReceivedDetails']));

    $CreatedDate = date('Y-m-d');
    $ModifiedDate = date('Y-m-d H:i:s');
    $Status = $_POST['Status'] ?? 1;

    // Uploads
    $uploadDir = '../cofo_files/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!empty($_FILES['PANCard']['name'])) {
        $ext = strtolower(pathinfo($_FILES['PANCard']['name'], PATHINFO_EXTENSION));
        $filename = 'PAN_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['PANCard']['tmp_name'], $uploadDir . $filename);
        $PANCard = $filename;
    }

    if (!empty($_FILES['BankProof']['name'])) {
        $ext = strtolower(pathinfo($_FILES['BankProof']['name'], PATHINFO_EXTENSION));
        $filename2 = 'BANK_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['BankProof']['tmp_name'], $uploadDir . $filename2);
        $BankProof = $filename2;
    }

    if ($id == '') {

        $sql = "INSERT INTO tbl_cofo_details SET 
            FrId='$FrId',
            OutletID='$OutletID',
            OutletName='$OutletName',
            Last6MonthSales='$Last6MonthSales',
            Share30Per='$Share30Per',
            COFODate='$COFODate',
            PartnerName='$PartnerName',
            ContactNumber='$ContactNumber',
            FranchiseFee='$FranchiseFee',
            RefundableDeposit='$RefundableDeposit',
            Total='$Total',
            Rent='$Rent',
            MinimumGaurantee='$MinimumGaurantee',
            RevenueShareMenuPer='$RevenueShareMenuPer',
            RevenueShareSuperPercent='$RevenueShareSuperPercent',
            BankName='$BankName',
            AccountNumber='$AccountNumber',
            IFSCCode='$IFSCCode',
            AccountName='$AccountName',
            Branch='$Branch',
            PANCard='$PANCard',
            BankProof='$BankProof',
            PayoutCycle='$PayoutCycle',
            PanCardNo='$PanCardNo',
            DepositeReceived='$DepositeReceived',
            DepositeReceivedDetails='$DepositeReceivedDetails',
            CreatedBy='$user_id',
            CreatedDate='$CreatedDate',
            Status='$Status',FrType='$FrType',PartnerName2='$PartnerName2',ContactNumber2='$ContactNumber2',PartnerName3='$PartnerName3',ContactNumber3='$ContactNumber3'
            ,PartnerName4='$PartnerName4',ContactNumber4='$ContactNumber4',PartnerName5='$PartnerName5',ContactNumber5='$ContactNumber5'";

        $conn->query($sql);
        echo "<script>alert('COFO Details Added Successfully!');window.location.href='view-cofo-details.php';</script>";

    } else {

        $sql = "UPDATE tbl_cofo_details SET 
            FrId='$FrId',
            OutletID='$OutletID',
            OutletName='$OutletName',
            Last6MonthSales='$Last6MonthSales',
            Share30Per='$Share30Per',
            COFODate='$COFODate',
            PartnerName='$PartnerName',
            ContactNumber='$ContactNumber',
            FranchiseFee='$FranchiseFee',
            RefundableDeposit='$RefundableDeposit',
            Total='$Total',
            Rent='$Rent',
            MinimumGaurantee='$MinimumGaurantee',
            RevenueShareMenuPer='$RevenueShareMenuPer',
            RevenueShareSuperPercent='$RevenueShareSuperPercent',
            BankName='$BankName',
            AccountNumber='$AccountNumber',
            IFSCCode='$IFSCCode',
            AccountName='$AccountName',
            Branch='$Branch',
            PANCard='$PANCard',
            BankProof='$BankProof',
            PayoutCycle='$PayoutCycle',
            PanCardNo='$PanCardNo',
            DepositeReceived='$DepositeReceived',
            DepositeReceivedDetails='$DepositeReceivedDetails',
            ModifiedBy='$user_id',
            ModifiedDate='$ModifiedDate',
            Status='$Status',FrType='$FrType',PartnerName2='$PartnerName2',ContactNumber2='$ContactNumber2',PartnerName3='$PartnerName3',ContactNumber3='$ContactNumber3'
            ,PartnerName4='$PartnerName4',ContactNumber4='$ContactNumber4',PartnerName5='$PartnerName5',ContactNumber5='$ContactNumber5'
            WHERE id='$id'";

        $conn->query($sql);
        echo "<script>alert('COFO Details Updated Successfully!');window.location.href='view-cofo-details.php';</script>";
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
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND OwnFranchise IN(1,3,2,4) ORDER BY ShopName";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['FrId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Outlet ID</label>
                                            <input type="text" name="OutletID" id="OutletID" class="form-control" value="<?php echo $row['OutletID']; ?>" required>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="form-label">Outlet Name</label>
                                            <input type="text" name="OutletName" id="OutletName" class="form-control" value="<?php echo $row['OutletName']; ?>" required>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Avg Month Sales</label>
                                            <input type="text" name="Last6MonthSales" id="Last6MonthSales" class="form-control" value="<?php echo $row['Last6MonthSales']; ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Franchise Type</label>
                                           <select class="form-control" name="FrType" id="FrType">
                                                <option selected="" value="" disabled>select</option>
                                                <?php 
  $sql12 = "SELECT * FROM tbl_fr_model WHERE Status='1' AND id IN(2,4) ORDER BY id";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($row['FrType']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">30% Share</label>
                                            <input type="text" name="Share30Per" id="Share30Per" class="form-control" value="<?php echo $row['Share30Per']; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Conversion Date</label>
                                            <input type="date" name="COFODate" class="form-control" value="<?php echo $row['COFODate']; ?>" required>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Partner Name</label>
                                            <input type="text" name="PartnerName" class="form-control" value="<?php echo $row['PartnerName']; ?>" required>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Contact Number</label>
                                            <input type="text" name="ContactNumber" class="form-control" value="<?php echo $row['ContactNumber']; ?>" required>
                                        </div>
                                        
                                        <?php for($i=2;$i<=5;$i++){?>
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Partner Name <?php echo $i;?></label>
                                            <input type="text" name="PartnerName<?php echo $i;?>" class="form-control" value="<?php echo $row['PartnerName'.$i]; ?>" >
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Contact Number <?php echo $i;?></label>
                                            <input type="text" name="ContactNumber<?php echo $i;?>" class="form-control" value="<?php echo $row['ContactNumber'.$i]; ?>" >
                                        </div>
                                        <?php } ?>
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Rent</label>
                                            <input type="number" name="Rent" id="Rent" class="form-control" value="<?php echo $row['Rent']; ?>">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Franchise Fee / Non Refundable Deposit</label>
                                            <input type="number" name="FranchiseFee" class="form-control" value="<?php echo $row['FranchiseFee']; ?>">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Refundable Deposit</label>
                                            <input type="number" name="RefundableDeposit" class="form-control" value="<?php echo $row['RefundableDeposit']; ?>">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Total</label>
                                            <input type="number" name="Total" class="form-control" value="<?php echo $row['Total']; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Minimum Gurantee</label>
                                            <input type="number" name="MinimumGaurantee" id="MinimumGaurantee" class="form-control" value="<?php echo $row['MinimumGaurantee']; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Revenue Share Menu Based %</label>
                                            <input type="text" name="RevenueShareMenuPer" class="form-control" value="<?php echo $row['RevenueShareMenuPer']; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Revenue Share Super Market %</label>
                                            <input type="text" name="RevenueShareSuperPercent" class="form-control" value="<?php echo $row['RevenueShareSuperPercent']; ?>">
                                        </div>

                                        <!--<div class="form-group col-md-3">
                                            <label class="form-label">Payout %</label>
                                            <input type="text" name="PayoutPercent" class="form-control" value="<?php echo $row['PayoutPercent']; ?>">
                                        </div>-->

                                       
                                        
                                        
                                        <div class="form-group col-md-3">
<label class="form-label">Account No </label>
<input type="text" name="AccountNumber" id="AccountNo" class="form-control" placeholder="" value="<?php echo $row7["AccountNo"]; ?>" oninput="getBankDetails()" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">IFSC Code </label>
<input type="text" name="IFSCCode" id="IfscCode" class="form-control" placeholder="" value="<?php echo $row7["IfscCode"]; ?>" oninput="getBankDetails()" required>
<div class="clearfix"></div>
</div>


                                    
                                       <div class="form-group col-md-3">
<label class="form-label">Bank Holder Name </label>
<input type="text" name="AccountName" id="AccountName" class="form-control" placeholder="" value="<?php echo $row7["AccountName"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Bank Name </label>
<input type="text" name="BankName" id="BankName" class="form-control" placeholder="" value="<?php echo $row7["BankName"]; ?>" required>
<div class="clearfix"></div>
</div>



<div class="form-group col-md-3">
<label class="form-label">Branch </label>
<input type="text" name="Branch" id="Branch" class="form-control" placeholder="" value="<?php echo $row7["Branch"]; ?>">
<div class="clearfix"></div>
</div>



                                     

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Payout Cycle</label>
                                            <input type="text" name="PayoutCycle" class="form-control" value="<?php echo $row['PayoutCycle']; ?>">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">PAN Card Number</label>
                                            <input type="text" name="PanCardNo" class="form-control" value="<?php echo $row['PanCardNo']; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Upload PAN Card</label>
                                            <input type="file" name="PANCard" class="form-control">
                                            <input type="hidden" name="OldPANCard" value="<?php echo $row['PANCard']; ?>">
                                            <?php if ($row['PANCard']) { ?>
                                                <a href="../cofo_files/<?php echo $row['PANCard']; ?>" target="_blank">View Existing</a>
                                            <?php } ?>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Upload Bank Proof</label>
                                            <input type="file" name="BankProof" class="form-control">
                                            <input type="hidden" name="OldBankProof" value="<?php echo $row['BankProof']; ?>">
                                            <?php if ($row['BankProof']) { ?>
                                                <a href="../cofo_files/<?php echo $row['BankProof']; ?>" target="_blank">View Existing</a>
                                            <?php } ?>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Agreement Status</label>
                                            <select name="Status" class="form-control">
                                                <option value="1" <?php if ($row['Status'] == '1') echo 'selected'; ?>>Done</option>
                                                <option value="0" <?php if ($row['Status'] == '0') echo 'selected'; ?>>Pending</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Deposite Received</label>
                                            <input type="text" name="DepositeReceived" class="form-control" value="<?php echo $row['DepositeReceived']; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-12">
                                            <label class="form-label">Deposite Received Details</label>
                                            <input type="text" name="DepositeReceivedDetails" class="form-control" value="<?php echo $row['DepositeReceivedDetails']; ?>">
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