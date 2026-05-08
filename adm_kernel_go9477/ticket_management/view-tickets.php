<?php 
session_start();
include_once '../config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Tickets";
$Page = "View-Tickets";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | View Ticket List</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<?php include_once 'header_script.php'; ?>
</head>
<body>

<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

<?php include_once 'top_header.php'; include_once 'ticket-sidebar.php'; ?>

<div class="layout-container">

<?php
if($_REQUEST["action"]=="delete") {
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_tickets WHERE id = '$id'";
  $conn->query($sql11);
  ?>
    <script>
      alert("Deleted Successfully!");
      window.location.href="view-tickets.php";
    </script>
  <?php 
}

if($_REQUEST["action"]=="reopen") {
  $id = $_REQUEST["id"];
  $date = date('Y-m-d H:i:s');

  // update ticket status and track who reopened
  $sqlUp = "UPDATE tbl_tickets 
            SET status='open', 
                reopened_by='$user_id', 
                reopened_at='$date',
                updated_at='$date' 
            WHERE id='$id'";
  $conn->query($sqlUp);

  // log into ticket actions
  $sqlIns = "INSERT INTO tbl_ticket_actions
             (ticket_id, action_by, action_type, status, remarks, created_at)
             VALUES('$id', '$user_id', 'reopen', 'open', 'Ticket reopened', '$date')";
  $conn->query($sqlIns);

  echo "<script>alert('Ticket Reopened Successfully!');window.location.href='view-tickets.php';</script>";
}
?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View Ticket List
    <?php if(in_array("14", $Options)) {?>   
<span style="float: right;">
<a href="add-ticket.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Raise Ticket</a></span><?php } ?>
</h4>

<div class="card" style="padding: 10px;">

<div id="accordion2">
<div class="card mb-2">
    <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
        <div class="" style="padding:5px;">
            <form id="validation-form" method="post" enctype="multipart/form-data" action="">
              <div class="form-row">
                <!-- Filter by Department -->
                <div class="form-group col-md-4">
                  <label class="form-label">Department</label>
                  <select class="form-control" name="DeptId" id="DeptId">
                    <option value="all">All</option>
                    <?php 
                      $sqlDept = "SELECT * FROM tbl_departments WHERE Status=1 ORDER BY Name";
                      $rowDept = getList($sqlDept);
                      foreach($rowDept as $d) {
                    ?>
                      <option value="<?php echo $d['id'];?>" 
                        <?php if($_POST["DeptId"] == $d['id']) echo "selected"; ?>>
                        <?php echo $d['Name']; ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <!-- From Date -->
                <div class="form-group col-md-3">
                  <label class="form-label">From Date</label>
                  <input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
                </div>
                <!-- To Date -->
                <div class="form-group col-md-3">
                  <label class="form-label">To Date</label>
                  <input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
                </div>
                <input type="hidden" name="Search" value="Search">
                <div class="form-group col-md-1" style="padding-top:25px;">
                  <button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
                </div>
                <?php if(isset($_POST['Search'])) { ?>
                <div class="form-group col-md-1" style="padding-top:25px;">
                  <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block">X</a>
                </div>
                <?php } ?>
              </div>
            </form>
        </div>
    </div>
</div>
</div>

<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
  <thead>
    <tr>
      <th>#</th>
      <th>Action</th>
      <th>Ticket No</th>
      <th>Subject</th>
      <th>Department</th>
      <th>Priority</th>
      <th>Created By</th>
      <th>Created Date</th>
      <th>Last Action By</th>
      <th>Last Action Date</th>
      <th>Last Action</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
<?php
$i=1;
$sql = "SELECT t.*, u.Fname AS CreatedByName, d.Name AS DeptName 
        FROM tbl_tickets t
        LEFT JOIN tbl_users u ON u.id=t.created_by
        LEFT JOIN tbl_departments d ON d.id=t.department_id
        WHERE 1";

if (!empty($_POST['DeptId']) && $_POST['DeptId'] != 'all') {
  $DeptId = $_POST['DeptId'];
  $sql .= " AND t.department_id='$DeptId'";
}
if (!empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
  $from = $_POST['FromDate'];
  $to   = $_POST['ToDate'];
  $sql .= " AND DATE(t.created_at) BETWEEN '$from' AND '$to'";
}
$sql .= " ORDER BY t.created_at DESC";

$rows = getList($sql);
foreach($rows as $ticket) {
    // get last action
    $sql3 = "SELECT a.*, u.Fname, u.Lname 
             FROM tbl_ticket_actions a 
             LEFT JOIN tbl_users u ON u.id=a.action_by 
             WHERE a.ticket_id='".$ticket['id']."' 
             ORDER BY a.id DESC LIMIT 1";
    $row3 = getRecord($sql3);

    // background color by status
    if($ticket['status']=='in_progress'){
        $bcolor = "background-color: #fbc889;";
    } else if($ticket['status']=='resolved'){
        $bcolor = "background-color: #69f769;";
    } else if($ticket['status']=='closed'){
        $bcolor = "background-color: #f98d8d;";
    } else {
        $bcolor = "";
    }
?>
  <tr style="<?php echo $bcolor;?>">
    <td><?php echo $i; ?></td>
    <td>
  <a href="javascript:void(0)" 
     onclick="openTicket(<?php echo $ticket['id']; ?>)" 
     class="btn btn-primary btn-finish" 
     style="padding:0.5px 1rem">Open</a>

  <?php if($ticket['status']=='resolved' || $ticket['status']=='closed'){ ?>
    <a href="?action=reopen&id=<?php echo $ticket['id']; ?>" 
       class="btn btn-warning btn-finish" 
       style="padding:0.5px 1rem"
       onclick="return confirm('Are you sure you want to reopen this ticket?');">
       Reopen
    </a>
  <?php } ?>
</td>

    <td><?php echo $ticket['ticket_no']; ?></td>
    <td><?php echo $ticket['subject']; ?></td>
    <td><?php echo $ticket['DeptName']; ?></td>
    <td><?php echo ucfirst($ticket['priority']); ?></td>
    <td><?php echo $ticket['CreatedByName']; ?></td>
    <td><?php echo date("d/m/Y", strtotime($ticket['created_at'])); ?></td>
    <td><?php echo $row3['Fname']." ".$row3['Lname']; ?></td>
    <td><?php echo ($row3['created_at']) ? date("d/m/Y", strtotime($row3['created_at'])) : "-"; ?></td>
    <td><?php echo $row3['action_type']." - ".$row3['remarks']; ?></td>
    <td><?php echo ucfirst($ticket['status']); ?></td>
  </tr>
<?php $i++; } ?>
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
        buttons: ['excelHtml5']
    });
});
function openTicket(id) {
    setTimeout(function() {
        window.open(
            'take-ticket-action.php?id=' + id, 'ticketWindow',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=800, height=800,left=250,top=50,right=50'
        );
    }, 1);
}
</script>
</body>
</html>
