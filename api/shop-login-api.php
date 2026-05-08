<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include 'config.php';

$response = [
    'status'  => false,
    'message' => '',
    'user'    => null
];

$mobile = trim($_REQUEST['mobile'] ?? '');
$lat    = trim($_REQUEST['lat'] ?? '');
$lng    = trim($_REQUEST['lng'] ?? '');

if ($mobile == '') {
    $response['message'] = 'Mobile number is required';
    echo json_encode($response);
    exit;
}

if ($lat == '' || $lng == '') {
    $response['message'] = 'Latitude and Longitude are required';
    echo json_encode($response);
    exit;
}

$mobile = mysqli_real_escape_string($conn, $mobile);

$sql = "
    SELECT id, ShopName, Fname, Phone, CustomerId, Address, Password, Lattitude, Longitude,Roll
    FROM tbl_users
    WHERE Phone = '$mobile'
      AND Roll IN (5,161)
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    $userLat = floatval($row['Lattitude']);
    $userLng = floatval($row['Longitude']);
     $roll = floatval($row['Roll']);

    $requestLat = floatval($lat);
    $requestLng = floatval($lng);

    // Haversine Formula
    $earthRadius = 6371000; // meters

    $dLat = deg2rad($requestLat - $userLat);
    $dLng = deg2rad($requestLng - $userLng);

    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($userLat)) * cos(deg2rad($requestLat)) *
         sin($dLng / 2) * sin($dLng / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $earthRadius * $c; // distance in meters

    // Always return user details
    $response['user'] = [
        'id'         => $row['id'],
        'shopName'   => !empty($row['ShopName']) ? $row['ShopName'] : $row['Fname'],
        'mobile'     => $row['Phone'],
        'CustomerId' => $row['CustomerId'],
        'Address'    => $row['Address'],
        'Password'   => $row['Password'],
        'distance'   => round($distance, 2)
    ];

if($roll == 161){
    $response['status']  = true;
    $response['message'] = 'Login Successfull';
}
else{
    if ($distance <= 500) {
        $response['status']  = true;
        $response['message'] = 'User within 100 meters';
    } else {
        $response['status']  = true;
        $response['message'] = 'User is outside 100 meters range';
    }
}
} else {
    $response['message'] = 'Mobile number not registered';
}

echo json_encode($response);
?>