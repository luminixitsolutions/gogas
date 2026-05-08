<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include 'config.php';

$aadhaar = $_REQUEST['aadhaar'] ?? '';

// Validate Aadhaar
if (empty($aadhaar) || !preg_match('/^[0-9]{12}$/', $aadhaar)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid Aadhaar number"
    ]);
    exit;
}

// Try correct endpoint (MOST COMMON WORKING)
$url = SUREPASS_BASE_URL . "/api/v1/aadhaar-otp/generate";

$data = [
    "id_number" => $aadhaar
];

$headers = [
    "Content-Type: application/json",
    "Authorization: Bearer " . SUREPASS_TOKEN
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode([
        "success" => false,
        "curl_error" => curl_error($ch)
    ]);
    exit;
}

$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

echo json_encode([
    "success" => $httpcode == 200,
    "http_code" => $httpcode,
    "data" => $result
]);
?>