<?php
/**
 * Create Azure Face Liveness Session (STABLE VERSION)
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit();
}

require_once 'database.php';

$AZURE_ENDPOINT = getenv('AZURE_FACE_ENDPOINT') ?: 'https://face-liveness-ai.cognitiveservices.azure.com/';
$AZURE_KEY = getenv('AZURE_FACE_SUBSCRIPTION_KEY') ?: '';
$AZURE_API_VERSION = 'v1.2-preview.1';

function respondError($msg, $details = null) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $msg,
        'details' => $details
    ]);
    exit();
}

try {

    // DB
    $database = new Database();
    $conn = $database->getConnection();
    if (!$conn) respondError('Database connection failed');

    // Azure URL
    $azureUrl = $AZURE_ENDPOINT . "face/$AZURE_API_VERSION/detectLiveness/singleModal/sessions";

    $payload = json_encode([
        "livenessOperationMode" => "Passive"
    ]);

    $ch = curl_init($azureUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Ocp-Apim-Subscription-Key: $AZURE_KEY",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => $payload,

        // 🔥 IMPORTANT TIMEOUT FIXES
        CURLOPT_CONNECTTIMEOUT => 5,   // fail fast if Azure unreachable
        CURLOPT_TIMEOUT => 15,         // total max execution time
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    if ($curlError) {
        curl_close($ch);
        error_log("Azure CURL ERROR: " . $curlError);
        respondError("Azure connection failed", $curlError);
    }

    curl_close($ch);

    if ($httpCode !== 200 && $httpCode !== 201) {
        error_log("Azure HTTP ERROR ($httpCode): " . $response);
        respondError("Azure API error", "HTTP $httpCode");
    }

    $azureData = json_decode($response, true);

    if (!isset($azureData['sessionId'], $azureData['authToken'])) {
        error_log("Azure BAD RESPONSE: " . $response);
        respondError("Invalid Azure response", $response);
    }

    $sessionId = $azureData['sessionId'];
    $authToken = $azureData['authToken'];
    $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Save session
    $stmt = $conn->prepare("
        INSERT INTO liveness_sessions (session_id, auth_token, status, expires_at)
        VALUES (:session_id, :auth_token, 'CREATED', :expires_at)
    ");
    $stmt->execute([
        ':session_id' => $sessionId,
        ':auth_token' => $authToken,
        ':expires_at' => $expiresAt
    ]);

    echo json_encode([
        'success' => true,
        'sessionId' => $sessionId,
        'authToken' => $authToken,
        'expiresAt' => $expiresAt
    ]);

} catch (Throwable $e) {
    error_log("LIVENESS SESSION FATAL: " . $e->getMessage());
    respondError("Server error", $e->getMessage());
}
?>