<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Add Pump Expense";
$UserId = $_SESSION['User']['id'];

// --- Upload dir (same as add-expenses-mult-prod / view-expense-details) ---
$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'employee_expenses' . DIRECTORY_SEPARATOR;
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}
define('PUMP_UPLOAD_DIR', $uploadDir);
define('PUMP_MAX_FILE_SIZE', 20 * 1024 * 1024); // 20 MB

function pumpSaveFile($fileKey, $type = 'image') {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    $f = $_FILES[$fileKey];
    if ($f['size'] > PUMP_MAX_FILE_SIZE) return '';
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if ($type === 'pdf') {
        if ($ext !== 'pdf') return '';
        $newName = rand(1, 99999) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $f['name']);
    } else {
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp');
        if (!in_array($ext, $allowed)) return '';
        $newName = md5(uniqid((string)rand(), true)) . '.' . ($ext === 'jpg' ? 'jpg' : $ext);
    }
    $dest = PUMP_UPLOAD_DIR . $newName;
    if (is_uploaded_file($f['tmp_name']) && move_uploaded_file($f['tmp_name'], $dest)) {
        return $newName;
    }
    return '';
}

function pumpSaveMultiple($fileKey) {
    $out = array();
    if (!isset($_FILES[$fileKey]) || !is_array($_FILES[$fileKey]['name'])) return $out;
    $names = $_FILES[$fileKey]['name'];
    for ($i = 0; $i < count($names); $i++) {
        if (empty($names[$i]) || (isset($_FILES[$fileKey]['error'][$i]) && $_FILES[$fileKey]['error'][$i] !== UPLOAD_ERR_OK)) continue;
        $f = array(
            'name' => $_FILES[$fileKey]['name'][$i],
            'type' => $_FILES[$fileKey]['type'][$i],
            'tmp_name' => $_FILES[$fileKey]['tmp_name'][$i],
            'error' => $_FILES[$fileKey]['error'][$i],
            'size' => $_FILES[$fileKey]['size'][$i]
        );
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp');
        if (!in_array($ext, $allowed) || $f['size'] > PUMP_MAX_FILE_SIZE) continue;
        $newName = md5(uniqid((string)rand(), true)) . '.' . ($ext === 'jpg' ? 'jpg' : $ext);
        $dest = PUMP_UPLOAD_DIR . $newName;
        if (is_uploaded_file($f['tmp_name']) && move_uploaded_file($f['tmp_name'], $dest)) {
            $out[] = $newName;
        }
    }
    return $out;
}

