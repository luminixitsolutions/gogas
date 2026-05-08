<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Housekeeping Inspection";
$UserId = $_SESSION['User']['id'];
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Housekeeping, Cleanliness & Maintenance Inspection - Gas Pump">
    <title><?php echo $Proj_Title; ?> - Housekeeping Inspection</title>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">
    <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
        .section-title { font-size: 1rem; font-weight: 600; color: #333; margin: 1rem 0 0.5rem; padding-bottom: 0.25rem; border-bottom: 1px solid #dee2e6; }
        .form-group.required .form-label::after { content: " *"; color: #dc3545; }
        .yesno-group { display: flex; gap: 1rem; flex-wrap: wrap; }
        .yesno-group label { margin-bottom: 0; font-weight: normal; cursor: pointer; }
        @media (max-width: 576px) { .card-body { padding: 0.75rem; } }
    </style>
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">
                <div class="card">
                    <form id="housekeeping-form" method="post" autocomplete="off" action="">
                        <div class="card-body">
                            <h5 class="mb-3">Housekeeping, Cleanliness &amp; Maintenance Inspection</h5>

                            <!-- Basic Info -->
                            <p class="section-title">Inspection Details</p>
                            <div class="row">
                                <div class="form-group col-md-6 required">
                                    <label class="form-label">Pump Name</label>
                                    <input type="text" name="pump_name" id="pump_name" class="form-control" placeholder="Pump name" required maxlength="150">
                                </div>
                                <div class="form-group col-md-6 required">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" id="location" class="form-control" placeholder="Location" required maxlength="150">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Pump Code</label>
                                    <input type="text" name="pump_code" id="pump_code" class="form-control" placeholder="Pump code" maxlength="50">
                                </div>
                                <div class="form-group col-md-3 required">
                                    <label class="form-label">Inspection Date</label>
                                    <input type="date" name="inspection_date" id="inspection_date" class="form-control" required>
                                </div>
                                <div class="form-group col-md-3 required">
                                    <label class="form-label">Inspection Time</label>
                                    <input type="time" name="inspection_time" id="inspection_time" class="form-control" required>
                                </div>
                                <div class="form-group col-md-4 required">
                                    <label class="form-label">Shift</label>
                                    <select name="shift" id="shift" class="form-control" required>
                                        <option value="">Select</option>
                                        <option value="Morning">Morning</option>
                                        <option value="Afternoon">Afternoon</option>
                                        <option value="Evening">Evening</option>
                                        <option value="Night">Night</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4 required">
                                    <label class="form-label">Inspector Name</label>
                                    <input type="text" name="inspector_name" id="inspector_name" class="form-control" placeholder="Inspector name" required maxlength="150">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="form-label">Designation</label>
                                    <input type="text" name="designation" id="designation" class="form-control" placeholder="Designation" maxlength="100">
                                </div>
                            </div>

                            <!-- Housekeeping -->
                            <p class="section-title">Housekeeping (Yes / No)</p>
                            <div class="row">
                                <?php
                                $housekeeping_fields = [
                                    'forecourt_clean' => 'Forecourt clean',
                                    'pump_clean' => 'Pump clean',
                                    'no_oil_spillage' => 'No oil spillage',
                                    'drainage_clear' => 'Drainage clear',
                                    'garbage_bins_available' => 'Garbage bins available',
                                    'garbage_disposed' => 'Garbage disposed properly',
                                    'waiting_area_clean' => 'Waiting area clean',
                                    'office_clean' => 'Office clean',
                                ];
                                foreach ($housekeeping_fields as $name => $label) {
                                    echo '<div class="form-group col-md-6 col-lg-3">';
                                    echo '<label class="form-label">' . htmlspecialchars($label) . '</label>';
                                    echo '<div class="yesno-group">';
                                    echo '<label><input type="radio" name="' . $name . '" value="1"> Yes</label>';
                                    echo '<label><input type="radio" name="' . $name . '" value="0"> No</label>';
                                    echo '</div></div>';
                                }
                                ?>
                            </div>

                            <!-- Cleanliness -->
                            <p class="section-title">Cleanliness</p>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-label">Washroom condition</label>
                                    <select name="washroom_condition" id="washroom_condition" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Good">Good</option>
                                        <option value="Fair">Fair</option>
                                        <option value="Poor">Poor</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Handwash available</label>
                                    <div class="yesno-group">
                                        <label><input type="radio" name="handwash_available" value="1"> Yes</label>
                                        <label><input type="radio" name="handwash_available" value="0"> No</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Drinking water clean</label>
                                    <div class="yesno-group">
                                        <label><input type="radio" name="drinking_water_clean" value="1"> Yes</label>
                                        <label><input type="radio" name="drinking_water_clean" value="0"> No</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Staff uniform clean</label>
                                    <div class="yesno-group">
                                        <label><input type="radio" name="staff_uniform_clean" value="1"> Yes</label>
                                        <label><input type="radio" name="staff_uniform_clean" value="0"> No</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Dustbin covered</label>
                                    <div class="yesno-group">
                                        <label><input type="radio" name="dustbin_covered" value="1"> Yes</label>
                                        <label><input type="radio" name="dustbin_covered" value="0"> No</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Maintenance -->
                            <p class="section-title">Maintenance Status</p>
                            <?php
                            $status_options = '<option value="">Select</option><option value="Good">Good</option><option value="Fair">Fair</option><option value="Poor">Poor</option><option value="N/A">N/A</option>';
                            $maintenance_fields = [
                                'dispensing_unit_status' => 'Dispensing unit',
                                'air_machine_status' => 'Air machine',
                                'generator_status' => 'Generator',
                                'fire_extinguisher_status' => 'Fire extinguisher',
                                'electrical_status' => 'Electrical',
                                'cctv_status' => 'CCTV',
                                'lighting_status' => 'Lighting',
                            ];
                            ?>
                            <div class="row">
                                <?php foreach ($maintenance_fields as $name => $label) {
                                    echo '<div class="form-group col-md-6 col-lg-4">';
                                    echo '<label class="form-label">' . htmlspecialchars($label) . '</label>';
                                    echo '<select name="' . $name . '" id="' . $name . '" class="form-control">' . $status_options . '</select>';
                                    echo '</div>';
                                } ?>
                            </div>

                            <!-- Other -->
                            <p class="section-title">Other</p>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label class="form-label">Safety hazard (if any)</label>
                                    <textarea name="safety_hazard" id="safety_hazard" class="form-control" rows="2" placeholder="Describe any safety hazard"></textarea>
                                </div>
                                <div class="form-group col-12">
                                    <label class="form-label">Action taken</label>
                                    <textarea name="action_taken" id="action_taken" class="form-control" rows="2" placeholder="Action taken"></textarea>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-label">Overall rating</label>
                                    <select name="overall_rating" id="overall_rating" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Excellent">Excellent</option>
                                        <option value="Good">Good</option>
                                        <option value="Fair">Fair</option>
                                        <option value="Poor">Poor</option>
                                    </select>
                                </div>
                                <div class="form-group col-12">
                                    <label class="form-label">Additional comments</label>
                                    <textarea name="additional_comments" id="additional_comments" class="form-control" rows="2" placeholder="Additional comments"></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="action" value="save">
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-block btn-default rounded" type="submit" name="submit" id="submit">Save Inspection</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <br><br><br><br>
    <?php include 'footer.php'; ?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>

    <script>
    $(document).ready(function() {
        var now = new Date();
        var today = now.toISOString().split('T')[0];
        var time = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
        $('#inspection_date').val(today);
        $('#inspection_time').val(time);

        $('#housekeeping-form').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#submit');
            $btn.prop('disabled', true).text('Saving...');
            $.ajax({
                url: 'save_housekeeping.php',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    $btn.prop('disabled', false).text('Save Inspection');
                    if (res.success) {
                        swal({ title: "Saved", text: res.message, type: "success", confirmButtonText: "OK" }, function() {
                            document.getElementById('housekeeping-form').reset();
                            $('#inspection_date').val(today);
                            $('#inspection_time').val(time);
                        });
                    } else {
                        swal({ title: "Error", text: res.message || "Failed to save.", type: "error", confirmButtonText: "OK" });
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Save Inspection');
                    swal({ title: "Error", text: "Request failed. Try again.", type: "error", confirmButtonText: "OK" });
                }
            });
        });
    });
    </script>
</body>
</html>
