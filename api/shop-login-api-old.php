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

if ($mobile == '') {
    $response['message'] = 'Mobile number is required';
    echo json_encode($response);
    exit;
}

/* Escape value to avoid SQL break */
$mobile = mysqli_real_escape_string($conn, $mobile);

$sql = "
    SELECT id, ShopName,Fname, Phone,CustomerId,Address,Password 
    FROM tbl_users 
    WHERE Phone = '$mobile' 
      AND Roll IN (161,5)
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    $response['status']  = true;
    $response['message'] = 'User found';
    $response['user']    = [
        'id'       => $row['id'],
        'shopName' => !empty($row['ShopName']) ? $row['ShopName'] : $row['Fname'],
        'mobile'   => $row['Phone'],
        'CustomerId'   => $row['CustomerId'],
        'Address'   => $row['Address'],
        'Password'   => $row['Password']
    ];

} else {
    $response['message'] = 'Mobile number not registered';
}

echo json_encode($response);
?>
