<?php
/**
 * Server-side DataTables JSON for pump/office/plant list views.
 * Requires before include:
 *   $PUMP_LIST_DT_WHERE_EXTRA — SQL fragment (AND not included), e.g. "tu.PumpType=1 AND tu.Roll=5 AND tu.id!=8757"
 *   $PUMP_LIST_DT_EDIT_PATH   — e.g. "add-customer.php" or "add-office.php"
 */

if (!isset($PUMP_LIST_DT_WHERE_EXTRA) || !isset($PUMP_LIST_DT_EDIT_PATH)) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'draw' => (int)($_POST['draw'] ?? 0),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => array(),
        'error' => 'Invalid configuration',
    ));
    exit;
}

$pumpExportCsv = isset($_REQUEST['export']) && $_REQUEST['export'] === 'csv';

if (!$pumpExportCsv) {
    header('Content-Type: application/json; charset=utf-8');
}

if (!isset($_SESSION['Admin']['id'])) {
    if ($pumpExportCsv) {
        header('HTTP/1.0 403 Forbidden');
        exit('Unauthorized');
    }
    echo json_encode(array(
        'draw' => (int)($_POST['draw'] ?? 0),
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => array(),
        'error' => 'Unauthorized',
    ));
    exit;
}

if (!isset($Options) || !is_array($Options)) {
    $optStr = '';
    if (!empty($_SESSION['Admin']['Options2'])) {
        $optStr = (string)$_SESSION['Admin']['Options2'];
    } elseif (!empty($_SESSION['Admin']['Options'])) {
        $optStr = (string)$_SESSION['Admin']['Options'];
    }
    $Options = array();
    foreach (explode(',', $optStr) as $op) {
        $op = trim($op);
        if ($op !== '') {
            $Options[] = $op;
        }
    }
}

$user_id = (int)$_SESSION['Admin']['id'];
list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);

if ($pumpExportCsv) {
    $searchValue = isset($_REQUEST['search']) ? trim((string)$_REQUEST['search']) : '';
} else {
    $draw = (int)($_POST['draw'] ?? 0);
    $start = max(0, (int)($_POST['start'] ?? 0));
    $length = (int)($_POST['length'] ?? 50);
    if ($length < 1) {
        $length = 50;
    }
    if ($length > 500) {
        $length = 500;
    }
    $searchValue = isset($_POST['search']['value']) ? trim((string)$_POST['search']['value']) : '';
}

$zoneReq = isset($_REQUEST['ZoneId']) ? $_REQUEST['ZoneId'] : 'all';
$subReq = isset($_REQUEST['SubZoneId']) ? $_REQUEST['SubZoneId'] : 'all';
list($zoneReq, $subReq) = sanitizeDivisionFilterSelection($zoneReq, $subReq, $allowedZoneIds, $allowedSubZoneIds);

$ownFr = isset($_REQUEST['OwnFranchise']) ? $_REQUEST['OwnFranchise'] : 'all';
$fromDate = isset($_REQUEST['FromDate']) ? trim((string)$_REQUEST['FromDate']) : '';
$toDate = isset($_REQUEST['ToDate']) ? trim((string)$_REQUEST['ToDate']) : '';

function pump_list_franchise_badge($id, $conn) {
    if (empty($id)) {
        return '<span class="badge badge-pill bg-secondary">Not Assigned</span>';
    }
    $id = (int)$id;
    $sql = "SELECT Name FROM tbl_fr_model WHERE id=$id AND Status=1 LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if (!$res || mysqli_num_rows($res) === 0) {
        return '<span class="badge badge-pill bg-secondary">Not Assigned</span>';
    }
    $row = mysqli_fetch_assoc($res);
    $colors = array(
        'COCO' => '#28a745',
        'DODO' => '#ff9800',
        'JOCO' => '#17a2b8',
        'JODO' => '#dc3545',
        'LOCO' => '#6f42c1',
        'NON'  => '#6c757d',
    );
    $name = strtoupper($row['Name']);
    $color = isset($colors[$name]) ? $colors[$name] : '#6c757d';
    return '<span class="badge badge-pill" style="background:'.$color.';color:#fff;">'.$name.'</span>';
}

