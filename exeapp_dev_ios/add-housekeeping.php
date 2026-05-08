<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'dbcontroller.php';
$PageName = "Add Housekeeping";
$UserId = $_SESSION['User']['id'];

$ShopName = isset($_SESSION['User']['ShopName']) ? trim($_SESSION['User']['ShopName']) : '';
if ($ShopName === '' && !empty($_SESSION['User']['UnderFrId'])) {
    $rowShop = getRecord("SELECT ShopName FROM tbl_users_bill WHERE id='" . (int)$_SESSION['User']['UnderFrId'] . "'");
    $ShopName = isset($rowShop['ShopName']) ? trim($rowShop['ShopName']) : '';
}
if ($ShopName === '') {
    $ShopName = isset($_SESSION['User']['Fname']) ? trim($_SESSION['User']['Fname']) : 'N/A';
}

$errors = isset($_SESSION['housekeeping_errors']) ? $_SESSION['housekeeping_errors'] : [];
$old = isset($_SESSION['housekeeping_old']) ? $_SESSION['housekeeping_old'] : [];
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $Proj_Title; ?> - Add Housekeeping</title>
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
    body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
    .app-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
    .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
    .app-card .form-control{ border-radius: 12px; border: 2px solid #016bb5 !important; background: #f9fafc !important; padding: 14px 15px !important; color: #1a1a1a !important; }
    .app-card .form-control:focus{ border-color: #016bb5 !important; background: #fff !important; box-shadow: 0 0 0 3px rgba(1,107,181,0.2) !important; outline: none !important; }
    .app-card .form-label{ font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #666; }
    .select-display-wrap{ position:relative; }
    .select-display-wrap select{ color:transparent !important; }
    .select-display-wrap select option{ color:#1a1a1a; }
    .select-display{ position:absolute; top:0;left:0;right:36px;bottom:0; pointer-events:none; display:flex; align-items:center; padding:14px 15px; color:#1a1a1a; font-size:1rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .app-submit{ width: 100%; padding: 14px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff; font-weight: 600; font-size: 16px; margin-top: 10px; }
    .app-submit:hover{ opacity: 0.9; }
    </style>
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>
        <div class="main-container">
            <div class="container">
                <div class="app-card">
                    <div class="card-body p-0">
                        <div class="app-title mb-3">🏠 Add Housekeeping</div>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $e): ?>
                                        <li><?php echo htmlspecialchars($e); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <form method="post" action="save-housekeeping.php" autocomplete="off">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-label">Pump Name</label>
                                    <div class="form-control-plaintext font-weight-medium"><?php echo htmlspecialchars($ShopName); ?></div>
                                    <input type="hidden" name="pump_name" value="<?php echo htmlspecialchars($ShopName); ?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="form-label">Inspection Date <span class="text-danger">*</span></label>
                                    <input type="date" name="inspection_date" class="form-control" required value="<?php echo htmlspecialchars($old['inspection_date'] ?? ''); ?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="form-label">Inspection Time <span class="text-danger">*</span></label>
                                    <input type="time" name="inspection_time" class="form-control" required value="<?php echo htmlspecialchars($old['inspection_time'] ?? ''); ?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="form-label">Shift <span class="text-danger">*</span></label>
                                    <div class="select-display-wrap">
                                    <select name="shift" class="form-control" required>
                                        <option value="">Select</option>
                                        <option value="Morning" <?php echo (isset($old['shift']) && $old['shift'] === 'Morning') ? 'selected' : ''; ?>>Morning</option>
                                        <option value="Afternoon" <?php echo (isset($old['shift']) && $old['shift'] === 'Afternoon') ? 'selected' : ''; ?>>Afternoon</option>
                                        <option value="Night" <?php echo (isset($old['shift']) && $old['shift'] === 'Night') ? 'selected' : ''; ?>>Night</option>
                                    </select>
                                    <div class="select-display"></div>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="form-label">Inspector Name <span class="text-danger">*</span></label>
                                    <input type="text" name="inspector_name" class="form-control" required maxlength="150" value="<?php echo htmlspecialchars($old['inspector_name'] ?? ''); ?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="form-label">Designation <span class="text-danger">*</span></label>
                                    <input type="text" name="designation" class="form-control" required maxlength="100" value="<?php echo htmlspecialchars($old['designation'] ?? ''); ?>">
                                </div>
                            </div>
                            <p class="mt-3 mb-2 font-weight-bold">Yes / No</p>
                            <div class="row">
                                <?php
                                $checks = [
                                    'forecourt_clean' => 'Forecourt clean',
                                    'pump_clean' => 'Pump clean',
                                    'no_oil_spillage' => 'No oil spillage',
                                    'drainage_clear' => 'Drainage clear',
                                    'garbage_bins_available' => 'Garbage bins available',
                                    'garbage_disposed' => 'Garbage disposed',
                                    'waiting_area_clean' => 'Waiting area clean',
                                    'office_clean' => 'Office clean',
                                ];
                                foreach ($checks as $name => $label):
                                    $checked = !empty($old[$name]) ? ' checked' : '';
                                ?>
                                <div class="form-group col-md-6 col-lg-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="<?php echo $name; ?>" id="<?php echo $name; ?>" value="1"<?php echo $checked; ?>>
                                        <label class="custom-control-label" for="<?php echo $name; ?>"><?php echo htmlspecialchars($label); ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="app-submit">Submit</button>
                                <!-- <button type="reset" class="btn btn-secondary rounded ml-2">Reset</button> -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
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
    $(function(){
        function updateSelectDisplays(){ $('.select-display-wrap').each(function(){ var s=$(this).find('select'); var t=s.find('option:selected').text(); $(this).find('.select-display').text(t||'Select'); }); }
        updateSelectDisplays();
        $('.select-display-wrap select').on('change', updateSelectDisplays);
    });
    </script>
</body>
</html>
