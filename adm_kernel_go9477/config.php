<?php
error_reporting(0);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gogas";

/// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
// check connection 
if($conn->connect_error) {
    die("connection failed : " . $conn->connect_error);
} else {
    // echo "Successfully Connected";
}
$Proj_Title = "Confidence";
$SiteUrl = "https://mahabuddy.com/";
date_default_timezone_set("Asia/Kolkata");
/*$sms_username = "giradkatotp";
$sms_password = "ind123";
$sms_sender = "SAIAPP";
$site_url = "http://localhost/education";*/

function getList($sql){
  global $conn;
  $row3 = array();
  $res2 = $conn->query($sql);
  if ($res2) {
    while($row2 = $res2->fetch_assoc()){
      $row3[] = $row2;
    }
  }
  return $row3;
}

function getRecord($sql){
  global $conn;
    $res2 = $conn->query($sql);
    if (!$res2) {
        return null;
    }
	$row2 = $res2->fetch_assoc();
    return $row2;
}

function getRow($sql){
  global $conn;
    $res2 = $conn->query($sql);
    if (!$res2) {
        return 0;
    }
	$row2 = mysqli_num_rows($res2);
    return $row2;
}

function getFinYear(){
  if (date('m') <= 3) {//Upto June 2014-2015
    $financial_year = (date('Y')-1) . '-' . date('Y');
} else {//After June 2015-2016
    $financial_year = date('Y') . '-' . (date('Y') + 1);
}
return $financial_year;
}


/**
 * Validates that text/textarea input does not contain JavaScript, HTML tags, or other code.
 * Returns true if safe, false if dangerous content found.
 */
function isValidTextInput($str) {
    if (!is_string($str) || trim($str) === '') return true;
    $patterns = array(
        '/<script\b/i', '/<\/script\b/i',           // script tags
        '/on\w+\s*=/i',                              // event handlers: onclick=, onerror=, etc.
        '/javascript\s*:/i',                          // javascript: URLs
        '/<\?php/i', '/<\?=/i', '/<%[\s=]?/i',       // PHP/ASP tags
        '/<\s*\w+[\s>\/]/i',                         // HTML tags: <div, <img, etc.
        '/<\s*\/\s*\w+/i',                           // closing tags: </div
        '/\beval\s*\(/i', '/\bdocument\./i',         // JS eval, document
        '/\bwindow\./i', '/\balert\s*\(/i',          // JS window, alert
        '/\bfunction\s*\(/i', '/\bsetTimeout\s*\(/i',  // JS function, setTimeout
    );
    foreach ($patterns as $p) {
        if (preg_match($p, $str)) return false;
    }
    return true;
}

function parseCsvIds($val) {
    $ids = array();
    if (is_array($val)) {
        $parts = $val;
    } else {
        $parts = explode(',', (string)$val);
    }
    foreach ($parts as $p) {
        $n = (int)trim((string)$p);
        if ($n > 0) {
            $ids[] = $n;
        }
    }
    return array_values(array_unique($ids));
}

function getLoggedUserDivisionAccess($userId) {
    global $conn;
    $userId = (int)$userId;
    $zoneIds = array();
    $subZoneIds = array();
    if ($userId <= 0) {
        return array($zoneIds, $subZoneIds);
    }

    $u = getRecord("SELECT zone, ZoneId, SubZoneId, cpzones FROM tbl_users WHERE id='" . $conn->real_escape_string($userId) . "'");
    if (!empty($u)) {
        $zoneIds = parseCsvIds(!empty($u['zone']) ? $u['zone'] : $u['ZoneId']);
        $zoneIds = array_merge($zoneIds, parseCsvIds(!empty($u['cpzones']) ? $u['cpzones'] : ''));
        $subZoneIds = parseCsvIds($u['SubZoneId']);
    }

    $u2 = getRecord("SELECT cpsubzones, cpzones FROM tbl_users2 WHERE UserId='" . $conn->real_escape_string($userId) . "'");
    if (!empty($u2)) {
        if (!empty($u2['cpzones'])) {
            $zoneIds = array_merge($zoneIds, parseCsvIds($u2['cpzones']));
        }
        if (!empty($u2['cpsubzones'])) {
            $subZoneIds = array_merge($subZoneIds, parseCsvIds($u2['cpsubzones']));
        }
    }

    $zoneIds = array_values(array_unique(array_filter(array_map('intval', $zoneIds))));
    $subZoneIds = array_values(array_unique(array_filter(array_map('intval', $subZoneIds))));

    if (empty($zoneIds) && !empty($subZoneIds)) {
        $ids = implode(',', $subZoneIds);
        $rows = getList("SELECT DISTINCT CatId FROM tbl_sub_zone WHERE id IN ($ids) AND Status=1");
        foreach ($rows as $row) {
            if (!empty($row['CatId'])) {
                $zoneIds[] = (int)$row['CatId'];
            }
        }
        $zoneIds = array_values(array_unique(array_filter($zoneIds)));
    }

    return array($zoneIds, $subZoneIds);
}