function pump_list_status_badge($v) {
    return ($v == '1')
        ? '<span class="badge badge-pill" style="background:#28a745;color:#fff;">Active</span>'
        : '<span class="badge badge-pill" style="background:red;color:#fff;">In-active</span>';
}

function pump_list_franchise_plain_name($id, $conn) {
    if (empty($id)) {
        return 'Not Assigned';
    }
    $id = (int)$id;
    $r = getRecord("SELECT Name FROM tbl_fr_model WHERE id=$id AND Status=1 LIMIT 1");
    return ($r && !empty($r['Name'])) ? $r['Name'] : 'Not Assigned';
}

function pump_list_build_where_parts($conn, $baseExtra, $zoneReq, $subReq, $ownFr, $fromDate, $toDate, $allowedZoneIds, $allowedSubZoneIds, $searchValue, $withSearch) {
    $parts = array($baseExtra);

    if ($ownFr !== '' && $ownFr !== 'all') {
        $parts[] = "tu.OwnFranchise='" . $conn->real_escape_string((string)$ownFr) . "'";
    }
    if ($zoneReq !== '' && $zoneReq !== 'all') {
        $parts[] = "tu.ZoneId='" . $conn->real_escape_string((string)$zoneReq) . "'";
    }

    $scope = getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
    if ($scope !== '') {
        $parts[] = trim(substr($scope, 5));
    }

    if ($fromDate !== '') {
        $parts[] = "DATE(tu.CreatedDate) >= '" . $conn->real_escape_string($fromDate) . "'";
    }
    if ($toDate !== '') {
        $parts[] = "DATE(tu.CreatedDate) <= '" . $conn->real_escape_string($toDate) . "'";
    }

    if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
        $allowed = array_map('intval', $_SESSION['allowed_states']);
        $allowed = array_filter($allowed);
        if (!empty($allowed)) {
            $parts[] = 'tu.StateId IN (' . implode(',', $allowed) . ')';
        }
    }

    if ($withSearch && $searchValue !== '') {
        $s = $conn->real_escape_string($searchValue);
        $parts[] = "(tu.CustomerId LIKE '%$s%' OR tu.ShopName LIKE '%$s%' OR tu.Phone LIKE '%$s%' OR tu.Phone2 LIKE '%$s%' OR tu.Address LIKE '%$s%' OR tu.Pincode LIKE '%$s%' OR ts.Name LIKE '%$s%' OR tc2.Name LIKE '%$s%' OR mz.Name LIKE '%$s%' OR tz.Name LIKE '%$s%' OR sz.Name LIKE '%$s%')";
    }

    return implode(' AND ', $parts);
}

$joins = "
    FROM tbl_users tu
    LEFT JOIN tbl_user_type tut ON tu.UserType=tut.id
    LEFT JOIN tbl_users tu2 ON tu2.id=tu.UnderUser
    LEFT JOIN tbl_users tu3 ON tu3.id=tu.UnderByBdm
    LEFT JOIN tbl_common_master tc ON tu.ModelType=tc.id
    LEFT JOIN tbl_state ts ON ts.id=tu.StateId
    LEFT JOIN tbl_city tc2 ON tc2.id=tu.CityId
    LEFT JOIN tbl_main_zone mz ON mz.id=tu.MainZoneId
    LEFT JOIN tbl_zone tz ON tz.id=tu.ZoneId
    LEFT JOIN tbl_sub_zone sz ON sz.id=tu.SubZoneId
";

$whereBase = pump_list_build_where_parts($conn, $PUMP_LIST_DT_WHERE_EXTRA, $zoneReq, $subReq, $ownFr, $fromDate, $toDate, $allowedZoneIds, $allowedSubZoneIds, '', false);
$whereFiltered = pump_list_build_where_parts($conn, $PUMP_LIST_DT_WHERE_EXTRA, $zoneReq, $subReq, $ownFr, $fromDate, $toDate, $allowedZoneIds, $allowedSubZoneIds, $searchValue, true);

