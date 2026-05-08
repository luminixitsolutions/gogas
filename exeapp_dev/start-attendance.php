 <div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-header">
        <h4 class="modal-title">Today Start Attendance</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        
      </div>

      <div class="modal-body">
        <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
             <input type="hidden" id="TempPrdId" name="TempPrdId" value="<?php echo rand(10000,99999);?>">
        <input type="hidden" name="date" id="CreatedDate" value="<?php echo date('Y-m-d');?>">
      <!--<div class="form-group float-label active">
                           
                           
                           <main>
    <div class="slim" data-service="example/async.php?Roll=1" data-did-remove="handleImageRemoval">
        
        <input type="file" name="slim[]" id="Photo" name="car3_logo" class="input_css"/>
      
    </div>
</main>

                            <label class="form-control-label">Upload Selfi</label>                            
                        </div>-->
                        
                       
                        
                        <div class="row">
                                         <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                        <div class="form-group float-label active">
                            <input type="file" class="form-control" name="Photo" accept=".jpg" onchange="previewSelfie(this)" <?php if($DisabledAttPhoto==1){} else{?> required <?php } ?>>
                            <label class="form-control-label">Upload Selfi</label>
                        </div>
                        <!-- Image preview container (initially hidden) -->
<!-- Preview Image -->
<div id="selfie-preview-container" style="margin-top: 10px; display: none;">
    <img id="selfie-preview" src="#" alt="Selfie Preview"
         style="max-width: 20%; height: auto; border-radius: 10px; border: 1px solid #ccc; cursor: pointer;"
         data-toggle="modal" data-target="#selfieModal" />
</div>

<!-- Modal for Fullscreen View -->
<div class="modal fade" id="selfieModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body p-0 position-relative text-center">
        <!-- Close Button -->
        <button type="button" class="close position-absolute" style="
          top: 10px;
          right: 15px;
          z-index: 10;
          background: rgba(0, 0, 0, 0.7);
          color: #fff;
          font-size: 2rem;
          border: none;
          border-radius: 50%;
          width: 40px;
          height: 40px;
          line-height: 36px;
          text-align: center;
          box-shadow: 0 0 5px #000;
        " data-dismiss="modal" aria-label="Close">&times;</button>

        <!-- Fullscreen Image -->
        <img id="modal-selfie-image" src="#" alt="Full View" class="img-fluid rounded">
      </div>
    </div>
  </div>
</div>
                    </div><br>
                                        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-group float-label active">
                            <input type="date" class="form-control" value="<?php echo date('Y-m-d');?>" readonly>
                            <label class="form-control-label">Date</label>
                        </div>
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-group float-label active">
                            <input type="text" class="form-control" value="<?php echo date('h:i a');?>" readonly>
                            <label class="form-control-label">Time</label>
                        </div>
                    </div>
                    
                    <!--<div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-group float-label active">
                            <input type="text" class="form-control" value="<?php echo $Latitude;?>" readonly>
                            <label class="form-control-label">Latitude</label>
                        </div>
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-group float-label active">
                            <input type="text" class="form-control" value="<?php echo $Longitude;?>" readonly>
                            <label class="form-control-label">Longitude</label>
                        </div>
                    </div>-->
                    
                     <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 ">
                        <div class="form-group float-label active">
                            <input type="text" class="form-control" id="totdist" value="<?php echo $tot_dist;?>" readonly>
                            <label class="form-control-label">Your Location From Franchise in Km</label>
                        </div>
                    </div>
                    
                    <?php
if ($HoEmp == 1 && $currentTime > "10:30") {
?>
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12">
        <div class="form-group float-label active">
            <textarea
                class="form-control" 
                name="StartRemark" 
                required
            ></textarea>
            <label class="form-control-label" style="font-size:10px !important;">
                Please specify the reason why you are late?.
            </label>
        </div>
    </div>
<?php
}
?>

                    <?php if($rncnt331 > 0){?>
                     <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 ">
                        <div class="form-group float-label active">
                            <input type="number" class="form-control" value="<?php echo $ReceivedAmt;?>" required name="HandoverAmt" min="1" readonly>
                            <label class="form-control-label">Cash Received</label>
                        </div>
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 ">
                        <div class="form-group float-label active">
                           <select class="form-control" name="HandoverUserId" required>
                               <option value="" selected>...</option>
                               <?php 
                                $sql = "SELECT id,Fname FROM tbl_users WHERE UnderFrId='$UnderFrId' AND id!='$UserId' AND Status=1 AND Roll NOT IN(1,5,55,9,22,23,63,3)";
                                $row = getList($sql);
                                foreach($row as $result){
                                ?>
                                <option value="<?php echo $result['id'];?>"><?php echo ucwords(strtolower($result['Fname'])); ?></option>
                                <?php } ?>
                           </select>
                            <label class="form-control-label">Received From</label>
                        </div>
                    </div>
                    <?php } ?>
                    
                  <!--  <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 ">
                        <div class="form-group float-label active">
                     <div id="dvMap" style="width: 100%; height: 300px">
    </div>
    </div>
                    </div>-->
                    </div>
<input type="hidden" name="userid" value="<?php echo $_SESSION['User']['id']; ?>" id="userid">

<input type="hidden" name="frlattitude" value="<?php echo $FrLattitude; ?>" id="frlattitude"> 

<input type="hidden" name="frlongitude" value="<?php echo $FrLongitude; ?>" id="frlongitude"> 



                      <input type="hidden" name="action" value="takeAttendance" id="action">  
                    <div class="card-footer">
                        <button class="btn btn-block btn-default rounded" type="submit" id="submit">Submit</button>
                        <span style="color:red;display:none;" id="errmsg">Please Mark Attendace From Your Outlet</span>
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

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
        previewImage.src = '#';
    }
}
</script>
