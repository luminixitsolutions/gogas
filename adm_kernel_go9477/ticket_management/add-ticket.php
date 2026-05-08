<?php 
session_start();
include_once '../config.php';
include_once '../auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Task";
$Page = "Add-Task";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Ticket
    </title>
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
$id = $_GET['id'] ?? 0;
$sql7 = "SELECT * FROM tbl_tickets WHERE id='$id'";
$row7 = getRecord($sql7);

if (isset($_POST['submit'])) {
    $Subject       = $_POST['Subject'];
    $DepartmentId  = $_POST['DepartmentId'];
    $Priority      = $_POST['Priority'];
    $Description   = $_POST['Description'];
    $CreatedBy     = $user_id; 
    $date          = date('Y-m-d H:i:s');

    // If editing → use existing Ticket No
    if($id){
        $TicketNo = $row7['ticket_no'];
    } else {
        // Generate Ticket No
        function generateTicketNo($conn) {
            do {
                $ticketNo = "TKT" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
                $sql = "SELECT id FROM tbl_tickets WHERE ticket_no='$ticketNo'";
                $result = $conn->query($sql);
            } while ($result->num_rows > 0);
            return $ticketNo;
        }
        $TicketNo = generateTicketNo($conn);
    }

    // ✅ Create ticket folder if not exists
    $ticketFolder = "../../ticketfiles/".$TicketNo."/";
    if (!is_dir($ticketFolder)) {
        mkdir($ticketFolder, 0777, true);
    }

    // ✅ File upload (save inside ticket folder)
    $uploadedFiles = [];
    if (!empty($_FILES['Attachments']['name'][0])) {
        foreach ($_FILES['Attachments']['name'] as $key => $name) {
            $tmp_name = $_FILES['Attachments']['tmp_name'][$key];
            $randno   = rand(1, 1000);
            $fnm      = substr($name, 0, strrpos($name, '.')); 
            $fnm      = str_replace(" ","_", $fnm);
            $ext      = substr($name, strpos($name,"."));
            $filename = $randno."_".$fnm.$ext;
            $target   = $ticketFolder.$filename;
            if (move_uploaded_file($tmp_name, $target)) {
                $uploadedFiles[] = $filename; // only filename saved
            }
        }
    }

    // Merge new + old attachments (if editing)
    if($id){
        $Attachments = $row7['attachments'];
        if (!empty($uploadedFiles)) {
            $Attachments = trim($Attachments.','.implode(',', $uploadedFiles), ',');
        }
    } else {
        $Attachments = !empty($uploadedFiles) ? implode(',', $uploadedFiles) : "";
    }

    if($id){ 
        // ✅ Update ticket
        $sql = "UPDATE tbl_tickets 
                SET subject='$Subject',
                    department_id='$DepartmentId',
                    priority='$Priority',
                    description='$Description',
                    attachments='$Attachments',
                    updated_at='$date'
                WHERE id='$id'";
        if ($conn->query($sql)) {
            echo "<script>alert('Ticket Updated Successfully!');window.location.href='view-tickets.php';</script>";
        } else {
            echo "<script>alert('Error updating ticket: ".$conn->error."');</script>";
        }
    } else {
        // ✅ Insert new ticket
        $sql = "INSERT INTO tbl_tickets 
                SET ticket_no='$TicketNo',
                    subject='$Subject',
                    department_id='$DepartmentId',
                    priority='$Priority',
                    description='$Description',
                    attachments='$Attachments',
                    created_by='$CreatedBy',
                    created_at='$date',
                    status='open'";
        if ($conn->query($sql)) {
            echo "<script>alert('Ticket Raised Successfully! Ticket No: $TicketNo');window.location.href='view-tickets.php';</script>";
        } else {
            echo "<script>alert('Error creating ticket: ".$conn->error."');</script>";
        }
    }
}
?>


        <div class="layout-content">
            <div class="container-fluid flex-grow-1 container-p-y">
                <h4 class="font-weight-bold py-3 mb-0"><?php echo ($id) ? "Edit Ticket" : "Raise Ticket"; ?></h4>

                <div class="card mb-4">
                    <div class="card-body">
                        <form id="ticket-form" method="post" autocomplete="off" enctype="multipart/form-data">
                          <div class="row">
                            <div class="col-lg-12">
                              <div id="alert_message"></div>

                              <input type="hidden" name="id" value="<?php echo $id; ?>" id="ticketid">

                              <div class="form-row">
                                <!-- Ticket Subject -->
                                <div class="form-group col-md-12" style="padding-top:10px;">
                                  <label class="form-label">Subject <span class="text-danger">*</span></label>
                                  <input type="text" name="Subject" class="form-control"
                                         value="<?php echo htmlspecialchars($row7['subject'] ?? ''); ?>" required>
                                </div>

                                <!-- Department -->
                                <div class="form-group col-md-6">
                                  <label class="form-label">Department <span class="text-danger">*</span></label>
                                  <select class="form-control" name="DepartmentId" id="DepartmentId" required>
                                    <option value="">Select Department</option>
                                    <?php 
                                      $q = "SELECT * FROM tbl_departments WHERE Status=1 ORDER BY Name";
                                      $r = $conn->query($q);
                                      while($rw = $r->fetch_assoc()){
                                    ?>
                                      <option value="<?php echo $rw['id']; ?>"
                                        <?php if(($row7['department_id'] ?? '')==$rw['id']) echo "selected"; ?>>
                                        <?php echo $rw['Name']; ?>
                                      </option>
                                    <?php } ?>
                                  </select>
                                </div>

                                <!-- Priority -->
                                <div class="form-group col-md-6">
                                  <label class="form-label">Priority <span class="text-danger">*</span></label>
                                  <select class="form-control" name="Priority" required>
                                    <option value="">Select Priority</option>
                                    <option value="low" <?php if(($row7['priority'] ?? '')=='low') echo 'selected'; ?>>Low</option>
                                    <option value="medium" <?php if(($row7['priority'] ?? '')=='medium') echo 'selected'; ?>>Medium</option>
                                    <option value="high" <?php if(($row7['priority'] ?? '')=='high') echo 'selected'; ?>>High</option>
                                  </select>
                                </div>

                                <!-- Description -->
                                <div class="form-group col-md-12">
                                  <label class="form-label">Description <span class="text-danger">*</span></label>
                                  <textarea name="Description" rows="4" class="form-control" required><?php echo htmlspecialchars($row7['description'] ?? ''); ?></textarea>
                                </div>

                                <!-- Attachments -->
                               <div class="form-group col-md-12">
  <label class="form-label">Attach Files / Screenshots</label>
  <label class="custom-file">
    <input type="file" class="custom-file-input" name="Attachments[]" id="Attachments" multiple>
    <span class="custom-file-label">Choose files</span>
  </label>

  <?php 
  if (!empty($row7['attachments'])) { 
      $files = explode(',', $row7['attachments']);
      $ticketNo = $row7['ticket_no']; // use ticket_no from DB
      $ticketFolder = "../../ticketfiles/" . $ticketNo . "/";

      foreach ($files as $file) { 
          $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
  ?>
        <div class="d-inline-block mr-2 mb-2" id="file_<?php echo md5($file); ?>">
            <div class="ui-feed-icon-container float-left">
                <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])) { ?>
                    <a href="<?php echo $ticketFolder.$file; ?>" target="_blank">
                        <img src="<?php echo $ticketFolder.$file; ?>" 
                             alt="file" style="width:64px;height:64px;object-fit:cover;">
                    </a>
                <?php } else { ?>
                    <a href="<?php echo $ticketFolder.$file; ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-file"></i> <?php echo $file; ?>
                    </a>
                <?php } ?>
            </div>
        </div>
  <?php 
      } 
  } 
  ?>
</div>


                                <!-- Submit -->
                                <div class="form-group col-md-12 mt-3">
                                  <button type="submit" name="submit" class="btn btn-primary"><?php echo ($id) ? "Update Ticket" : "Submit Ticket"; ?></button>
                                </div>
                              </div>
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
</body>
</html>