if ($pumpExportCsv) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="pumps_' . date('Y-m-d_His') . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    $csvHeaders = array(
        'Employees dashboard URL', 'Pump ID', 'Zone', 'Region', 'Sub Zone', 'State', 'City', 'Under By State Head',
        'Pump Name', 'Pump Type', 'Contact No', 'Password', 'Address', 'Pincode', 'Status', 'Opening Date',
        'Opening Time', 'Closing Time', 'Station Supervisor', 'Latitude', 'Longitude',
    );
    fputcsv($out, $csvHeaders);

    $orderByCsv = ' ORDER BY tu.id DESC ';
    $sqlCsv = "SELECT tu.*, tut.Name AS User_Type,tu2.Fname AS Manager,tu3.Fname AS Bdm,tc.Name AS Model_Type,ts.Name As StateName,tc2.Name AS CityName,
        mz.Name AS MainZoneName, tz.Name AS RegionName, sz.Name AS SubZoneName
        " . $joins . "
        WHERE " . $whereFiltered . $orderByCsv;

    $rc = $conn->query($sqlCsv);
    if ($rc) {
        while ($row = $rc->fetch_assoc()) {
            $mainZoneName = isset($row['MainZoneName']) ? $row['MainZoneName'] : '-';
            $regionName = isset($row['RegionName']) ? $row['RegionName'] : '-';
            $subZoneName = isset($row['SubZoneName']) ? $row['SubZoneName'] : '-';
            $sellDate = !empty($row['SellDate']) ? date('d/m/Y', strtotime(str_replace('-', '/', $row['SellDate']))) : '-';
            $phones = array_filter(array(trim((string)$row['Phone']), trim((string)$row['Phone2'])));
            $phonesTxt = $phones ? implode(' | ', $phones) : '-';
            $st = ((string)$row['Status'] === '1') ? 'Active' : 'In-active';
            $empDash = 'pump-emp-dashboard.php?id=' . (int)$row['id'];
            fputcsv($out, array(
                $empDash,
                (string)$row['CustomerId'],
                (string)$mainZoneName,
                (string)$regionName,
                (string)$subZoneName,
                (string)$row['StateName'],
                (string)$row['CityName'],
                (string)$row['Bdm'],
                (string)$row['ShopName'],
                pump_list_franchise_plain_name($row['OwnFranchise'], $conn),
                $phonesTxt,
                (string)$row['Password'],
                (string)$row['Address'],
                (string)$row['Pincode'],
                $st,
                $sellDate,
                (string)$row['OpenTime'],
                (string)$row['CloseTime'],
                (string)$row['Manager'],
                (string)$row['Lattitude'],
                (string)$row['Longitude'],
            ));
        }
    }
    fclose($out);
    exit;
}

$sqlCountTotal = "SELECT COUNT(DISTINCT tu.id) AS c " . $joins . " WHERE " . $whereBase;
$sqlCountFiltered = "SELECT COUNT(DISTINCT tu.id) AS c " . $joins . " WHERE " . $whereFiltered;

$rowTotal = getRecord($sqlCountTotal);
$rowFiltered = getRecord($sqlCountFiltered);
$recordsTotal = isset($rowTotal['c']) ? (int)$rowTotal['c'] : 0;
$recordsFiltered = isset($rowFiltered['c']) ? (int)$rowFiltered['c'] : 0;

$orderDir = (isset($_POST['order'][0]['dir']) && strtolower((string)$_POST['order'][0]['dir']) === 'asc') ? 'ASC' : 'DESC';
$idx = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : -1;

$showAction = in_array('10', $Options) || in_array('11', $Options);

