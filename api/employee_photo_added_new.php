<?php
/**
 * Employee Photo Added Confirmation API
 * Called when a user adds photos for an employee in the app.
 * Admin can see which employees had photos added and by which user.
 * POST: employee_id, employee_name, user_id (form or JSON) - stores and returns inserted id.
 *       Optional: send employee photos as multipart "photos[]" - saved to uploads/employee_photo_added/.
 * GET: returns last 50 log entries (for admin to verify data is stored), including photo_paths.
 * Deploy this file to the same backend as your app's baseUrl (e.g. gogasconnect.com/gogas/api).
 */

// Prevent 500 from showing as empty body - always return JSON on error.
// Try multiple config paths: api/database.php (server), then config/database.php (local), etc.
$db_loaded = false;
foreach ([__DIR__ . '/database.php', __DIR__ . '/../config/database.php', __DIR__ . '/../apidatabase.php', __DIR__ . '/config.php'] as $path) {
    if (is_file($path)) {
        try {
            require_once $path;
            $db_loaded = true;
            break;
        } catch (Throwable $e) {
            // continue to next path
        }
    }
}
if (!$db_loaded || !class_exists('Database')) {
    header('Content-Type: application/json; charset=UTF-8');
    http_response_code(200);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database config not found. Add api/database.php, config/database.php, or apidatabase.php with a Database class.',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// Prefer uploads next to api folder; fallback to uploads inside api (writable on many hosts)
define('EMPLOYEE_PHOTO_ADDED_UPLOAD_DIR', dirname(__DIR__) . '/uploads/employee_photo_added/');
define('EMPLOYEE_PHOTO_ADDED_UPLOAD_DIR_FALLBACK', __DIR__ . '/uploads/employee_photo_added/');
define('EMPLOYEE_PHOTO_ADDED_MAX_KB', 15); // max size per saved photo in KB

/**
 * Resize and compress image to at most max_bytes. Saves as JPEG.
 * Returns true if saved to $dest_path, false on failure.
 */
function employee_photo_compress_to_max($src_path, $dest_path, $max_bytes) {
    if (!function_exists('imagecreatefromjpeg') || !function_exists('imagejpeg')) {
        return false;
    }
    $info = @getimagesize($src_path);
    if (!$info || empty($info[0]) || empty($info[1])) {
        return false;
    }
    $w = (int) $info[0];
    $h = (int) $info[1];
    $img = null;
    switch ($info[2]) {
        case IMAGETYPE_JPEG:
            $img = @imagecreatefromjpeg($src_path);
            break;
        case IMAGETYPE_PNG:
            $img = @imagecreatefrompng($src_path);
            if ($img) {
                imagealphablending($img, false);
                imagesavealpha($img, true);
            }
            break;
        case IMAGETYPE_GIF:
            $img = @imagecreatefromgif($src_path);
            break;
        default:
            return false;
    }
    if (!$img) {
        return false;
    }
    $max_dim = 280; // target ~15 KB with JPEG quality 50–70
    if ($w > $max_dim || $h > $max_dim) {
        if ($w >= $h) {
            $nw = $max_dim;
            $nh = (int) round($h * ($max_dim / $w));
        } else {
            $nh = $max_dim;
            $nw = (int) round($w * ($max_dim / $h));
        }
        $resized = imagecreatetruecolor($nw, $nh);
        if (!$resized) {
            imagedestroy($img);
            return false;
        }
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img);
        $img = $resized;
        $w = $nw;
        $h = $nh;
    }
    $max_bytes = (int) $max_bytes;
    $quality = 72;
    while ($quality >= 15) {
        ob_start();
        imagejpeg($img, null, $quality);
        $blob = ob_get_clean();
        if ($blob !== false && strlen($blob) <= $max_bytes) {
            if (file_put_contents($dest_path, $blob) !== false) {
                imagedestroy($img);
                return true;
            }
        }
        $quality -= 12;
    }
    // Still over: shrink dimensions and try at low quality
    $w2 = (int) round($w * 0.6);
    $h2 = (int) round($h * 0.6);
    if ($w2 < 80) { $w2 = 80; $h2 = (int) round($h * (80 / $w)); }
    if ($h2 < 80) { $h2 = 80; $w2 = (int) round($w * (80 / $h)); }
    $small = imagecreatetruecolor($w2, $h2);
    if ($small) {
        imagecopyresampled($small, $img, 0, 0, 0, 0, $w2, $h2, $w, $h);
        imagedestroy($img);
        $img = $small;
        $w = $w2;
        $h = $h2;
        for ($q = 55; $q >= 15; $q -= 10) {
            ob_start();
            imagejpeg($img, null, $q);
            $blob = ob_get_clean();
            if ($blob !== false && strlen($blob) <= $max_bytes && file_put_contents($dest_path, $blob) !== false) {
                imagedestroy($img);
                return true;
            }
        }
    }
    if ($img) {
        imagedestroy($img);
    }
    return false;
}

