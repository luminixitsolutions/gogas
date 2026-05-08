<?php
/**
 * All-Type File Upload Page
 * Works with Flutter WebView app (file_upload_service.dart + webview_screen.dart).
 * Supports: camera photo, single gallery photo, multiple gallery photos, PDF, Excel.
 * Stores each upload in table: all_type_uploads (run all_type_uploads_table.sql first).
 */

session_start();

// Configuration
define('UPLOAD_BASE_DIR', __DIR__ . '/uploads/all_type/');
define('MAX_FILE_SIZE', 20 * 1024 * 1024);   // 20 MB per file
define('MAX_TOTAL_SIZE', 100 * 1024 * 1024); // 100 MB total per request

// Optional: include database to save upload records (create table with all_type_uploads_table.sql)
$db = null;
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
    try {
        $database = new Database();
        $db = $database->getConnection();
    } catch (Exception $e) {
        $db = null;
    }
}

$allowed_image_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
$allowed_pdf_ext   = ['pdf'];
$allowed_excel_ext = ['xlsx', 'xls', 'csv', 'ods'];

$allowed_image_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];
$allowed_pdf_mimes   = ['application/pdf'];
$allowed_excel_mimes = [
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/vnd.ms-excel',
    'text/csv',
    'text/plain',
    'application/vnd.oasis.opendocument.spreadsheet',
    'application/zip',           // xlsx is zip-based; some servers report this
    'application/octet-stream',
];

// Ensure upload directory exists
if (!is_dir(UPLOAD_BASE_DIR)) {
    mkdir(UPLOAD_BASE_DIR, 0755, true);
}

$uploadResult = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadResult = ['files' => [], 'errors' => []];

    // Optional: get user_id, lat, lng from form (Flutter sends these)
    $userId = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
    $lat    = isset($_POST['lat']) ? trim($_POST['lat']) : '';
    $lng    = isset($_POST['lng']) ? trim($_POST['lng']) : '';

    $totalSize = 0;

    // 1) Camera photo (single) - name: photo_camera, accept: image/jpeg
    if (!empty($_FILES['photo_camera']['name']) && $_FILES['photo_camera']['error'] === UPLOAD_ERR_OK) {
        $res = validateAndSave($_FILES['photo_camera'], 'image', 'photo_camera', $userId, $totalSize, null, $lat, $lng, $db);
        if ($res['error']) $uploadResult['errors'][] = $res['error'];
        else { $uploadResult['files']['photo_camera'] = basename($_FILES['photo_camera']['name']); }
    }

    // 2) Gallery single photo - name: photo_gallery, accept: image/png
    if (!empty($_FILES['photo_gallery']['name']) && $_FILES['photo_gallery']['error'] === UPLOAD_ERR_OK) {
        $res = validateAndSave($_FILES['photo_gallery'], 'image', 'photo_gallery', $userId, $totalSize, null, $lat, $lng, $db);
        if ($res['error']) $uploadResult['errors'][] = $res['error'];
        else { $uploadResult['files']['photo_gallery'] = basename($_FILES['photo_gallery']['name']); }
    }

    // 3) Multiple gallery photos - name: photos_multiple[] (array)
    if (!empty($_FILES['photos_multiple']['name'][0])) {
        $count = count($_FILES['photos_multiple']['name']);
        $saved = [];
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name'     => $_FILES['photos_multiple']['name'][$i],
                'type'     => $_FILES['photos_multiple']['type'][$i],
                'tmp_name' => $_FILES['photos_multiple']['tmp_name'][$i],
                'error'    => $_FILES['photos_multiple']['error'][$i],
                'size'     => $_FILES['photos_multiple']['size'][$i],
            ];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $res = validateAndSave($file, 'image', 'photos_multiple', $userId, $totalSize, $i, $lat, $lng, $db);
                if ($res['error']) $uploadResult['errors'][] = $res['error'];
                else $saved[] = $file['name'];
            }
        }
        if (!empty($saved)) $uploadResult['files']['photos_multiple'] = $saved;
    }

    // 4) PDF - name: file_pdf
    if (!empty($_FILES['file_pdf']['name']) && $_FILES['file_pdf']['error'] === UPLOAD_ERR_OK) {
        $res = validateAndSave($_FILES['file_pdf'], 'pdf', 'file_pdf', $userId, $totalSize, null, $lat, $lng, $db);
        if ($res['error']) $uploadResult['errors'][] = $res['error'];
        else { $uploadResult['files']['file_pdf'] = basename($_FILES['file_pdf']['name']); }
    }

    // 5) Excel - name: file_excel
    if (!empty($_FILES['file_excel']['name']) && $_FILES['file_excel']['error'] === UPLOAD_ERR_OK) {
        $res = validateAndSave($_FILES['file_excel'], 'excel', 'file_excel', $userId, $totalSize, null, $lat, $lng, $db);
        if ($res['error']) $uploadResult['errors'][] = $res['error'];
        else { $uploadResult['files']['file_excel'] = basename($_FILES['file_excel']['name']); }
    }

    if ($totalSize > MAX_TOTAL_SIZE) {
        $uploadResult['errors'][] = 'Total upload size exceeds ' . (MAX_TOTAL_SIZE / 1024 / 1024) . ' MB.';
    }

    if (empty($uploadResult['files']) && !empty($uploadResult['errors'])) {
        $errors = $uploadResult['errors'];
    } elseif (empty($uploadResult['files']) && empty($uploadResult['errors'])) {
        $errors[] = 'No files were selected or uploaded.';
    }
}

