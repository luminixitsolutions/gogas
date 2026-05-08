<?php
/**
 * Get Azure Face Liveness Result (STABLE VERSION)
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'GET only']);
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
    $sessionId = $_GET['sessionId'] ?? null;
    if (!$sessionId) respondError('sessionId required');

    $database = new Database();
    $conn = $database->getConnection();
    if (!$conn) respondError('Database connection failed');

    // Get stored session
    $stmt = $conn->prepare("SELECT * FROM liveness_sessions WHERE session_id = :session_id");
    $stmt->execute([':session_id' => $sessionId]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) respondError('Session not found');

    // Expiration check
    if ($session['expires_at'] && strtotime($session['expires_at']) < time()) {
        $conn->prepare("UPDATE liveness_sessions SET status='EXPIRED' WHERE session_id=:id")
             ->execute([':id' => $sessionId]);
        respondError('Session expired');
    }

    // Azure status check
    $azureUrl = $AZURE_ENDPOINT . "face/$AZURE_API_VERSION/detectLiveness/singleModal/sessions/" . urlencode($sessionId);

    $ch = curl_init($azureUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Ocp-Apim-Subscription-Key: $AZURE_KEY"
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        error_log("Azure CURL ERROR (result): " . $curlError);
        respondError("Azure connection failed", $curlError);
    }

    if ($httpCode !== 200) {
        error_log("Azure HTTP ERROR ($httpCode): " . $response);
        respondError("Azure API error", "HTTP $httpCode");
    }

    $azureData = json_decode($response, true);

    // If still processing
    if (!isset($azureData['livenessDecision'])) {
        echo json_encode([
            'success' => true,
            'status' => 'PROCESSING'
        ]);
        exit();
    }

    $decision = $azureData['livenessDecision'];
    $confidence = isset($azureData['confidence']) ? floatval($azureData['confidence']) : null;
    $status = 'COMPLETED';
    $errorMessage = $decision === 'Spoof' ? 'Spoof detected' : null;

    // Save result
    $update = $conn->prepare("
        UPDATE liveness_sessions
        SET status=:status,
            liveness_decision=:decision,
            confidence=:confidence,
            error_message=:error,
            updated_at=NOW()
        WHERE session_id=:id
    ");
    $update->execute([
        ':status' => $status,
        ':decision' => $decision,
        ':confidence' => $confidence,
        ':error' => $errorMessage,
        ':id' => $sessionId
    ]);

    echo json_encode([
        'success' => true,
        'status' => 'COMPLETED',
        'livenessDecision' => $decision,
        'confidence' => $confidence,
        'isLive' => $decision === 'RealFace'
    ]);

} catch (Throwable $e) {
    error_log("LIVENESS RESULT FATAL: " . $e->getMessage());
    respondError("Server error", $e->getMessage());
}
?>