if (function_exists('setCorsHeaders')) { setCorsHeaders(); } else {
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Origin: *");
}

// GET = list recent log entries so admin can verify data is stored
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $database = new Database();
        $db = $database->getConnection();
        if ($db === null) {
            sendJsonResponse('error', 'Database connection failed');
        }
        try {
            $db->exec("CREATE TABLE IF NOT EXISTS employee_photo_added_log_new (
                id INT AUTO_INCREMENT PRIMARY KEY,
                employee_id VARCHAR(64) NOT NULL,
                employee_name VARCHAR(255) NOT NULL,
                user_id VARCHAR(64) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                photo_paths TEXT NULL COMMENT 'JSON array of relative paths to uploaded photos',
                INDEX idx_employee_id (employee_id),
                INDEX idx_user_id (user_id),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (Exception $e) { /* ignore */ }
        try { @$db->exec("ALTER TABLE employee_photo_added_log_new ADD COLUMN photo_paths TEXT NULL"); } catch (Exception $e) { /* column may exist */ }
        $limit = isset($_GET['limit']) ? min(100, max(1, (int) $_GET['limit'])) : 50;
        $stmt = $db->query("SELECT id, employee_id, employee_name, user_id, created_at, photo_paths FROM employee_photo_added_log_new ORDER BY id DESC LIMIT " . (int) $limit);
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        sendJsonResponse('success', 'Photo added log (recent)', ['log' => $rows, 'count' => count($rows)]);
    } catch (Exception $e) {
        sendJsonResponse('error', 'Server error: ' . $e->getMessage());
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse('error', 'Only POST or GET allowed');
}

// Accept form (including multipart), or JSON body
$employee_id = '';
$employee_name = '';
$user_id = '';
if (!empty($_POST['employee_id'])) {
    $employee_id = trim($_POST['employee_id']);
    $employee_name = isset($_POST['employee_name']) ? trim($_POST['employee_name']) : '';
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
} else {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (is_array($data)) {
        $employee_id = isset($data['employee_id']) ? trim((string) $data['employee_id']) : '';
        $employee_name = isset($data['employee_name']) ? trim((string) $data['employee_name']) : '';
        $user_id = isset($data['user_id']) ? trim((string) $data['user_id']) : '';
    }
}

// Collect uploaded photo files (multipart: photos, photos[], or photo_0, photo_1, ...)
$uploaded_photos = [];
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'application/octet-stream'];
$max_size = 5 * 1024 * 1024; // 5MB
$allow_empty_type = true; // some clients don't send Content-Type

if (!empty($_FILES)) {
    $collect = function ($f) use ($max_size, $allowed_types, $allow_empty_type) {
        $names = is_array($f['name']) ? $f['name'] : [isset($f['name']) ? $f['name'] : ''];
        $tmp_names = is_array($f['tmp_name']) ? $f['tmp_name'] : [isset($f['tmp_name']) ? $f['tmp_name'] : ''];
        $errors = is_array($f['error']) ? $f['error'] : [isset($f['error']) ? $f['error'] : UPLOAD_ERR_NO_FILE];
        $sizes = is_array($f['size']) ? $f['size'] : [isset($f['size']) ? $f['size'] : 0];
        $types = is_array($f['type']) ? $f['type'] : [isset($f['type']) ? $f['type'] : ''];
        $out = [];
        foreach (array_keys($names) as $i) {
            $tn = isset($tmp_names[$i]) ? $tmp_names[$i] : '';
            $ty = isset($types[$i]) ? $types[$i] : '';
            $ok = $tn && isset($errors[$i]) && $errors[$i] === UPLOAD_ERR_OK && is_uploaded_file($tn) && isset($sizes[$i]) && $sizes[$i] <= $max_size && $sizes[$i] > 0;
            if ($ok && (($allow_empty_type && $ty === '') || in_array($ty, $allowed_types))) {
                $out[] = ['tmp_name' => $tn, 'name' => isset($names[$i]) ? $names[$i] : "photo_$i.jpg", 'type' => $ty ?: 'image/jpeg'];
            }
        }
        return $out;
    };
    if (isset($_FILES['photos'])) {
        $uploaded_photos = array_merge($uploaded_photos, $collect($_FILES['photos']));
    }
    if (isset($_FILES['photos[]'])) {
        $uploaded_photos = array_merge($uploaded_photos, $collect($_FILES['photos[]']));
    }
    foreach ($_FILES as $key => $f) {
        if ($key === 'photos' || $key === 'photos[]') { continue; }
        if (strpos($key, 'photo') === 0 && isset($f['tmp_name']) && is_uploaded_file($f['tmp_name']) && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= $max_size && $f['size'] > 0) {
            if ($allow_empty_type && (empty($f['type']) || in_array($f['type'], $allowed_types))) {
                $uploaded_photos[] = ['tmp_name' => $f['tmp_name'], 'name' => isset($f['name']) ? $f['name'] : 'photo.jpg', 'type' => !empty($f['type']) ? $f['type'] : 'image/jpeg'];
            }
        }
    }
}