$orderMapAction = array(
    2 => 'tu.CustomerId',
    3 => 'mz.Name',
    4 => 'tz.Name',
    5 => 'sz.Name',
    6 => 'ts.Name',
    7 => 'tc2.Name',
    8 => 'tu3.Fname',
    9 => 'tu.ShopName',
    10 => 'tu.OwnFranchise',
    11 => 'tu.Phone',
    12 => 'tu.Password',
    13 => 'tu.Address',
    14 => 'tu.Pincode',
    15 => 'tu.Status',
    16 => 'tu.SellDate',
    17 => 'tu.OpenTime',
    18 => 'tu.CloseTime',
    19 => 'tu2.Fname',
    20 => 'tu.Lattitude',
    21 => 'tu.Longitude',
);
$orderMapNoAction = array(
    1 => 'tu.CustomerId',
    2 => 'mz.Name',
    3 => 'tz.Name',
    4 => 'sz.Name',
    5 => 'ts.Name',
    6 => 'tc2.Name',
    7 => 'tu3.Fname',
    8 => 'tu.ShopName',
    9 => 'tu.OwnFranchise',
    10 => 'tu.Phone',
    11 => 'tu.Password',
    12 => 'tu.Address',
    13 => 'tu.Pincode',
    14 => 'tu.Status',
    15 => 'tu.SellDate',
    16 => 'tu.OpenTime',
    17 => 'tu.CloseTime',
    18 => 'tu2.Fname',
    19 => 'tu.Lattitude',
    20 => 'tu.Longitude',
);

$orderMap = $showAction ? $orderMapAction : $orderMapNoAction;
if ($idx >= 0 && isset($orderMap[$idx])) {
    $orderBy = ' ORDER BY ' . $orderMap[$idx] . ' ' . $orderDir . ' ';
} else {
    $orderBy = ' ORDER BY tu.id DESC ';
}

$sqlData = "SELECT tu.*, tut.Name AS User_Type,tu2.Fname AS Manager,tu3.Fname AS Bdm,tc.Name AS Model_Type,ts.Name As StateName,tc2.Name AS CityName,
    mz.Name AS MainZoneName, tz.Name AS RegionName, sz.Name AS SubZoneName
    " . $joins . "
    WHERE " . $whereFiltered . $orderBy . " LIMIT " . (int)$start . ", " . (int)$length;

$res = $conn->query($sqlData);
$data = array();
$editPath = $PUMP_LIST_DT_EDIT_PATH;

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $mainZoneName = isset($row['MainZoneName']) ? $row['MainZoneName'] : '-';
        $regionName = isset($row['RegionName']) ? $row['RegionName'] : '-';
        $subZoneName = isset($row['SubZoneName']) ? $row['SubZoneName'] : '-';

        $sellDate = !empty($row['SellDate']) ? date('d/m/Y', strtotime(str_replace('-', '/', $row['SellDate']))) : '-';

        $phones = array_filter(array(trim((string)$row['Phone']), trim((string)$row['Phone2'])));
        $phonesHtml = $phones ? implode('<br>', array_map('htmlspecialchars', $phones)) : '-';

        $actionInner = '';
        if ($showAction && in_array('10', $Options)) {
            $actionInner .= '<a href="' . htmlspecialchars($editPath, ENT_QUOTES, 'UTF-8') . '?id=' . (int)$row['id'] . '"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;';
        }

        $empLink = '<a href="pump-emp-dashboard.php?id=' . (int)$row['id'] . '" class="badge badge-pill" style="background:#28a745;color:#fff;" target="_new">View</a>';

        $rowCells = array();
        if ($showAction) {
            $rowCells[] = $actionInner;
        }
        $rowCells[] = $empLink;
        $rowCells[] = htmlspecialchars((string)$row['CustomerId'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$mainZoneName, ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$regionName, ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$subZoneName, ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['StateName'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['CityName'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['Bdm'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['ShopName'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = pump_list_franchise_badge($row['OwnFranchise'], $conn);
        $rowCells[] = $phonesHtml;
        $rowCells[] = htmlspecialchars((string)$row['Password'], ENT_QUOTES, 'UTF-8');
        $addr = htmlspecialchars((string)$row['Address'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = '<div class="text-truncate-2" title="' . $addr . '">' . $addr . '</div>';
        $rowCells[] = htmlspecialchars((string)$row['Pincode'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = pump_list_status_badge($row['Status']);
        $rowCells[] = htmlspecialchars($sellDate, ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['OpenTime'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['CloseTime'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['Manager'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['Lattitude'], ENT_QUOTES, 'UTF-8');
        $rowCells[] = htmlspecialchars((string)$row['Longitude'], ENT_QUOTES, 'UTF-8');

        $data[] = $rowCells;
    }
}

echo json_encode(array(
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data,
));