function validateAndSave($file, $type, $fieldName, $userId, &$totalSize, $index = null, $lat = '', $lng = '', $db = null) {
    $out = ['error' => null, 'saved_path' => null];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $out['error'] = 'Upload error for ' . ($file['name'] ?? $fieldName) . ' (code: ' . $file['error'] . ')';
        return $out;
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        $out['error'] = ($file['name'] ?? $fieldName) . ' exceeds max size ' . (MAX_FILE_SIZE / 1024 / 1024) . ' MB.';
        return $out;
    }
    $totalSize += $file['size'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
    $safeName = pathinfo($safeName, PATHINFO_FILENAME) . '.' . $ext;

    if ($type === 'image') {
        $allowed_ext = $GLOBALS['allowed_image_ext'];
        $allowed_mimes = $GLOBALS['allowed_image_mimes'];
    } elseif ($type === 'pdf') {
        $allowed_ext = $GLOBALS['allowed_pdf_ext'];
        $allowed_mimes = $GLOBALS['allowed_pdf_mimes'];
    } else {
        $allowed_ext = $GLOBALS['allowed_excel_ext'];
        $allowed_mimes = $GLOBALS['allowed_excel_mimes'];
    }

    if (!in_array($ext, $allowed_ext)) {
        $out['error'] = 'Invalid file type for ' . $file['name'] . ' (expected: ' . implode(', ', $allowed_ext) . ').';
        return $out;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $mimeOk = in_array($mime, $allowed_mimes);
    if (!$mimeOk && in_array($ext, $allowed_ext)) {
        // Allow generic MIME when extension is correct (mobile/OS often send these)
        if (in_array($mime, ['application/octet-stream', 'text/plain'])) {
            $mimeOk = true;
        }
        // PDF from some devices
        if ($type === 'pdf' && $ext === 'pdf' && $mime === 'application/octet-stream') {
            $mimeOk = true;
        }
        // xlsx is zip-based; allow application/zip for .xlsx only
        if ($type === 'excel' && $ext === 'xlsx' && $mime === 'application/zip') {
            $mimeOk = true;
        }
    }
    if (!$mimeOk) {
        $out['error'] = 'Invalid file content for ' . $file['name'] . ' (detected: ' . $mime . ').';
        return $out;
    }

    $subDir = trim($userId) !== '' ? $userId : date('Y-m-d');
    $dir = UPLOAD_BASE_DIR . $subDir . '/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $unique = $index !== null ? (pathinfo($safeName, PATHINFO_FILENAME) . '_' . $index . '.' . $ext) : $safeName;
    $dest = $dir . time() . '_' . $unique;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $out['error'] = 'Failed to save file: ' . $file['name'];
        return $out;
    }
    $relativePath = $subDir . '/' . basename($dest);
    $out['saved_path'] = $relativePath;

    // Insert into all_type_uploads table if DB available
    if ($db) {
        try {
            $stmt = $db->prepare('INSERT INTO all_type_uploads (user_id, upload_type, original_name, saved_path, file_size, lat, lng) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $userId ?: null,
                $fieldName,
                $file['name'],
                $relativePath,
                (int) $file['size'],
                $lat !== '' ? $lat : null,
                $lng !== '' ? $lng : null,
            ]);
        } catch (Exception $e) {
            // Don't fail upload if DB insert fails
        }
    }
    return $out;
}

// Fetch recent uploads for table (if DB available)
$recentUploads = [];
if ($db) {
    try {
        $limit = (int) ($_GET['limit'] ?? 50);
        $limit = min(max($limit, 1), 200);
        $stmt = $db->query('SELECT id, user_id, upload_type, original_name, saved_path, file_size, lat, lng, created_at FROM all_type_uploads ORDER BY created_at DESC LIMIT ' . $limit);
        $recentUploads = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    } catch (Exception $e) {
        $recentUploads = [];
    }
}