if (function_exists('logApiRequest')) {
    try { logApiRequest('employee_photo_added', ['employee_id' => $employee_id, 'employee_name' => $employee_name, 'user_id' => $user_id]); } catch (Throwable $e) { /* ignore */ }
}

try {
    if ($employee_id === '' || $user_id === '') {
        $hint = (!empty($_FILES) && empty($_POST)) ? ' Request may be too large (increase post_max_size/upload_max_filesize in php.ini).' : '';
        sendJsonResponse('error', 'employee_id and user_id are required.' . $hint);
    }

    if ($employee_name === '') {
        $employee_name = 'Employee ' . $employee_id;
    }

    $database = new Database();
    $db = $database->getConnection();

    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }

    // Create table if not exists (ignore failure; table may already exist or use employee_photo_added_log.sql)
    try {
        $createTable = "CREATE TABLE IF NOT EXISTS employee_photo_added_log_new (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id VARCHAR(64) NOT NULL,
            employee_name VARCHAR(255) NOT NULL,
            user_id VARCHAR(64) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            photo_paths TEXT NULL,
            INDEX idx_employee_id (employee_id),
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $db->exec($createTable);
    } catch (Exception $e) {
        // Table might already exist or DB user cannot CREATE; try insert anyway
    }
    try { @$db->exec("ALTER TABLE employee_photo_added_log_new ADD COLUMN photo_paths TEXT NULL"); } catch (Exception $e) { /* column may exist */ }

    $photo_paths = [];
    if (!empty($uploaded_photos)) {
        $upload_dir = EMPLOYEE_PHOTO_ADDED_UPLOAD_DIR;
        if (!is_dir($upload_dir) && !@mkdir($upload_dir, 0755, true)) {
            $upload_dir = EMPLOYEE_PHOTO_ADDED_UPLOAD_DIR_FALLBACK;
            if (!is_dir($upload_dir) && !@mkdir($upload_dir, 0755, true)) {
                $upload_dir = null;
            }
        }
        if ($upload_dir && !is_writable($upload_dir)) {
            $upload_dir = EMPLOYEE_PHOTO_ADDED_UPLOAD_DIR_FALLBACK;
            if (!is_dir($upload_dir) && !@mkdir($upload_dir, 0755, true)) {
                $upload_dir = null;
            }
        }
        if ($upload_dir && is_writable($upload_dir)) {
            $base_name = preg_replace('/[^a-zA-Z0-9_-]/', '', $employee_id);
            $ts = time();
            $max_bytes = EMPLOYEE_PHOTO_ADDED_MAX_KB * 1024;
            $relative_prefix = (strpos($upload_dir, __DIR__) === 0) ? 'uploads/employee_photo_added/' : 'uploads/employee_photo_added/';
            foreach ($uploaded_photos as $idx => $file) {
                if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) { continue; }
                $filename = $base_name . '_' . $ts . '_' . $idx . '.jpg';
                $physical = rtrim($upload_dir, '/') . '/' . $filename;
                $saved = false;
                if (function_exists('imagecreatefromjpeg') && function_exists('imagejpeg')) {
                    $saved = employee_photo_compress_to_max($file['tmp_name'], $physical, $max_bytes);
                }
                if (!$saved) {
                    $saved = move_uploaded_file($file['tmp_name'], $physical);
                }
                if ($saved) {
                    $photo_paths[] = $relative_prefix . $filename;
                }
            }
        }
    }
    $photo_paths_json = empty($photo_paths) ? null : json_encode($photo_paths);

    $stmt = $db->prepare("INSERT INTO employee_photo_added_log_new (employee_id, employee_name, user_id, photo_paths) VALUES (?, ?, ?, ?)");
    $stmt->execute([$employee_id, $employee_name, $user_id, $photo_paths_json]);
    $inserted_id = (int) $db->lastInsertId();

    sendJsonResponse('success', 'Photo added confirmation recorded', [
        'id' => $inserted_id,
        'employee_id' => $employee_id,
        'employee_name' => $employee_name,
        'user_id' => $user_id,
        'photo_paths' => $photo_paths,
    ]);
} catch (Throwable $e) {
    if (function_exists('logApiRequest')) { try { logApiRequest('employee_photo_added', ['error' => $e->getMessage()]); } catch (Throwable $x) { /* ignore */ } }
    sendJsonResponse('error', 'Server error: ' . $e->getMessage());
}
