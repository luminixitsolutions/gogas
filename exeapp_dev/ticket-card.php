<div class="ticket-card status-<?php echo $ticket['status']; ?>" style="width: 93%;">
  <!-- Header -->
  <div class="ticket-header">
    <h6><i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($ticket['subject']); ?></h6>
    <a href="take-ticket-action.php?id=<?php echo $ticket['id']; ?>" class="btn-view">
      <?php echo ($ticket['status']=="closed" || $ticket['status']=="resolved") ? "VIEW" : "TAKE ACTION"; ?>
    </a>
  </div>

  <?php
    $id = $ticket['id'];
    $sql7 = "SELECT t.*, d.Name AS DeptName, u.Fname AS CreatedByName 
             FROM tbl_tickets t
             LEFT JOIN tbl_departments d ON d.id=t.department_id
             LEFT JOIN tbl_users u ON u.id=t.created_by
             WHERE t.id='$id'";
    $row7 = getRecord($sql7);
  ?>

  <!-- Meta Info -->
  <div class="ticket-meta">
    <span><i class="fas fa-hashtag"></i> <?php echo $row7['ticket_no']; ?></span>
    <span><i class="fas fa-building"></i> <?php echo $row7['DeptName']; ?></span>
    </div>
     <div class="ticket-meta">
    <span><i class="fas fa-flag"></i> 
      <span class="badge 
        <?php if($row7['priority']=='high') echo 'badge-danger'; 
              elseif($row7['priority']=='medium') echo 'badge-warning'; 
              else echo 'badge-info'; ?>">
        <?php echo ucfirst($row7['priority']); ?>
      </span>
    </span>
    <span><i class="fas fa-info-circle"></i>
      <span class="badge 
        <?php if($row7['status']=='open') echo 'badge-primary'; 
              elseif($row7['status']=='in_progress') echo 'badge-warning'; 
              elseif($row7['status']=='resolved') echo 'badge-success'; 
              elseif($row7['status']=='closed') echo 'badge-dark'; ?>">
        <?php echo ucfirst(str_replace("_"," ",$row7['status'])); ?>
      </span>
    </span>
  </div>

  <!-- Created Info -->
  <div class="ticket-created">
    <i class="fas fa-user"></i> <?php echo $row7['CreatedByName']; ?> &nbsp; 
    </div>
    <div class="ticket-created">
    <i class="fas fa-calendar-alt"></i> <?php echo date("d/m/Y h:i a", strtotime($row7['created_at'])); ?>
  </div>

  <!-- Description -->
  <div class="ticket-desc">
    <?php echo nl2br($row7['description']); ?>
  </div>

  <!-- Attachments -->
  <?php if (!empty($row7['attachments'])) { ?>
  <div class="ticket-attachments">
    <button class="btn-attachments" data-toggle="modal" data-target="#fileModal-<?php echo $row7['id']; ?>">
      <i class="fas fa-paperclip"></i> View Attachments
    </button>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="fileModal-<?php echo $row7['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Attachments</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body text-center">
          <?php 
          $files = explode(',', $row7['attachments']);
          $ticketNo = $row7['ticket_no'];
          foreach ($files as $file) { 
              $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
              $path = "../../ticketfiles/".$ticketNo."/".$file;
              if(in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                  echo "<img src='$path' class='img-fluid mb-3 rounded shadow-sm' style='max-height:400px;'><br>";
              } elseif($ext == 'pdf') {
                  echo "<a href='$path' target='_blank' class='btn btn-outline-danger m-1'><i class='fa fa-file-pdf'></i> $file</a>";
              } else {
                  echo "<a href='$path' target='_blank' class='btn btn-outline-secondary m-1'><i class='fa fa-file'></i> $file</a>";
              }
          }
          ?>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
</div>

<style>
.ticket-card {
  background: #fff;
  border-radius: 14px;
  padding: 16px;
  margin: 12px 0;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  transition: 0.3s;
  border-left: 6px solid #007bff;
}
.ticket-card:hover { transform: translateY(-4px); }

/* Status Colors */
.ticket-card.status-open { border-left-color: #007bff; }
.ticket-card.status-in_progress { border-left-color: #ff9800; }
.ticket-card.status-resolved { border-left-color: #28a745; }
.ticket-card.status-closed { border-left-color: #dc3545; }

.ticket-header {
  display: flex; justify-content: space-between; align-items: center;
  border-bottom: 1px solid #f1f1f1;
  padding-bottom: 6px; margin-bottom: 10px;
}
.ticket-header h6 { margin: 0; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 6px; }
.ticket-header i { color: #007bff; }

.btn-view {
  background: linear-gradient(90deg,#007bff,#00c6ff);
  padding: 5px 12px;
  font-size: 12px;
  border-radius: 20px;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
}
.btn-view:hover { opacity: 0.9; }

.ticket-meta {
  display: flex; flex-wrap: wrap; gap: 12px;
  font-size: 13px; margin-bottom: 6px;
}
.ticket-meta i { margin-right: 4px; color: #444; }

.ticket-created {
  font-size: 12px; color: #777;
  margin-bottom: 8px;
}

.ticket-desc {
  background: #f9f9f9;
  border-radius: 8px;
  padding: 10px;
  font-size: 13px;
  color: #333;
  margin-bottom: 10px;
}

.btn-attachments {
  background: #f1f1f1;
  border: none;
  padding: 6px 14px;
  font-size: 13px;
  font-weight: 500;
  border-radius: 20px;
  cursor: pointer;
  display: inline-flex; align-items: center; gap: 6px;
}
.btn-attachments:hover { background: #007bff; color: #fff; }

.badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 11px;
}
</style>
