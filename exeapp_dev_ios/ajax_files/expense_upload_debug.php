<?php
/**
 * Expense upload debug endpoint.
 * POST here to see exact $_POST and $_FILES keys PHP receives (no save).
 * The real save script (ajax_expenses_mult_prod.php) accepts:
 *   - Photo or Photo[] (image), Photo2[], Photo3 or Photo3[] (PDF), Photo4[]
 *   - Fallbacks: photo_camera → Photo, file_pdf → Photo3
 */
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$out = [
    'received' => $_SERVER['REQUEST_METHOD'],
    'POST_keys' => array_keys($_POST),
    'POST_count' => count($_POST),
    'FILES_keys' => array_keys($_FILES),
    'FILES_detail' => [],
];

foreach ($_FILES as $key => $arr) {
    $out['FILES_detail'][$key] = [
        'name' => $arr['name'],
        'type' => $arr['type'] ?? null,
        'error' => $arr['error'] ?? null,
        'size' => $arr['size'] ?? null,
        'tmp_name_set' => !empty($arr['tmp_name']),
        'is_array' => is_array($arr['name']),
    ];
}

echo json_encode($out, JSON_PRETTY_PRINT);
