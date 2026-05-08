<!-- start-attendance.php -->

<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content -->
    <div class="modal-content">

      <div class="modal-header">
        <h4 class="modal-title">Today Start Attendance</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">

          <input type="hidden" id="TempPrdId" name="TempPrdId" value="<?php echo rand(10000, 99999); ?>">
          <input type="hidden" name="date" id="CreatedDate" value="<?php echo date('Y-m-d'); ?>">

          <div class="row">
            <!-- Selfie Upload -->
            <div class="col-12">
              <div class="form-group float-label active">
                  <label class="form-control-label">Upload Selfie</label>
                <input type="file" class="form-control" name="Photo" accept=".jpg" onchange="previewSelfie(this)" required>
                
              </div>

              <!-- Preview Image -->
              <div id="selfie-preview-container" style="margin-top: 10px; display: none;">
                <img id="selfie-preview" src="#" alt="Selfie Preview"
                  style="max-width: 20%; height: auto; border-radius: 10px; border: 1px solid #ccc; cursor: pointer;"
                  data-toggle="modal" data-target="#selfieModal" />
              </div>

              <!-- Fullscreen Modal Preview -->
              <div class="modal fade" id="selfieModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0 position-relative text-center">
                      <button type="button" class="close position-absolute" style="
                        top: 10px; right: 15px; z-index: 10;
                        background: rgba(0,0,0,0.7); color: #fff;
                        font-size: 2rem; border: none; border-radius: 50%;
                        width: 40px; height: 40px; line-height: 36px; text-align: center;
                        box-shadow: 0 0 5px #000;" data-dismiss="modal">&times;</button>

                      <img id="modal-selfie-image" src="#" alt="Full View" class="img-fluid rounded">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Date and Time -->
            <div class="col-6" style="padding-top: 10px;">
              <div class="form-group float-label active">
                  <label class="form-control-label">Date</label>
                <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
                
              </div>
            </div>

            <div class="col-6" style="padding-top: 10px;">
              <div class="form-group float-label active">
                  <label class="form-control-label">Time</label>
                <input type="text" class="form-control" value="<?php echo date('h:i a'); ?>" readonly>
                
              </div>
            </div>
            
            <!-- Distance -->
            <div class="col-12" style="padding-top: 10px;">
              <div class="form-group float-label active">
                  <label class="form-control-label">Your Location From Franchise (Km)</label>
                <input type="text" class="form-control" id="totdist" value="<?php echo $tot_dist; ?>" readonly>
                
              </div>
            </div>

            <?php if ($rncnt331 > 0) { ?>
              <!-- Cash Received Fields -->
              <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="form-group float-label active">
                  <input type="number" class="form-control" value="<?php echo $ReceivedAmt; ?>" name="HandoverAmt" readonly>
                  <label class="form-control-label">Cash Received</label>
                </div>
              </div>

              <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="form-group float-label active">
                  <select class="form-control" name="HandoverUserId" required>
                    <option value="" selected>...</option>
                    <?php 
                      $sql = "SELECT id,Fname FROM tbl_users WHERE UnderFrId='$UnderFrId' 
                              AND id!='$UserId' AND Status=1 
                              AND Roll NOT IN(1,5,55,9,22,23,63,3)";
                      $row = getList($sql);
                      foreach ($row as $result) {
                    ?>
                      <option value="<?php echo $result['id']; ?>">
                        <?php echo ucwords(strtolower($result['Fname'])); ?>
                      </option>
                    <?php } ?>
                  </select>
                  <label class="form-control-label">Received From</label>
                </div>
              </div>
            <?php } ?>
          </div>

          <!-- Hidden Fields -->
          <input type="hidden" name="userid" value="<?php echo $_SESSION['User']['id']; ?>">
          <input type="hidden" name="frlattitude" value="<?php echo $FrLattitude; ?>">
          <input type="hidden" name="frlongitude" value="<?php echo $FrLongitude; ?>">
          <input type="hidden" name="action" value="takeAttendance">

          <div class="card-footer">
            <button class="btn btn-block btn-success rounded" type="submit" id="submit">Submit</button>
            <span style="color:red;display:none;" id="errmsg">Please mark attendance from your outlet</span>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<script>
function previewSelfie(input) {
  const previewContainer = document.getElementById('selfie-preview-container');
  const previewImage = document.getElementById('selfie-preview');

  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function (e) {
      previewImage.src = e.target.result;
      previewContainer.style.display = 'block';
      document.getElementById('modal-selfie-image').src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    previewContainer.style.display = 'none';
    previewImage.src = '#';
  }
}
</script>
