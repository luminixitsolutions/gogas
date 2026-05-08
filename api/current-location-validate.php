<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

function distance($lat1, $lon1, $lat2, $lon2, $unit = "K") {
    if (($lat1 == $lat2) && ($lon1 == $lon2)) return 0;

    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;

    if ($unit == "K") return $miles * 1.609344; // KM
    if ($unit == "N") return $miles * 0.8684;

    return $miles;
}

// --------------------
// Get Parameters
// --------------------
$Latitude  = $_REQUEST['lat'] ?? '';
$Longitude = $_REQUEST['lng'] ?? '';
$user_id   = $_REQUEST['user_id'] ?? '';

// --------------------
// Validation
// --------------------
if ($Latitude === '' || $Longitude === '' || $user_id === '') {
    echo json_encode([
        "status" => false,
        "message" => "Latitude, Longitude or User ID missing"
    ]);
    exit;
}

// ⚠️ Basic safety (since not using prepared statements)
$user_id   = intval($user_id);
$Latitude  = floatval($Latitude);
$Longitude = floatval($Longitude);

// --------------------
// Fetch Stored Location
// --------------------
$sql = "SELECT id, Fname, ShopName, Lattitude, Longitude, Roll 
        FROM tbl_users 
        WHERE id = $user_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        "status" => false,
        "message" => "User not found"
    ]);
    exit;
}

$row = mysqli_fetch_assoc($result);

$FrLattitude = floatval($row['Lattitude']);
$FrLongitude = floatval($row['Longitude']);
$Roll        = intval($row['Roll']);

// --------------------
// 🚀 SPECIAL ROLE BYPASS
// --------------------
if ($Roll == 161) {
    echo json_encode([
        "status" => true,
        "message" => "Location check bypassed (Special Role)",
        "distance_meters" => 0
    ]);
    exit;
}

// --------------------
// Calculate Distance
// --------------------
$tot_dist_km = distance($Latitude, $Longitude, $FrLattitude, $FrLongitude, "K");
$tot_dist_m  = round($tot_dist_km * 1000, 2);

// --------------------
// Check 500 Meter Radius
// --------------------
if ($tot_dist_m <= 500) {
    echo json_encode([
        "status" => true,
        "message" => "Location matched within 100 meters",
        "distance_meters" => $tot_dist_m
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Location outside allowed range",
        "distance_meters" => $tot_dist_m
    ]);
}
exit;
?>
