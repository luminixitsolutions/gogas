<?php
session_start();
include_once '../config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">

<head>
  <title><?php echo $Proj_Title; ?> - Ticket Action</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">

  <!-- Core stylesheets -->
  <link rel="stylesheet" href="../assets/css/bootstrap-material.css">
  <link rel="stylesheet" href="../assets/css/shreerang-material.css">
  <link rel="stylesheet" href="../assets/css/uikit.css">

  <!-- Libs -->
  <link rel="stylesheet" href="../assets/libs/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../assets/libs/bootstrap-select/bootstrap-select.css">
  <link rel="stylesheet" href="../assets/libs/select2/select2.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
<div class="layout-wrapper layout-2">
  <div class="layout-inner">
    <div class="layout-container">
      <div class="layout-content">
        <div class="container flex-grow-1 container-p-y">
          <h5 class="font-weight-bold py-3 mb-0">Take Action on Ticket</h5>

          <?php
          $id = $_GET['id']; // ticket id

          // fetch ticket
          $sql7 = "SELECT t.*, d.Name AS DeptName, u.Fname AS CreatedByName 
                   FROM tbl_tickets t
                   LEFT JOIN tbl_departments d ON d.id=t.department_id
                   LEFT JOIN tbl_users u ON u.id=t.created_by
                   WHERE t.id='$id'";
          $row7 = getRecord($sql7);

          if (isset($_POST['submit'])) {
              $Message = addslashes(trim($_POST["Message"]));
              $NewStatus = addslashes(trim($_POST["Status"]));
              $date = date('Y-m-d H:i:s');

              // ✅ Handle multiple attachments
              $uploadedFiles = [];
              if (!empty($_FILES['Attachments']['name'][0])) {
                  $ticketFolder = "../../ticketfiles/" . $row7['ticket_no'] . "/";
                  if (!is_dir($ticketFolder)) {
                      mkdir($ticketFolder, 0777, true);
                  }
                  foreach ($_FILES['Attachments']['name'] as $key => $name) {
                      $tmp_name = $_FILES['Attachments']['tmp_name'][$key];
                      $randno   = rand(1, 1000);
                      $fnm      = substr($name, 0, strrpos($name, '.')); 
                      $fnm      = str_replace(" ","_", $fnm);
                      $ext      = substr($name, strpos($name,"."));
                      $filename = $randno."_".$fnm.$ext;
                      $target   = $ticketFolder.$filename;
                      if (move_uploaded_file($tmp_name, $target)) {
                          $uploadedFiles[] = $filename;
                      }
                  }
              }
              $Attachments = !empty($uploadedFiles) ? implode(',', $uploadedFiles) : "";

              // insert into actions (store status too)
              $qx = "INSERT INTO tbl_ticket_actions 
                     SET ticket_id='$id',
                         action_by='$user_id',
                         action_type='Status Update',
                         remarks='$Message',
                         attachments='$Attachments',
                         status='$NewStatus',
                         created_at='$date'";
              $conn->query($qx);

              // update ticket status
              $sql = "UPDATE tbl_tickets SET status='$NewStatus', updated_at='$date' WHERE id='$id'";
              $conn->query($sql);

              echo "<script>alert('Ticket updated successfully!');window.close();window.opener.location.reload(true);</script>";
          }
          ?>

          <!-- Ticket Details -->
          <div class="card mb-4">
            <div class="card-body">
              <h5 class="mb-3">📑 Ticket Details</h5>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <p><strong>Ticket No:</strong> <?php echo $row7['ticket_no']; ?></p>
                  <p><strong>Subject:</strong> <?php echo $row7['subject']; ?></p>
                  <p><strong>Department:</strong> <?php echo $row7['DeptName']; ?></p>
                  <p><strong>Priority:</strong> 
                    <span class="badge 
                      <?php if($row7['priority']=='high') echo 'badge-danger'; 
                            elseif($row7['priority']=='medium') echo 'badge-warning'; 
                            else echo 'badge-info'; ?>">
                      <?php echo ucfirst($row7['priority']); ?>
                    </span>
                  </p>
                </div>
                <div class="col-md-6">
                  <p><strong>Status:</strong> 
                    <span class="badge 
                      <?php if($row7['status']=='open') echo 'badge-primary'; 
                            elseif($row7['status']=='in_progress') echo 'badge-warning'; 
                            elseif($row7['status']=='resolved') echo 'badge-success'; 
                            elseif($row7['status']=='closed') echo 'badge-dark'; ?>">
                      <?php echo ucfirst(str_replace("_"," ",$row7['status'])); ?>
                    </span>
                  </p>
                  <p><strong>Created By:</strong> <?php echo $row7['CreatedByName']; ?></p>
                  <p><strong>Created At:</strong> <?php echo date("d/m/Y h:i a", strtotime($row7['created_at'])); ?></p>
                  <?php if(!empty($row7['reopened_by'])) { 
   $reopenedUser = getRecord("SELECT Fname, Lname FROM tbl_users WHERE id='".$row7['reopened_by']."'");
?>
  <p><strong>Reopened By:</strong> <?php echo $reopenedUser['Fname']." ".$reopenedUser['Lname']; ?></p>
  <p><strong>Reopened At:</strong> <?php echo date("d/m/Y h:i a", strtotime($row7['reopened_at'])); ?></p>
<?php } ?>

                </div>
              </div>

              <div class="row mt-3">
                <div class="col-md-12">
                  <p><strong>Description:</strong></p>
                  <div class="p-2 border rounded bg-light"><?php echo nl2br($row7['description']); ?></div>
                </div>
              </div>

              <!-- Attachments -->
              <div class="row mt-3">
                <div class="col-md-12">
                  <p><strong>Attachments:</strong></p>
                  <div class="row">
                    <?php 
                    if (!empty($row7['attachments'])) { 
                        $files = explode(',', $row7['attachments']);
                        $ticketNo = $row7['ticket_no'];
                        foreach ($files as $idx => $file) { 
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                            $path = "../../ticketfiles/".$ticketNo."/".$file;

                            echo '<div class="col-md-3 col-sm-4 col-6 mb-3 text-center">';
                            if(in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                                echo "<a href='#' class='open-attachment' data-scope='ticket' data-index='$idx' data-type='image' data-src='$path'>
                                        <img src='$path' class='img-thumbnail' style='height:120px;object-fit:cover;width:100%;'>
                                      </a>";
                            } elseif($ext == 'pdf') {
                                echo "<a href='#' class='open-attachment btn btn-sm btn-outline-secondary d-block' data-scope='ticket' data-index='$idx' data-type='pdf' data-src='$path'>
                                        <i class='fa fa-file-pdf'></i> $file
                                      </a>";
                            } else {
                                echo "<a href='#' class='open-attachment btn btn-sm btn-outline-secondary d-block' data-scope='ticket' data-index='$idx' data-type='other' data-src='$path'>
                                        <i class='fa fa-file'></i> $file
                                      </a>";
                            }
                            echo '</div>';
                        }
                    } else {
                        echo "<span class='text-muted'>No attachments</span>";
                    }
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Take Action Form -->
          <?php if($row7['status'] != 'resolved' && $row7['status'] != 'closed') { ?>
          <div class="card mb-4">
            <div class="card-body">
              <h5>Take Action</h5>
              <form id="validation-form" method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="form-group">
                  <label class="form-label">Message / Comment</label>
                  <textarea name="Message" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                  <label class="form-label">Attachments</label>
                  <input type="file" name="Attachments[]" class="form-control" multiple>
                </div>
                <div class="form-group">
                  <label class="form-label">Ticket Status</label>
                  <select name="Status" class="form-control" required>
                    <option value="in_progress" <?php if($row7['status']=='in_progress') echo "selected"; ?>>In Progress</option>
                    <option value="resolved" <?php if($row7['status']=='resolved') echo "selected"; ?>>Resolved</option>
                    <option value="closed" <?php if($row7['status']=='closed') echo "selected"; ?>>Closed/Reject</option>
                  </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
              </form>
            </div>
          </div>
          <?php } else { ?>
  <div class="alert alert-info">
    <i class="fa fa-info-circle"></i> This ticket is <strong><?php echo ucfirst($row7['status']); ?></strong> and cannot be updated.
  </div>
<?php } ?>

          <!-- Conversation History -->
         <div class="card mb-4">
  <div class="card-body">
    <h5 class="mb-3">💬 Conversation History</h5>
    <div class="timeline">
      <?php
      $sql2 = "SELECT a.*, u.Fname, u.Lname, tut.Name AS Designation 
               FROM tbl_ticket_actions a 
               LEFT JOIN tbl_users u ON a.action_by = u.id 
               LEFT JOIN tbl_user_type tut ON tut.id = u.Roll 
               WHERE a.ticket_id = '$id' 
               ORDER BY a.id DESC";
      $res2 = $conn->query($sql2);

      while ($row = $res2->fetch_assoc()) {
          $status = $row['action_type'];
          $statusAtThatTime = $row['status'];

          // Badge colors
          $badgeClass = "secondary";
          if ($statusAtThatTime == "open") $badgeClass = "primary";
          else if ($statusAtThatTime == "in_progress") $badgeClass = "warning";
          else if ($statusAtThatTime == "resolved") $badgeClass = "success";
          else if ($statusAtThatTime == "closed") $badgeClass = "dark";
      ?>
        <div class="timeline-item">
          <div class="timeline-badge bg-<?php echo $badgeClass; ?>">
            <i class="fa fa-comment"></i>
          </div>
          <div class="timeline-content card shadow-sm border-0 rounded-lg">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="fw-bold mb-1"><?php echo $row['Fname']." ".$row['Lname']; ?></h6>
                  <small class="text-muted"><?php echo $row['Designation']; ?></small>
                </div>
                <span class="badge badge-status bg-<?php echo $badgeClass; ?>" style="color: #fff;">
  <i class="fa fa-circle me-1"></i>
  <?php echo ucfirst(str_replace("_"," ",$statusAtThatTime)); ?>
</span>

              </div>

              <p class="text-muted small mt-1">
                <i class="feather icon-calendar me-1"></i>
                <?php echo date("d/m/Y h:i a", strtotime($row['created_at'])); ?>
              </p>

              <div class="mt-2 p-3 bg-light rounded">
                <strong><?php echo ucfirst($status); ?>:</strong><br>
                <?php echo nl2br($row['remarks']); ?>
              </div>

              <!-- Attachments -->
              <?php 
if (!empty($row['attachments'])) {
    $files = explode(',', $row['attachments']);
    $ticketFolder = "../../ticketfiles/" . $row7['ticket_no'] . "/";

    echo "<div class='row mt-3'>";

    foreach ($files as $idx => $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $filePath = $ticketFolder . $file;

        echo "<div class='col-md-3 col-sm-4 col-6 mb-2 text-center'>";

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            // 🖼 Image Preview
            echo "
                <a href='#' 
                   class='open-attachment' 
                   data-scope='conv{$row['id']}' 
                   data-index='{$idx}' 
                   data-type='image' 
                   data-src='{$filePath}'>
                    <img src='{$filePath}' 
                         class='img-thumbnail' 
                         style='height:100px;object-fit:cover;width:100%;'>
                </a>
            ";
        } elseif ($ext == 'pdf') {
            // 📄 PDF Preview
            echo "
                <a href='#' 
                   class='open-attachment btn btn-sm btn-outline-danger d-block' 
                   data-scope='conv{$row['id']}' 
                   data-index='{$idx}' 
                   data-type='pdf' 
                   data-src='{$filePath}'>
                    <i class='fa fa-file-pdf'></i> {$file}
                </a>
            ";
        } else {
            // 📂 Other File
            echo "
                <a href='#' 
                   class='open-attachment btn btn-sm btn-outline-secondary d-block' 
                   data-scope='conv{$row['id']}' 
                   data-index='{$idx}' 
                   data-type='other' 
                   data-src='{$filePath}'>
                    <i class='fa fa-file'></i> {$file}
                </a>
            ";
        }

        echo "</div>";
    }

    echo "</div>";
} 
?>

            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</div>