// --- Save (handle POST in same file) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Amount']) && isset($_POST['Narration'])) {
    $ExpenseDate = trim($_POST['ExpenseDate'] ?? '');
    $Amount = trim($_POST['Amount'] ?? '');
    $Narration = $conn->real_escape_string(trim($_POST['Narration'] ?? ''));
    $PaymentMode = $conn->real_escape_string(trim($_POST['PaymentMode'] ?? ''));
    $VedPhone = $conn->real_escape_string(trim($_POST['VedPhone'] ?? ''));
    $ExpCatId = (int)($_POST['ExpCatId'] ?? 0);
    $CreatedDate = date('Y-m-d');
    $FrId = $UserId;
    $TempPrdId = rand(10000, 99999);
    $TempPrdId2 = rand(10000, 99999);
    $ExpenseDateEsc = $conn->real_escape_string($ExpenseDate);
    $AmountEsc = $conn->real_escape_string($Amount);

    $Photo = pumpSaveFile('Photo', 'image');
    $photosMultiple = pumpSaveMultiple('MultiplePhotos');
    $MultiplePhotosStr = implode(',', $photosMultiple);
    $Photo3 = pumpSaveFile('Photo3', 'pdf');

    if ($ExpenseDate !== '' && $Amount !== '' && $Narration !== '' && $PaymentMode !== '') {
        $PhotoEsc = $conn->real_escape_string($Photo);
        $Photo3Esc = $conn->real_escape_string($Photo3);
        $MultiplePhotosEsc = $conn->real_escape_string($MultiplePhotosStr);
        // Ensure MultiplePhotos column exists (for pump expenses)
        $chk = $conn->query("SHOW COLUMNS FROM tbl_expense_request LIKE 'MultiplePhotos'");
        if ($chk && $chk->num_rows == 0) {
            $conn->query("ALTER TABLE tbl_expense_request ADD COLUMN MultiplePhotos TEXT NULL DEFAULT NULL");
        }
        $qx = "INSERT INTO tbl_expense_request SET 
            UserId='" . $conn->real_escape_string($UserId) . "',
            Status='0',
            Narration='$Narration',
            Amount='$AmountEsc',
            PaymentMode='$PaymentMode',
            ExpenseDate='$ExpenseDateEsc',
            CreatedDate='" . $conn->real_escape_string($CreatedDate) . "',
            CreatedBy='" . $conn->real_escape_string($UserId) . "',
            Gst='No',
            TempPrdId='$TempPrdId',
            TempPrdId2='$TempPrdId2',
            VedPhone='$VedPhone',
            FrId='" . $conn->real_escape_string($FrId) . "',
            ExpCatId='" . ($ExpCatId > 0 ? $ExpCatId : '0') . "',
            mult='1',
            AdminStatus=0,
            ManagerStatus=0,
            MrgBy=0,
            AccBy=0,
            SendToApproval='0',
            ModifedBy='" . $conn->real_escape_string($UserId) . "',
            ModifedDate='" . $conn->real_escape_string($CreatedDate) . "',
            Photo='$PhotoEsc',
            Photo3='$Photo3Esc',
            MultiplePhotos='$MultiplePhotosEsc'";
        $conn->query($qx);
        // Return 200 + HTML redirect so WebView (e.g. Flutter) does not treat 302 as failure
        header('HTTP/1.1 200 OK');
        header('Content-Type: text/html; charset=utf-8');
        $redirectUrl = 'view-pump-expenses.php?saved=1';
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($redirectUrl) . '"></head><body><p>Saving...</p><script>window.location.replace("' . addslashes($redirectUrl) . '");</script><a href="' . htmlspecialchars($redirectUrl) . '">Continue</a></body></html>';
        exit;
    }
}

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$row7 = null;
if ($id !== '') {
    $sql7 = "SELECT * FROM tbl_expense_request WHERE id='" . $conn->real_escape_string($id) . "'";
    $res7 = $conn->query($sql7);
    if ($res7 && $res7->num_rows > 0) $row7 = $res7->fetch_assoc();
}
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
        .app-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
        .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
        .app-input, .app-card .form-control{ width: 100% !important; border-radius: 12px; border: 2px solid #016bb5 !important; padding: 14px 15px !important; font-size: 16px !important; background: #f9fafc !important; color: #1a1a1a !important; min-height: 50px !important; -webkit-appearance: none !important; appearance: none !important; box-sizing: border-box !important; display: block !important; line-height: 1.5 !important; }
        .app-card .form-control:focus{ border-color: #016bb5 !important; background: #fff !important; box-shadow: 0 0 0 3px rgba(1,107,181,0.2) !important; outline: none !important; }
        .app-card .form-label, .app-card .form-control-label{ font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #666; }
        .app-submit, .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#6366f1); color: #fff !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .app-submit{ width: 100%; font-size: 16px; margin-top: 10px; }
        .app-submit:hover, .btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
        .upload-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .upload-card h2 {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 10px;
        }
        .upload-card .file-label {
            display: block;
            padding: 12px 16px;
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            font-weight: 500;
            color: #1565c0;
            margin-bottom: 8px;
        }
        .upload-card .file-label:active {
            background: #bbdefb;
        }
        .upload-card input[type="file"] {
            display: none;
        }
        .upload-card .hint {
            font-size: 0.8rem;
            color: #666;
            margin-top: 4px;
        }
        .old-file-link {
            display: inline-block;
            font-size: 13px;
            color: #007bff;
            text-decoration: underline;
            margin-top: 5px;
        }
        /* Submit loader overlay */
        #pump-submit-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 99999;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        #pump-submit-overlay.show { display: flex !important; }
        #pump-submit-overlay .spinner {
            width: 48px; height: 48px;
            border: 4px solid #e0e0e0;
            border-top-color: #016bb5;
            border-radius: 50%;
            animation: pump-spin 0.9s linear infinite;
        }
        #pump-submit-overlay .text { margin-top: 14px; font-size: 0.95rem; font-weight: 600; color: #333; }
        @keyframes pump-spin { to { transform: rotate(360deg); } }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <div id="pump-submit-overlay">
        <div class="spinner"></div>
        <div class="text">Saving...</div>
    </div>

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">

                <div class="app-card">
                    <div class="app-title">⛽ Add Pump Expense</div>
                    <form id="pump-expense-form" method="post" autocomplete="off" enctype="multipart/form-data">
                        <div class="card-body p-0">

                            <div class="form-group float-label active">
                                <select class="form-control" name="ExpCatId" id="ExpCatId">
                                    <option value="" disabled>Select Expense Category</option>
                                    <?php
                                    $cat_sql = "SELECT * FROM tbl_expenses_category WHERE Status=1 ORDER BY Name";
                                    $cat_list = getList($cat_sql);
                                    if (!is_array($cat_list)) $cat_list = array();
                                    foreach ($cat_list as $c) {
                                        $cid = (int)($c['id'] ?? 0);
                                        $cname = htmlspecialchars($c['Name'] ?? '');
                                        $sel = ($row7['ExpCatId'] ?? 0) == $cid ? ' selected' : '';
                                        echo '<option value="' . $cid . '"' . $sel . '>' . $cname . '</option>';
                                    }
                                    ?>
                                </select>
                                <label class="form-control-label">Expense Category</label>
                            </div>

                            <div class="form-group float-label active">
                                <input type="number" class="form-control" name="Amount" id="Amount" value="<?php echo htmlspecialchars($row7['Amount'] ?? ''); ?>" step="0.01" min="0" inputmode="decimal" required>
                                <label class="form-control-label">Amount</label>
                            </div>

                            <div class="form-group float-label active">
                                <input type="date" class="form-control" name="ExpenseDate" id="ExpenseDate" value="<?php echo htmlspecialchars($row7['ExpenseDate'] ?? date('Y-m-d')); ?>" required>
                                <label class="form-control-label">Expense Date</label>
                            </div>

                            <div class="form-group float-label active">
                                <select class="form-control" name="PaymentMode" id="PaymentMode" required>
                                    <option value="" disabled>Select Payment Type</option>
                                    <option value="Cash" <?php if (($row7['PaymentMode'] ?? '') == 'Cash') echo ' selected'; ?>>By Cash</option>
                                    <option value="Online" <?php if (($row7['PaymentMode'] ?? '') == 'Online') echo ' selected'; ?>>By Online</option>
                                </select>
                                <label class="form-control-label">Payment Type</label>
                            </div>

                            <div class="form-group float-label active">
                                <input type="tel" class="form-control" name="VedPhone" id="VedPhone" value="<?php echo htmlspecialchars($row7['VedPhone'] ?? ''); ?>" placeholder="" inputmode="numeric" pattern="[0-9]*" maxlength="15">
                                <label class="form-control-label">Vendor Mobile No</label>
                            </div>

                            <div class="form-group float-label active">
                                <input type="text" class="form-control" name="Narration" id="Narration" value="<?php echo htmlspecialchars($row7['Narration'] ?? ''); ?>" required>
                                <label class="form-control-label">Narration</label>
                            </div>

                            <!-- Single photo (from camera/gallery) -->
                            <div class="card upload-card">
                                <h2><i class="fa fa-camera"></i> Attach single photo</h2>
                                <label for="Photo" class="file-label">Take photo or choose image</label>
                                <input type="file" id="Photo" name="Photo" accept="image/jpeg,.jpg,.jpeg,.png,.gif,.webp">
                                <p class="hint">JPG, PNG, GIF or WebP. Opens camera on mobile.</p>
                                <?php if (!empty($row7['Photo'])) { ?>
                                    <a class="old-file-link" href="../uploads/employee_expenses/<?php echo htmlspecialchars($row7['Photo']); ?>" target="_blank">View existing</a>
                                <?php } ?>
                            </div>

                            <!-- Multiple photos (saved in separate field MultiplePhotos, comma-separated) -->
                            <div class="card upload-card">
                                <h2><i class="fa fa-images"></i> Attach multiple photos</h2>
                                <label for="MultiplePhotos" class="file-label">Choose multiple images</label>
                                <input type="file" id="MultiplePhotos" name="MultiplePhotos[]" accept="image/jpeg,.jpg,.jpeg,.png,.gif,.webp" multiple>
                                <p class="hint">Select one or more images. All are saved in the multiple-photos field.</p>
                                <?php
                                if (!empty($row7['MultiplePhotos'])) {
                                    $existing = array_filter(explode(',', $row7['MultiplePhotos']));
                                    foreach ($existing as $idx => $fn) {
                                        $fn = trim($fn);
                                        if ($fn === '') continue;
                                ?>
                                    <a class="old-file-link" href="../uploads/employee_expenses/<?php echo htmlspecialchars($fn); ?>" target="_blank">View photo <?php echo $idx + 1; ?></a>
                                <?php
                                    }
                                }
                                ?>
                            </div>

                            <!-- PDF -->
                            <div class="card upload-card">
                                <h2><i class="fa fa-file-pdf-o"></i> Attach PDF file</h2>
                                <label for="Photo3" class="file-label">Choose PDF</label>
                                <input type="file" id="Photo3" name="Photo3" accept=".pdf,application/pdf">
                                <p class="hint">PDF only.</p>
                                <?php if (!empty($row7['Photo3'])) { ?>
                                    <a class="old-file-link" href="../uploads/employee_expenses/<?php echo htmlspecialchars($row7['Photo3']); ?>" target="_blank">View existing PDF</a>
                                <?php } ?>
                            </div>

                        </div>
                        <div class="card-footer px-0 pb-0 pt-3">
                            <button class="app-submit" type="submit" name="submit" id="submit">Submit</button>
                        </div>
                    </form>
                    <script>
                    document.getElementById('pump-expense-form').addEventListener('submit', function() {
                        var overlay = document.getElementById('pump-submit-overlay');
                        var btn = document.getElementById('submit');
                        overlay.classList.add('show');
                        btn.disabled = true;
                    });
                    document.getElementById('VedPhone').addEventListener('input', function() {
                        this.value = this.value.replace(/[^0-9]/g, '');
                    });
                    </script>
                </div>

            </div>
        </div>
    </main>

    <?php include 'footer.php';?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>
</body>

</html>
