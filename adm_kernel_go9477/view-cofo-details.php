<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "COFO Details";
$Page = "View-COFO-Details";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> - View COFO Details</title>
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

<?php
// Delete record
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sqlDel = "DELETE FROM tbl_cofo_details WHERE id = '$id'";
  $conn->query($sqlDel);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-cofo-details.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View COFO Details
    <?php if(in_array("14", $Options)) {?>   
    <span style="float: right;">
    <a href="add-cofo-details.php" class="btn btn-secondary btn-round">
      <i class="ion ion-md-add mr-2"></i> Add New
    </a>
    </span>
    <?php } ?>
</h4>

<div class="card" style="padding: 10px;">

<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
  <thead>
    <tr>

      <?php if(in_array("10", $Options) || in_array("11", $Options)) { ?>
      <th>Action</th>
      <?php } ?>

      <th>Business Head Status</th>
      <th>FrId</th>
      <th>Outlet ID</th>
      <th>Outlet Name</th>
      <th>Partner Name</th>
      <th>Contact</th>
      
      <th>Last 6 Month Sales</th>
      <th>30% Share</th>
      <th>Rent</th>
      <th>Minimum Guarantee</th>

      <th>Revenue Share Menu %</th>
      <th>Revenue Share Super %</th>

      <th>Franchise Fee</th>
      <th>Refundable Deposit</th>
      <th>Total</th>

      <th>COFO Date</th>

      <th>Bank Holder Name</th>
      <th>Bank Name</th>
      <th>Account No.</th>
      <th>IFSC</th>
      <th>Branch</th>

      <th>PAN Card No</th>
      <th>PAN Card</th>
      <th>Bank Proof</th>

      <th>Payout Cycle</th>

      <th>Deposit Received</th>
      <th>Deposit Received Details</th>

      <th>Agreement Status</th>

    </tr>
  </thead>

  <tbody>
    <?php 
    $sql = "SELECT * FROM tbl_cofo_details ORDER BY id DESC";
    $rows = getList($sql);
    foreach($rows as $result){ ?>
    <tr>

      <?php if(in_array("10", $Options) || in_array("11", $Options)) { ?>
      <td>
        <?php if(in_array("10", $Options)){?>
        <a href="add-cofo-details.php?id=<?php echo $result['id']; ?>" title="Edit">
          <i class="lnr lnr-pencil mr-2"></i>
        </a>
        <?php } if(in_array("11", $Options)){?>
        &nbsp;&nbsp;
        <a onClick="return confirm('Are you sure you want to delete this record?');" 
           href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $result['id']; ?>&action=delete">
           <i class="lnr lnr-trash text-danger"></i>
        </a>
        <?php } ?>
      </td>
      <?php } ?>

      <td><a href="approve-cofo-details.php?id=<?php echo $result['id'];?>">Pending By Anup Aswani</a></td>
      <td><?php echo $result['FrId']; ?></td>
      <td><?php echo $result['OutletID']; ?></td>
      <td><?php echo $result['OutletName']; ?></td>
      <td><?php echo $result['PartnerName']; ?></td>
      <td><?php echo $result['ContactNumber']; ?></td>

      <td><?php echo number_format($result['Last6MonthSales'],2); ?></td>
      <td><?php echo number_format($result['Share30Per'],2); ?></td>
      <td><?php echo number_format($result['Rent'],2); ?></td>
      <td><?php echo number_format($result['MinimumGaurantee'],2); ?></td>

      <td><?php echo $result['RevenueShareMenuPer']; ?></td>
      <td><?php echo $result['RevenueShareSuperPercent']; ?></td>

      <td><?php echo number_format($result['FranchiseFee'],2); ?></td>
      <td><?php echo number_format($result['RefundableDeposit'],2); ?></td>
      <td><?php echo number_format($result['Total'],2); ?></td>

      <td><?php echo $result['COFODate']; ?></td>

      <td><?php echo $result['AccountName']; ?></td>
      <td><?php echo $result['BankName']; ?></td>
      <td><?php echo $result['AccountNumber']; ?></td>
      <td><?php echo $result['IFSCCode']; ?></td>
      <td><?php echo $result['Branch']; ?></td>

      <td><?php echo $result['PanCardNo']; ?></td>

      <td>
        <?php if($result['PANCard']){ ?>
          <a href="../cofo_files/<?php echo $result['PANCard']; ?>" target="_blank">View</a>
        <?php } ?>
      </td>

      <td>
        <?php if($result['BankProof']){ ?>
          <a href="../cofo_files/<?php echo $result['BankProof']; ?>" target="_blank">View</a>
        <?php } ?>
      </td>

      <td><?php echo $result['PayoutCycle']; ?></td>

      <td><?php echo $result['DepositeReceived']; ?></td>
      <td><?php echo $result['DepositeReceivedDetails']; ?></td>

      <td>
        <?php 
        if($result['Status']=='1'){ 
          echo "<span style='color:green;'>Done</span>";
        } else { 
          echo "<span style='color:red;'>Pending</span>";
        } ?>
      </td>

    </tr>
    <?php } ?>
  </tbody>
</table>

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

<script type="text/javascript">
$(document).ready(function() {
  $('#example').DataTable({
    "scrollX": true,
    dom: 'Bfrtip',
    buttons: [
      'excelHtml5'
    ]
  });
});
</script>

</body>
</html>
