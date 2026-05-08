<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; background:#f6f7fa; }
.card-custom { border-radius: 16px !important; }
.btn-att { border-radius: 30px; padding:12px; font-size:16px; font-weight:600; }
#selfie-preview { max-width:100px; border-radius:10px; margin-top:10px; }
.shift-note { font-size:14px; color:#2e8b57; font-weight:600; }
</style>
</head>

<body>

<div class="container py-4">

    <h3 class="mb-3 fw-bold text-primary">Attendance</h3>

    <!-- Today Card -->
    <div class="card shadow-sm card-custom mb-3">
        <div class="card-body">
            <h5 class="mb-3 text-secondary fw-bold">Today’s Punch</h5>

            <div class="row text-center">
                <div class="col">
                    <button id="startBtn" class="btn btn-success btn-att w-100" onclick="openStartModal()">Start Attendance</button>
                </div>

                <div class="col">
                    <button id="endBtn" class="btn btn-danger btn-att w-100" onclick="openEndModal()">End Attendance</button>
                </div>
            </div>

            <div id="shiftMessage" class="mt-3 shift-note text-center"></div>
        </div>
    </div>

    <!-- Previous attendance -->
    <div class="card shadow-sm card-custom">
        <div class="card-body">
            <h5 class="fw-bold text-secondary">Today's Records</h5>
            <div id="attendanceRecords" class="mt-2"></div>
        </div>
    </div>

</div>

<!-- START Attendance Modal -->
<div class="modal fade" id="startModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Start Attendance</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="startForm" enctype="multipart/form-data">

<input type="hidden" name="action" value="takeAttendance">
<input type="hidden" name="userid" id="userid" value="<?= $_SESSION['User']['id'] ?>">
<input type="hidden" name="date" id="start_date">

<div class="mb-2">
<label class="form-label fw-bold">Upload Selfie</label>
<input type="file" class="form-control" name="Photo" accept="image/*" required onchange="previewSelfie(this)">
<img id="selfie-preview" style="display:none;">
</div>

<div class="mt-3">
<button class="btn btn-primary w-100 py-2">Submit</button>
</div>

</form>

</div>

</div>
</div>
</div>

<!-- END Attendance Modal -->
<div class="modal fade" id="endModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">End Attendance</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="endForm" enctype="multipart/form-data">
<input type="hidden" name="action" value="takeAttendance2">
<input type="hidden" name="userid" id="userid">
<input type="hidden" name="date" id="end_date">

<p id="nightMsg" class="shift-note"></p>

<div class="mb-2">
<label class="form-label fw-bold">Upload Selfie</label>
<input type="file" class="form-control" name="Photo2" accept="image/*" required>
</div>

<button class="btn btn-danger w-100 py-2">Submit</button>

</form>

</div>

</div>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>

// Set today's date for modals
function today(){
    return new Date().toISOString().slice(0,10);
}

// Load attendance status when page opens
$(document).ready(function(){
    $("#start_date").val(today());
    $("#end_date").val(today());
    checkStatus();
});

// Preview selfie
function previewSelfie(input){
    if(input.files && input.files[0]){
        let reader = new FileReader();
        reader.onload = function(e){
            $("#selfie-preview").attr("src", e.target.result).show();
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Check start/end attendance status
function checkStatus(){
    $.post("ajax_attendance.php", 
    {
        action:"checkToday",
        userid: $("#userid").val(),
        date: today()
    },
    function(res){
        if(res==1){ // Start exists
            $("#startBtn").prop("disabled", true);
            checkNightShift();
        } else {
            $("#startBtn").prop("disabled", false);
            $("#endBtn").prop("disabled", true);
        }
    });
}

// Check for night-shift and enable button accordingly
function checkNightShift(){
    let userid = $("#userid").val();

    $.post("get_last_start.php", {userid:userid}, function(result){

        result = JSON.parse(result);

        if(result.found == 0){
            $("#endBtn").prop("disabled", true);
            return;
        }

        let startDate = result.date;
        let startTime = result.time;
        let startHour = parseInt(startTime.split(":")[0]);

        let todayDate = today();
        let currentHour = new Date().getHours();

        // NIGHT SHIFT RULE
        if(startHour >= 18){
            
            if(startDate != todayDate){
                $("#endBtn").prop("disabled", false);
                $("#shiftMessage").html("Night Shift Detected — punch-out allowed");
            } 
            else {
                if(currentHour >= 23){ 
                    $("#endBtn").prop("disabled", false);
                }
                else {
                    $("#endBtn").prop("disabled", true);
                }
            }

        }
        else {
            // DAY SHIFT — allow after 7 PM
            if(currentHour >= 19){
                $("#endBtn").prop("disabled", false);
            } else {
                $("#endBtn").prop("disabled", true);
            }
        }

    });
}

// ----- OPEN MODALS -----

function openStartModal(){
    $("#startModal").modal("show");
}

function openEndModal(){
    let userid = $("#userid").val();

    $.post("get_last_start.php",{userid:userid},function(res){
        res = JSON.parse(res);

        if(res.found == 1){
            let startDate = res.date;
            let startTime = res.time;
            let startHour = parseInt(startTime.split(":")[0]);

            $("#nightMsg").html("");

            if(startHour >= 18 && startDate != today()){
                $("#nightMsg").html("Night Shift: This punch-out will be saved as <b>"+startDate+"</b>.");
            }
        }

        $("#endModal").modal("show");
    });
}


// ----- SUBMIT FORMS -----

$("#startForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url:"ajax_attendance.php",
        type:"POST",
        data:new FormData(this),
        processData:false,
        contentType:false,
        success:function(res){
            if(res==1){
                toastr.success("Start attendance marked!");
                $("#startModal").modal("hide");
                setTimeout(()=>location.reload(),1200);
            }
            else {
                toastr.error("Could not mark attendance.");
            }
        }
    });
});


$("#endForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url:"ajax_attendance.php",
        type:"POST",
        data:new FormData(this),
        processData:false,
        contentType:false,
        success:function(res){
            if(res==1){
                toastr.success("End attendance marked!");
                $("#endModal").modal("hide");
                setTimeout(()=>location.reload(),1200);
            }
        }
    });
});


</script>
