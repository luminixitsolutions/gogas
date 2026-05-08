<?php
/**
 * Save Housekeeping Inspection Form
 * Uses mysqli with prepared statements. Returns JSON for AJAX or redirect with session message.
 */
session_start();
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$errors = [];
$required = [
    'pump_name'       => 'Pump Name',
    'location'        => 'Location',
    'inspection_date' => 'Inspection Date',
    'inspection_time' => 'Inspection Time',
    'shift'           => 'Shift',
    'inspector_name'  => 'Inspector Name',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

foreach ($required as $key => $label) {
    $val = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    if ($val === '') {
        $errors[] = $label . ' is required.';
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$pump_name       = trim($_POST['pump_name'] ?? '');
$location        = trim($_POST['location'] ?? '');
$pump_code       = trim($_POST['pump_code'] ?? '');
$inspection_date = trim($_POST['inspection_date'] ?? '');
$inspection_time = trim($_POST['inspection_time'] ?? '');
$shift           = trim($_POST['shift'] ?? '');
$inspector_name  = trim($_POST['inspector_name'] ?? '');
$designation     = trim($_POST['designation'] ?? '');

$forecourt_clean         = isset($_POST['forecourt_clean']) ? (int)($_POST['forecourt_clean'] === '1' || $_POST['forecourt_clean'] === 'Yes') : null;
$pump_clean              = isset($_POST['pump_clean']) ? (int)($_POST['pump_clean'] === '1' || $_POST['pump_clean'] === 'Yes') : null;
$no_oil_spillage         = isset($_POST['no_oil_spillage']) ? (int)($_POST['no_oil_spillage'] === '1' || $_POST['no_oil_spillage'] === 'Yes') : null;
$drainage_clear          = isset($_POST['drainage_clear']) ? (int)($_POST['drainage_clear'] === '1' || $_POST['drainage_clear'] === 'Yes') : null;
$garbage_bins_available  = isset($_POST['garbage_bins_available']) ? (int)($_POST['garbage_bins_available'] === '1' || $_POST['garbage_bins_available'] === 'Yes') : null;
$garbage_disposed        = isset($_POST['garbage_disposed']) ? (int)($_POST['garbage_disposed'] === '1' || $_POST['garbage_disposed'] === 'Yes') : null;
$waiting_area_clean      = isset($_POST['waiting_area_clean']) ? (int)($_POST['waiting_area_clean'] === '1' || $_POST['waiting_area_clean'] === 'Yes') : null;
$office_clean            = isset($_POST['office_clean']) ? (int)($_POST['office_clean'] === '1' || $_POST['office_clean'] === 'Yes') : null;

$washroom_condition   = trim($_POST['washroom_condition'] ?? '');
$handwash_available   = isset($_POST['handwash_available']) ? (int)($_POST['handwash_available'] === '1' || $_POST['handwash_available'] === 'Yes') : null;
$drinking_water_clean  = isset($_POST['drinking_water_clean']) ? (int)($_POST['drinking_water_clean'] === '1' || $_POST['drinking_water_clean'] === 'Yes') : null;
$staff_uniform_clean  = isset($_POST['staff_uniform_clean']) ? (int)($_POST['staff_uniform_clean'] === '1' || $_POST['staff_uniform_clean'] === 'Yes') : null;
$dustbin_covered      = isset($_POST['dustbin_covered']) ? (int)($_POST['dustbin_covered'] === '1' || $_POST['dustbin_covered'] === 'Yes') : null;

$dispensing_unit_status    = trim($_POST['dispensing_unit_status'] ?? '');
$air_machine_status        = trim($_POST['air_machine_status'] ?? '');
$generator_status          = trim($_POST['generator_status'] ?? '');
$fire_extinguisher_status  = trim($_POST['fire_extinguisher_status'] ?? '');
$electrical_status         = trim($_POST['electrical_status'] ?? '');
$cctv_status               = trim($_POST['cctv_status'] ?? '');
$lighting_status           = trim($_POST['lighting_status'] ?? '');

$safety_hazard        = trim($_POST['safety_hazard'] ?? '');
$action_taken         = trim($_POST['action_taken'] ?? '');
$overall_rating       = trim($_POST['overall_rating'] ?? '');
$additional_comments  = trim($_POST['additional_comments'] ?? '');

$sql = "INSERT INTO tbl_housekeeping_inspection (
  pump_name, location, pump_code, inspection_date, inspection_time, shift,
  inspector_name, designation,
  forecourt_clean, pump_clean, no_oil_spillage, drainage_clear,
  garbage_bins_available, garbage_disposed, waiting_area_clean, office_clean,
  washroom_condition, handwash_available, drinking_water_clean, staff_uniform_clean, dustbin_covered,
  dispensing_unit_status, air_machine_status, generator_status, fire_extinguisher_status,
  electrical_status, cctv_status, lighting_status,
  safety_hazard, action_taken, overall_rating, additional_comments
) VALUES (
  ?, ?, ?, ?, ?, ?, ?, ?,
  ?, ?, ?, ?, ?, ?, ?, ?,
  ?, ?, ?, ?, ?,
  ?, ?, ?, ?, ?, ?, ?,
  ?, ?, ?, ?
)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssssssssiiiiiiiisiiiisssssssssss',
    $pump_name, $location, $pump_code, $inspection_date, $inspection_time, $shift,
    $inspector_name, $designation,
    $forecourt_clean, $pump_clean, $no_oil_spillage, $drainage_clear,
    $garbage_bins_available, $garbage_disposed, $waiting_area_clean, $office_clean,
    $washroom_condition, $handwash_available, $drinking_water_clean, $staff_uniform_clean, $dustbin_covered,
    $dispensing_unit_status, $air_machine_status, $generator_status, $fire_extinguisher_status,
    $electrical_status, $cctv_status, $lighting_status,
    $safety_hazard, $action_taken, $overall_rating, $additional_comments
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo json_encode(['success' => true, 'message' => 'Inspection saved successfully.', 'id' => mysqli_insert_id($conn)]);
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    echo json_encode(['success' => false, 'message' => 'Failed to save: ' . $err]);
}
