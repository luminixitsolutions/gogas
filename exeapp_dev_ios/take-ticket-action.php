<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Expenses";
$Page = "Add-Expenses";
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php echo $Proj_Title; ?></title>

  <!-- manifest meta -->
  <meta name="apple-mobile-web-app-capable" content="yes">

  <!-- Favicons -->
  <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
  <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
  <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

  <!-- Material icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!-- Google fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

  <!-- Swiper -->
  <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
  <!-- Custom -->
  <link href="css/style.css" rel="stylesheet" id="style">
  <link href="css/toastr.min.css" rel="stylesheet">
  <script src="js/jquery.min3.5.1.js"></script>
  <script src="js/toastr.min.js"></script>
  <link rel="stylesheet" href="example/css/slim.min.css">
  <?php include_once 'header_script.php'; ?>
</head>

<style>
body {
  font-family: 'Roboto', sans-serif;
  background: #eef1f6;
}

/* ---------- CARD DESIGN ---------- */
.card {
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  margin-bottom: 1.8rem;
  border: none;
}
.card h5 {
  font-weight: 600;
  color: #2c3e50;
}
.card hr {
  margin: 0.8rem 0 1rem;
  border-top: 1px solid #eaecef;
}

/* ---------- BADGES ---------- */
.badge {
  border-radius: 30px;
  font-size: 0.75rem;
  padding: 0.4rem 0.8rem;
  font-weight: 500;
}
.badge-danger { background: linear-gradient(45deg,#e74c3c,#c0392b); }
.badge-warning { background: linear-gradient(45deg,#f39c12,#e67e22); color:#fff; }
.badge-info { background: linear-gradient(45deg,#3498db,#2980b9); }
.badge-primary { background: linear-gradient(45deg,#007bff,#00a2ff); }
.badge-success { background: linear-gradient(45deg,#2ecc71,#27ae60); }
.badge-dark { background: linear-gradient(45deg,#34495e,#2c3e50); }

/* ---------- FORM ---------- */
.form-control {
  border-radius: 10px;
  border: 1px solid #dcdde1;
}
textarea.form-control {
  resize: none;
  min-height: 120px;
}
.btn {
  border-radius: 12px;
  padding: 0.65rem 1.3rem;
  font-weight: 500;
}

/* ---------- TIMELINE ---------- */

.timeline-item {
  position: relative;
  margin-bottom: 25px;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.06);
  padding: 1rem;
}

.timeline-item h6 {
  font-weight: 600;
  margin-bottom: 2px;
}
.timeline-item small {
  font-size: 0.75rem;
}
.timeline-item .remarks {
  background: #f8f9fa;
  padding: 0.8rem;
  border-radius: 10px;
  margin-top: 0.6rem;
  font-size: 0.9rem;
  color: #2d3436;
}

/* spacing tweaks */
.mb-2, .my-2 { margin-bottom: 0px !important; }
.mt-3, .my-3 { margin-top: 0px !important; }
</style>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

<main class="flex-shrink-0 main">
  <?php include_once 'back-header.php'; ?> 

  <div class="main-container">
    <div class="layout-content">
      <div class="container-fluid flex-grow-1 container-p-y">

        <?php
        $id = $_GET['id'];
        $sql7 = "SELECT t.*, d.Name AS DeptName, u.Fname AS CreatedByName 
                 FROM tbl_tickets t
                 LEFT JOIN tbl_departments d ON d.id=t.department_id
                 LEFT JOIN tbl_users u ON u.id=t.created_by
                 WHERE t.id='$id'";
        $row7 = getRecord($sql7);
        ?>

        <!-- Ticket Details -->
       <!-- Ticket Details -->
<div class="card shadow-sm border-0">
  <div class="card-body position-relative">
    <!-- Header with Title + Priority & Status Badges -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">📑 Ticket Details</h5>
      <div class="d-flex gap-2">
        <!-- Priority Badge -->
        <!-- Priority Badge -->
<span class="badge 
  <?php if($row7['priority']=='high') echo 'badge-danger'; 
        elseif($row7['priority']=='medium') echo 'badge-warning'; 
        else echo 'badge-info'; ?>">
  <?php echo ucfirst($row7['priority']); ?>
</span>&nbsp;&nbsp;

<!-- Status Badge with Blink + Color -->
<span class="badge  
  <?php 
    if($row7['status']=='open') echo 'badge-primary'; 
    elseif($row7['status']=='in_progress') echo 'badge-warning'; 
    elseif($row7['status']=='resolved') echo 'badge-success'; 
    elseif($row7['status']=='closed') echo 'badge-danger'; 
    else echo 'badge-secondary';
  ?>">
  <?php echo ucfirst(str_replace("_"," ",$row7['status'])); ?>
</span>

      </div>
    </div>
    <hr class="mt-2 mb-3">

    <!-- Ticket Info -->
    <div class="row">
      <div class="col-md-6 col-12 mb-2">
        <p class="mb-1"><strong>Ticket No:</strong> <?php echo $row7['ticket_no']; ?></p>
        <p class="mb-1"><strong>Subject:</strong> <?php echo $row7['subject']; ?></p>
        <p class="mb-1"><strong>Department:</strong> <?php echo $row7['DeptName']; ?></p>
      </div>
      <div class="col-md-6 col-12 mb-2 text-md-end">
        <p class="mb-1"><strong>Created By:</strong> <?php echo $row7['CreatedByName']; ?></p>
        <p class="mb-1"><strong>Created At:</strong> <?php echo date("d/m/Y h:i a", strtotime($row7['created_at'])); ?></p>
      </div>
    </div>

    <!-- Description -->
    <div class="mt-3">
      <p class="mb-1"><strong>Description:</strong></p>
      <div class="p-3 bg-light rounded small text-muted"><?php echo nl2br($row7['description']); ?></div>
    </div>
  </div>
</div>

<!-- CSS for Blink Effect -->
<style>
.blink {
  animation: blink-animation 1.5s infinite;
}
@keyframes blink-animation {
  0%, 50%, 100% { opacity: 1; }
  25%, 75% { opacity: 0.4; }
}
</style>

<?php 
if (isset($_POST['submit'])) {
              $Message = addslashes(trim($_POST["Message"]));
              $NewStatus = addslashes(trim($_POST["Status"]));
              $date = date('Y-m-d H:i:s');

              // ✅ Handle multiple attachments
              $uploadedFiles = [];
              if (!empty($_FILES['Attachments']['name'][0])) {
                  $ticketFolder = "../ticketfiles/" . $row7['ticket_no'] . "/";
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

        <!-- Action Form OR Alert -->
        <?php if($row7['status'] != 'resolved' && $row7['status'] != 'closed') { ?>
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5 class="mb-3">🛠 Take Action</h5>
            <form method="post" enctype="multipart/form-data">
              <div class="form-group mb-3">
                <label class="fw-bold">Message / Comment</label>
                <textarea name="Message" class="form-control" placeholder="Type your update..." required></textarea>
              </div>
              <div class="form-group mb-3">
                <label class="fw-bold">Attachments</label>
                <input type="file" name="Attachments[]" class="form-control" multiple>
                <small class="form-text text-muted">You can attach multiple files (images, PDFs, docs).</small>
              </div>
              <div class="form-group mb-4">
                <label class="fw-bold">Ticket Status</label>
                <select name="Status" class="form-control" required>
                  <option value="in_progress" <?php if($row7['status']=='in_progress') echo "selected"; ?>>In Progress</option>
                  <option value="resolved" <?php if($row7['status']=='resolved') echo "selected"; ?>>Resolved</option>
                  <option value="closed" <?php if($row7['status']=='closed') echo "selected"; ?>>Closed</option>
                </select>
              </div>
              <button type="submit" name="submit" class="btn btn-primary px-4">
                <i class="material-icons" style="font-size:18px;vertical-align:middle;">send</i> Submit Update
              </button>
            </form>
          </div>
        </div>
        <?php } else { ?>
        <div class="alert alert-info d-flex align-items-center shadow-sm border-0 rounded">
          <i class="fa fa-info-circle me-2 fs-5"></i> 
          <div>
            This ticket is <strong><?php echo ucfirst($row7['status']); ?></strong> and cannot be updated anymore.
          </div>
        </div>
        <?php } ?>

        <!-- Conversation History -->
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5 class="mb-3">💬 Conversation History</h5>
            <div class="timeline position-relative">
              <?php
              $sql2 = "SELECT a.*, u.Fname, u.Lname, tut.Name AS Designation 
                       FROM tbl_ticket_actions a 
                       LEFT JOIN tbl_users u ON a.action_by = u.id 
                       LEFT JOIN tbl_user_type tut ON tut.id = u.Roll 
                       WHERE a.ticket_id = '$id' 
                       ORDER BY a.id DESC";
              $res2 = $conn->query($sql2);
              while ($row = $res2->fetch_assoc()) {
                  $statusAtThatTime = $row['status'];
                  $badgeClass = "secondary";
                  if ($statusAtThatTime == "open") $badgeClass = "primary";
                  else if ($statusAtThatTime == "in_progress") $badgeClass = "warning";
                  else if ($statusAtThatTime == "resolved") $badgeClass = "success";
                  else if ($statusAtThatTime == "closed") $badgeClass = "dark";
              ?>
              <!-- Timeline Item -->
              <div class="timeline-item position-relative mb-4">
                <div class="timeline-dot bg-<?php echo $badgeClass; ?>"></div>
                <div class="timeline-content rounded shadow-sm bg-white">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="mb-1 fw-bold"><?php echo $row['Fname']." ".$row['Lname']; ?></h6>
                      <small class="text-muted"><?php echo $row['Designation']; ?></small>
                    </div>
                    <span class="badge bg-<?php echo $badgeClass; ?> text-white">
                      <i class="fa fa-circle me-1"></i>
                      <?php echo ucfirst(str_replace("_"," ",$statusAtThatTime)); ?>
                    </span>
                  </div>
                  <small class="text-muted d-block mt-2">
                    <i class="material-icons" style="font-size:14px;vertical-align:middle;">event</i>
                    <?php echo date("d/m/Y h:i a", strtotime($row['created_at'])); ?>
                  </small>
                  <!-- Remarks -->
                  <div class="remarks mt-3">
                    <strong><?php echo ucfirst($row['action_type']); ?>:</strong><br>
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
                          echo "<div class='col-md-3 col-sm-4 col-6 mb-3 text-center'>";
                          if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                              echo "<a href='#' class='open-attachment' 
                                      data-scope='conv{$row['id']}' 
                                      data-index='{$idx}' 
                                      data-type='image' 
                                      data-src='{$filePath}'>
                                      <img src='{$filePath}' class='img-fluid rounded shadow-sm' style='height:100px;object-fit:cover;'>
                                    </a>";
                          } elseif ($ext == 'pdf') {
                              echo "<a href='#' class='open-attachment btn btn-sm btn-outline-danger d-block'
                                      data-scope='conv{$row['id']}' 
                                      data-index='{$idx}' 
                                      data-type='pdf' 
                                      data-src='{$filePath}'>
                                      <i class='fa fa-file-pdf'></i> {$file}
                                    </a>";
                          } else {
                              echo "<a href='#' class='open-attachment btn btn-sm btn-outline-secondary d-block'
                                      data-scope='conv{$row['id']}' 
                                      data-index='{$idx}' 
                                      data-type='other' 
                                      data-src='{$filePath}'>
                                      <i class='fa fa-file'></i> {$file}
                                    </a>";
                          }
                          echo "</div>";
                      }
                      echo "</div>";
                  }
                  ?>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main><br><br><br>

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

<!-- Required jquery and libraries -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="vendor/swiper/js/swiper.min.js"></script>
<script src="js/main.js"></script>
<script src="js/color-scheme-demo.js"></script>
<script src="js/app.js"></script>
<?php include_once 'footer_script.php'; ?>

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