<style>
.badge-status {
  border-radius: 50px !important;
  padding: 0.45rem 0.75rem;
  font-size: 0.8rem;
  font-weight: 600;
  letter-spacing: 0.4px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  text-transform: capitalize;
}
.badge-status i {
  font-size: 0.65rem;
}
.bg-primary {
  background: linear-gradient(45deg, #007bff, #00a2ff) !important;
}
.bg-warning {
  background: linear-gradient(45deg, #ffc107, #ff9800) !important;
  color: #fff !important;
}
.bg-success {
  background: linear-gradient(45deg, #28a745, #2ecc71) !important;
}
.bg-dark {
  background: linear-gradient(45deg, #343a40, #23272b) !important;
}
.bg-secondary {
  background: linear-gradient(45deg, #6c757d, #95a5a6) !important;
}
.timeline {
  position: relative;
  margin: 0;
  padding: 0;
}
.timeline:before {
  content: '';
  position: absolute;
  left: 20px;
  width: 2px;
  height: 100%;
  background: #dee2e6;
}
.timeline-item {
  position: relative;
  margin-bottom: 30px;
  padding-left: 50px;
}
.timeline-badge {
  position: absolute;
  left: 8px;
  top: 8px;
  width: 25px;
  height: 25px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
}
.timeline-content {
  margin-left: 10px;
}
</style>


        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="fileModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Attachment Preview</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body text-center"></div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-secondary prev-attachment">← Prev</button>
        <button type="button" class="btn btn-secondary next-attachment">Next →</button>
      </div>
    </div>
  </div>
</div>

<!-- Core scripts -->
<script src="../assets/js/jquery-3.3.1.min.js"></script>
<script src="../assets/js/bootstrap.js"></script>
<script>
var attachmentsByScope = {};
var currentScope = null;
var currentIndex = 0;

$(document).ready(function(){
  $(".open-attachment").each(function(){
    var scope = $(this).data("scope");
    if(!attachmentsByScope[scope]) attachmentsByScope[scope] = [];
    attachmentsByScope[scope].push({
      src: $(this).data("src"),
      type: $(this).data("type")
    });
  });

  $(".open-attachment").click(function(e){
    e.preventDefault();
    currentScope = $(this).data("scope");
    currentIndex = $(this).data("index");
    showAttachment(currentScope, currentIndex);
    $("#fileModal").modal("show");
  });

  $(".prev-attachment").click(function(){
    if(currentScope && currentIndex > 0) {
      currentIndex--;
      showAttachment(currentScope, currentIndex);
    }
  });
  $(".next-attachment").click(function(){
    if(currentScope && currentIndex < attachmentsByScope[currentScope].length-1) {
      currentIndex++;
      showAttachment(currentScope, currentIndex);
    }
  });
});

function showAttachment(scope, index){
  var file = attachmentsByScope[scope][index];
  var modalBody = $("#fileModal .modal-body");

  if(file.type === "image"){
    modalBody.html('<img src="'+file.src+'" class="img-fluid" style="max-height:500px;">');
  } else if(file.type === "pdf"){
    modalBody.html('<embed src="'+file.src+'" type="application/pdf" width="100%" height="500px">');
  } else {
    modalBody.html('<a href="'+file.src+'" target="_blank" class="btn btn-primary">Download File</a>');
  }
}
</script>
</body>
</html>
