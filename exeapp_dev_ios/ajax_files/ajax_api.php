<?php
/**
 * Aadhaar OTP + Cashfree verification proxies (same behaviour as adm_kernel_go9477/ajax_files/ajax_api.php).
 * Requires logged-in employee session (exeapp_dev_ios).
 */
require_once __DIR__ . '/inc_bootstrap.php';

$surepassToken = getenv('SUREPASS_AADHAAR_TOKEN') ?: '';
$cashfreeClientId = getenv('CASHFREE_CLIENT_ID') ?: '';
$cashfreeClientSecret = getenv('CASHFREE_CLIENT_SECRET') ?: '';

if (isset($_POST['action']) && $_POST['action'] === 'sentAadharOtp') {
    $id_number = preg_replace('/\D/', '', $_POST['AadharNo'] ?? '');
    if (strlen($id_number) !== 12) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ERROR', 'message' => 'Aadhaar number must be 12 digits']);
        exit;
    }
    $curl = curl_init();
    $data = ['id_number' => $id_number];
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://sandbox.surepass.io/api/v1/aadhaar-v2/generate-otp',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $surepassToken
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    header('Content-Type: application/json');
    if ($response === false) {
        echo json_encode(['status' => 'ERROR', 'message' => 'cURL Error: ' . $err]);
    } else {
        $decoded = json_decode($response, true);
        $client_id = $decoded['data']['client_id'] ?? $decoded['client_id'] ?? null;
        if ($client_id) {
            echo json_encode(['status' => 'SUCCESS', 'ref_id' => $client_id, 'client_id' => $client_id]);
        } else {
            $msg = $decoded['message'] ?? $decoded['error'] ?? $response;
            echo json_encode(['status' => 'ERROR', 'message' => is_string($msg) ? $msg : json_encode($msg)]);
        }
    }
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'aadharOtpVerify') {
    $client_id = $_POST['ref_id'] ?? $_POST['client_id'] ?? '';
    $otp = $_POST['AadharOtp'] ?? '';
    if (empty($client_id) || strlen($otp) !== 6) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ERROR', 'message' => 'Invalid client_id or OTP']);
        exit;
    }
    $curl = curl_init();
    $data = ['client_id' => $client_id, 'otp' => $otp];
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://sandbox.surepass.io/api/v1/aadhaar-v2/submit-otp',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $surepassToken
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    header('Content-Type: application/json');
    if ($response === false) {
        echo json_encode(['status' => 'ERROR', 'message' => 'cURL Error: ' . $err]);
    } else {
        $decoded = json_decode($response, true);
        $success = isset($decoded['data']) || (isset($decoded['status']) && $decoded['status'] == 1);
        if ($success) {
            $d = $decoded['data'] ?? $decoded;
            $out = [
                'status' => 'SUCCESS',
                'ref_id' => $client_id,
                'name' => $d['full_name'] ?? $d['name'] ?? '',
                'address' => $d['full_address'] ?? $d['address'] ?? '',
                'dob' => $d['dob'] ?? '',
                'care_of' => $d['care_of'] ?? '',
                'email' => $d['email'] ?? ''
            ];
            echo json_encode($out);
        } else {
            $msg = $decoded['message'] ?? $decoded['error'] ?? $response;
            echo json_encode(['status' => 'ERROR', 'message' => is_string($msg) ? $msg : json_encode($msg)]);
        }
    }
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'panOtpVerify') {

    $curl = curl_init();
    $data = [
        "pan" => $_POST['PanCardNo'],
        "name" => 'MAHACHAI'
    ];
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.cashfree.com/verification/pan",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-client-id: " . $cashfreeClientId,
            "x-client-secret: " . $cashfreeClientSecret
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        echo $response;
    }
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'GstVerify') {
    $curl = curl_init();
    $data = [
        "GSTIN" => $_POST['GstNo'],
        "business_name" => 'MAHACHAI PRIVATE LIMITED'
    ];
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.cashfree.com/verification/gstin",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-client-id: " . $cashfreeClientId,
            "x-client-secret: " . $cashfreeClientSecret
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        echo $response;
    }
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'BankAccountVerify') {

    $curl = curl_init();
    $data = [
        "bank_account" => $_POST['AccountNo'],
        "ifsc" => $_POST['IfscCode'],
        "name" => 'John Doe',
        "phone" => '9999999999'
    ];
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.cashfree.com/verification/bank-account/sync",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-client-id: " . $cashfreeClientId,
            "x-client-secret: " . $cashfreeClientSecret
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        echo $response;
    }
    exit;
}

http_response_code(400);
header('Content-Type: text/plain; charset=UTF-8');
echo '';