// Optional: return JSON for API-style calls (e.g. from app)
$wantsJson = !empty($_GET['json']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $uploadResult !== null && $wantsJson) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($uploadResult);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Files - All Types</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f5f5f5;
            padding: 16px;
            max-width: 480px;
            margin: 0 auto;
        }
        h1 { font-size: 1.5rem; margin-bottom: 16px; color: #333; }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .card h2 { font-size: 0.95rem; color: #555; margin-bottom: 10px; }
        label {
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
        label:active { background: #bbdefb; }
        input[type="file"] { display: none; }
        .file-selected-text { color: #2e7d32; font-size: 12px; margin-top: 6px; font-weight: 600; }
        .hint { font-size: 0.8rem; color: #666; margin-top: 4px; }
        .btn-submit {
            width: 100%;
            padding: 14px;
            margin-top: 16px;
            background: #2196f3;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:active { background: #1976d2; }
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 12px; }
        .msg.success { background: #e8f5e9; color: #1b5e20; border: 1px solid #81c784; }
        .msg.error { background: #ffebee; color: #b71c1c; border: 1px solid #e57373; }
        ul { margin: 8px 0 0 16px; }
        .table-wrap { overflow-x: auto; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.85rem; }
        th { background: #2196f3; color: #fff; font-weight: 600; }
        tr:hover { background: #f5f5f5; }
        .table-title { font-size: 1.1rem; margin-bottom: 10px; color: #333; }
        .size-cell { white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Upload Files</h1>

    <?php if ($uploadResult !== null && !empty($uploadResult['files'])): ?>
        <div class="msg success">
            <strong>Upload successful</strong>
            <ul>
                <?php foreach ($uploadResult['files'] as $key => $val): ?>
                    <li><?php echo htmlspecialchars($key); ?>: <?php echo is_array($val) ? implode(', ', array_map('htmlspecialchars', $val)) : htmlspecialchars($val); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($uploadResult['errors'])): ?>
        <div class="msg error">
            <strong>Errors</strong>
            <ul>
                <?php foreach ($uploadResult['errors'] as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="msg error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($recentUploads)): ?>
        <div class="card">
            <p class="table-title">Recent uploads</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Type</th>
                            <th>File name</th>
                            <th>Size</th>
                            <th>Location</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUploads as $row): ?>
                        <tr>
                            <td><?php echo (int) $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['user_id'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['upload_type'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['original_name'] ?? '—'); ?></td>
                            <td class="size-cell"><?php echo number_format((int) $row['file_size'] / 1024, 1); ?> KB</td>
                            <td><?php echo htmlspecialchars(trim($row['lat'] ?? '') !== '' ? ($row['lat'] . ', ' . $row['lng']) : '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at'] ?? '—'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" action="">
        <?php
        // Preserve user_id, lat, lng from query string so Flutter app can append them
        $q = [];
        if (!empty($_GET['user_id'])) $q['user_id'] = $_GET['user_id'];
        if (isset($_GET['lat'])) $q['lat'] = $_GET['lat'];
        if (isset($_GET['lng'])) $q['lng'] = $_GET['lng'];
        if (!empty($q)):
            foreach ($q as $k => $v):
        ?>
        <input type="hidden" name="<?php echo htmlspecialchars($k); ?>" value="<?php echo htmlspecialchars($v); ?>">
        <?php endforeach; endif; ?>

        <div class="card">
            <h2>Photo from camera</h2>
            <label for="photo_camera">Take photo</label>
            <input type="file" id="photo_camera" name="photo_camera" accept="image/jpeg,.jpg,.jpeg">
            <p class="hint">Opens camera directly (JPG).</p>
        </div>

        <div class="card">
            <h2>Photo from gallery</h2>
            <label for="photo_gallery">Choose one photo</label>
            <input type="file" id="photo_gallery" name="photo_gallery" accept="image/png,.png">
            <p class="hint">Opens gallery for a single image (PNG).</p>
        </div>

        <div class="card">
            <h2>Multiple photos from gallery</h2>
            <label for="photos_multiple">Choose multiple photos</label>
            <input type="file" id="photos_multiple" name="photos_multiple[]" accept=".pngm" multiple>
            <p class="hint">Opens gallery to select multiple images.</p>
        </div>

        <div class="card">
            <h2>PDF document</h2>
            <label for="file_pdf">Choose PDF</label>
            <input type="file" id="file_pdf" name="file_pdf" accept=".pdf,application/pdf">
            <p class="hint">PDF only.</p>
        </div>

        <div class="card">
            <h2>Excel / spreadsheet</h2>
            <label for="file_excel">Choose Excel or CSV</label>
            <input type="file" id="file_excel" name="file_excel" accept=".xlsx,.xls,.csv,.ods,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv">
            <p class="hint">XLSX, XLS, CSV, ODS.</p>
        </div>

        <button type="submit" class="btn-submit">Upload</button>
    </form>
</body>
</html>