/**
 * SQL fragment AND ... for tbl_users-style ZoneId + SubZoneId columns.
 * Empty zone + empty sub = no restriction (full access).
 */
function getDivisionScopeWhereSql($zoneIds, $subZoneIds, $zoneCol = 'ZoneId', $subCol = 'SubZoneId') {
    $zoneIds = array_values(array_unique(array_filter(array_map('intval', (array)$zoneIds))));
    $subZoneIds = array_values(array_unique(array_filter(array_map('intval', (array)$subZoneIds))));

    if (empty($zoneIds) && empty($subZoneIds)) {
        return '';
    }
    if (!empty($zoneIds) && empty($subZoneIds)) {
        return ' AND ' . $zoneCol . ' IN (' . implode(',', $zoneIds) . ')';
    }
    if (empty($zoneIds) && !empty($subZoneIds)) {
        return ' AND ' . $subCol . ' IN (' . implode(',', $subZoneIds) . ')';
    }
    return ' AND ' . $zoneCol . ' IN (' . implode(',', $zoneIds) . ') AND ' . $subCol . ' IN (' . implode(',', $subZoneIds) . ')';
}

/** Extra AND clause for tbl_zone dropdown (id column). */
function buildZoneDropdownSqlWhere($allowedZoneIds) {
    $z = array_values(array_unique(array_filter(array_map('intval', (array)$allowedZoneIds))));
    if (!empty($z)) {
        return ' AND id IN (' . implode(',', $z) . ')';
    }
    return '';
}

/**
 * Extra AND clause for tbl_sub_zone dropdowns / AJAX.
 * When both divisions and explicit sub-IDs are assigned, use OR so division-wide access still lists
 * all sub-zones under those divisions (not only rows whose id is in cpsubzones).
 */
function buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds) {
    $z = array_values(array_unique(array_filter(array_map('intval', (array)$allowedZoneIds))));
    $s = array_values(array_unique(array_filter(array_map('intval', (array)$allowedSubZoneIds))));
    if (empty($z) && empty($s)) {
        return '';
    }
    if (!empty($s) && !empty($z)) {
        return ' AND (id IN (' . implode(',', $s) . ') OR CatId IN (' . implode(',', $z) . '))';
    }
    if (!empty($s)) {
        return ' AND id IN (' . implode(',', $s) . ')';
    }
    return ' AND CatId IN (' . implode(',', $z) . ')';
}

/**
 * Reject out-of-scope division/sub filters from GET/POST (prevents URL tampering).
 * @return array{0:string,1:string} zone and sub values ('all' or numeric string)
 */
function sanitizeDivisionFilterSelection($reqZone, $reqSub, $allowedZoneIds, $allowedSubZoneIds) {
    $reqZone = isset($reqZone) ? (string)$reqZone : 'all';
    $reqSub = isset($reqSub) ? (string)$reqSub : 'all';
    $ez = array_map('intval', (array)$allowedZoneIds);
    $es = array_map('intval', (array)$allowedSubZoneIds);
    if (!empty($ez) && $reqZone !== 'all' && $reqZone !== '') {
        if (!in_array((int)$reqZone, $ez, true)) {
            $reqZone = 'all';
        }
    }
    if (!empty($es) && $reqSub !== 'all' && $reqSub !== '') {
        if (!in_array((int)$reqSub, $es, true)) {
            $reqSub = 'all';
        }
    }
    return array($reqZone, $reqSub);
}

/** Returns true if pump (franchise) id is within user's division scope. */
function isPumpIdInDivisionScope($pumpUserId, $allowedZoneIds, $allowedSubZoneIds) {
    global $conn;
    $pumpUserId = (int)$pumpUserId;
    if ($pumpUserId <= 0) {
        return true;
    }
    $scope = getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
    $r = getRecord("SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string((string)$pumpUserId) . "' AND Roll=5 AND Status=1" . $scope);
    return !empty($r['id']);
}

/** Any tbl_users row (employee, pump, etc.) matches division/sub scope. */
function isTblUsersIdInDivisionScope($userTableId, $allowedZoneIds, $allowedSubZoneIds) {
    global $conn;
    $userTableId = (int)$userTableId;
    if ($userTableId <= 0) {
        return true;
    }
    $scope = getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
    if ($scope === '') {
        return true;
    }
    $r = getRecord("SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string((string)$userTableId) . "'" . $scope);
    return !empty($r['id']);
}

$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(9,22,23) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "B".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}

$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(3) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "V".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}

$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(55) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "C".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(5) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "F".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "E".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/
/*
include('../libs/phpqrcode/qrlib.php');
$tempDir = '../barcodes/'; 
$sql = "SELECT * FROM `tbl_users` WHERE (Barcode='' OR  Barcode is null)";
$row = getList($sql);
foreach($row as $result){
$filename = $result['id'].".png";
$codeContents =  $result['Phone'];
QRcode::png($codeContents, $tempDir.''.$filename, QR_ECLEVEL_L, 5);
$Barcode = $filename;
$sql3 = "UPDATE tbl_users SET Barcode='$Barcode' WHERE id='".$result['id']."'";
$conn->query($sql3);
}*/
?>