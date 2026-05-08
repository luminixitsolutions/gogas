<?php
session_start();
include_once 'config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ================= UPLOAD DIRECTORY ================= */
$UPLOAD_DIR = $_SERVER['DOCUMENT_ROOT'] . '/uploads/vendor_expense/';

/* ================= IMAGE UPLOAD FUNCTION ================= */
function uploadImage($filename, $filesize, $tempfile)
{
    global $UPLOAD_DIR;

    if (!$filename) return '';

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed = ['png','jpg','jpeg'];
    if (!in_array($ext, $allowed)) return '';

    $new_name = md5(uniqid()) . '.' . $ext;
    $path = $UPLOAD_DIR . $new_name;

    list($w, $h) = getimagesize($tempfile);
    $src = ($ext === 'png')
        ? imagecreatefrompng($tempfile)
        : imagecreatefromjpeg($tempfile);

    $nw = 500;
    $nh = ($h / $w) * 500;

    $tmp = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($tmp, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagejpeg($tmp, $path, 90);

    imagedestroy($src);
    imagedestroy($tmp);

    return $new_name;
}

/* ================= SAVE DOCS ================= */
if (isset($_POST['action']) && $_POST['action'] === 'saveExpenses') {

    $id = $_POST['id'];

    /* ---------- IMAGE ---------- */
    $Photo = $_POST['OldPhoto'] ?? '';
    if (!empty($_FILES['Photo']['name']) && $_FILES['Photo']['error'] === 0) {
       // echo $_FILES['Photo']['name'];exit();
        $Photo = uploadImage(
            $_FILES['Photo']['name'],
            $_FILES['Photo']['size'],
            $_FILES['Photo']['tmp_name']
        );
    }

    /* ---------- PDF ---------- */
    $Photo2 = $_POST['OldPhoto2'] ?? '';
    if (!empty($_FILES['Photo2']['name']) && $_FILES['Photo2']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['Photo2']['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            $Photo2 = rand(100,999) . '_' . preg_replace('/\s+/', '_', $_FILES['Photo2']['name']);
            move_uploaded_file(
                $_FILES['Photo2']['tmp_name'],
                $UPLOAD_DIR . $Photo2
            );
        }
    }

    /* ---------- UPDATE DB ---------- */
    $conn->query("
        UPDATE tbl_vendor_expenses SET
        Photo='$Photo',
        Photo2='$Photo2'
        WHERE id='$id'
    ");

    echo 1;
    exit;
}

echo 0;
