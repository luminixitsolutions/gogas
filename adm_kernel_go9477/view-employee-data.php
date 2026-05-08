<?php
session_start();

include_once 'config.php';
include_once 'auth.php';

$exportCsv = isset($_REQUEST['export']) && $_REQUEST['export'] === 'csv';

if (!isset($_SESSION['Admin']['id'])) {
    if ($exportCsv) {
        header('HTTP/1.0 403 Forbidden');
        exit('Unauthorized');
    }
    header('Content-Type: application/json; charset=utf-8');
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

if ($exportCsv) {
    $searchValue = isset($_REQUEST['search']) ? trim((string)$_REQUEST['search']) : '';
} else {
    header('Content-Type: application/json; charset=utf-8');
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

$roll = isset($_REQUEST['Roll']) ? $_REQUEST['Roll'] : 'all';
$userIdFilter = isset($_REQUEST['UserId']) ? $_REQUEST['UserId'] : 'all';
$empIdFilter = isset($_REQUEST['EmpId']) ? $_REQUEST['EmpId'] : 'all';

if ($userIdFilter !== '' && $userIdFilter !== 'all') {
    if (!isPumpIdInDivisionScope((int)$userIdFilter, $allowedZoneIds, $allowedSubZoneIds)) {
        $userIdFilter = 'all';
    }
}
if ($empIdFilter !== '' && $empIdFilter !== 'all') {
    if (!isTblUsersIdInDivisionScope((int)$empIdFilter, $allowedZoneIds, $allowedSubZoneIds)) {
        $empIdFilter = 'all';
    }
}

function ve_build_employee_where($conn, $zoneReq, $subReq, $roll, $userIdFilter, $empIdFilter, $allowedZoneIds, $allowedSubZoneIds, $searchValue, $forFiltered) {
    $parts = array(
        "tu.Roll NOT IN(1,5,55,9,22,23,63,3)",
        "tu.OtherEmp=0",
        "tu.Status=1",
        "tu.cofofr=0",
    );

    if ($userIdFilter && $userIdFilter !== 'all') {
        $parts[] = "tu.UnderFrId='" . $conn->real_escape_string((string)$userIdFilter) . "'";
    }
    if ($empIdFilter && $empIdFilter !== 'all') {
        $parts[] = "tu.id='" . $conn->real_escape_string((string)$empIdFilter) . "'";
    }
    if ($roll && $roll !== 'all') {
        $parts[] = "tu.Roll='" . $conn->real_escape_string((string)$roll) . "'";
    }
    if ($zoneReq && $zoneReq !== 'all') {
        $parts[] = "tu.ZoneId='" . $conn->real_escape_string((string)$zoneReq) . "'";
    }
    if ($subReq && $subReq !== 'all') {
        $parts[] = "tu.SubZoneId='" . $conn->real_escape_string((string)$subReq) . "'";
    }

    $scope = getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
    if ($scope !== '') {
        $parts[] = trim(substr($scope, 5));
    }

    if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
        $allowed = array_map('intval', $_SESSION['allowed_states']);
        $allowed = array_filter($allowed);
        if (!empty($allowed)) {
            $parts[] = 'tu.StateId IN (' . implode(',', $allowed) . ')';
        }
    }

    if ($forFiltered && $searchValue !== '') {
        $s = $conn->real_escape_string($searchValue);
        $parts[] = "(tu.ShopName LIKE '%$s%' OR tu.CustomerId LIKE '%$s%' OR CAST(tu.id AS CHAR) LIKE '%$s%' OR tu.Phone LIKE '%$s%' OR tu.Phone2 LIKE '%$s%' OR tu.EmailId LIKE '%$s%')";
    }

    return implode(' AND ', $parts);
}

$whereBase = ve_build_employee_where($conn, $zoneReq, $subReq, $roll, $userIdFilter, $empIdFilter, $allowedZoneIds, $allowedSubZoneIds, '', false);
$whereFiltered = ve_build_employee_where($conn, $zoneReq, $subReq, $roll, $userIdFilter, $empIdFilter, $allowedZoneIds, $allowedSubZoneIds, $searchValue, true);

if ($exportCsv) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="employees_' . date('Y-m-d_His') . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    $hdr = array(
        'Modified By', 'Photo', 'Employee ID', 'Employee Name', 'Wallet Balance', 'Division', 'Sub Division',
        'Joining Date', 'Since Joining', 'Gender', 'Contact No', 'Another Contact No', 'Status', 'Password',
        'Pump Id', 'Under By Pump', 'Pump Mobile No', 'Under By Employee/Supervisor', 'Designation',
        'Reporting Manager/Supervisor', 'Under By Reporting Manager/Supervisor', 'Email Id', 'Address',
        'Petty Cash Limit', 'City', 'Date Of Birth', 'Marriage Anniversary', 'Aadhar Card No', 'PAN Card No',
        'Bank Holder Name', 'Bank Name', 'Account No', 'Branch', 'IFSC Code', 'UPI ID', 'Monthly Salary',
        'Lattitude', 'Longitude', 'Track Location URL',
    );
    fputcsv($out, $hdr);

    $orderByExport = ' ORDER BY tu.CreatedDate DESC ';
    $sqlExport = "SELECT tu.*, tut.Name,tu2.Fname As UnderName,tu3.ShopName As UnderFrName,tu3.CustomerId AS PumpId,tu3.Phone AS PumpPhone,tu4.Fname AS UserByEmpName,tc.Name AS CityName,tu5.Fname As ModifiedName,tu6.Fname AS UserByBdmName FROM tbl_users tu 
        LEFT JOIN tbl_user_type tut ON tut.id=tu.Roll 
        LEFT JOIN tbl_users tu2 ON tu.UnderUser=tu2.id 
        LEFT JOIN tbl_users tu3 ON tu3.id=tu.UnderFrId 
        LEFT JOIN tbl_city tc ON tc.id=tu.CityId 
        LEFT JOIN tbl_users tu5 ON tu5.id=tu.ModifiedBy
        LEFT JOIN tbl_users tu4 ON tu4.id=tu.UnderByUser 
        LEFT JOIN tbl_users tu6 ON tu6.id=tu.UnderByBdm 
        WHERE " . $whereFiltered . $orderByExport;

    $rex = $conn->query($sqlExport);
    $today = date('Y-m-d');
    $showModified = ($user_id === 2651 || $user_id === 2650);

    if ($rex) {
        while ($row = $rex->fetch_assoc()) {
            if ((int)$row['UnderUser'] === 0) {
                $underUserName = 'NA';
            } else {
                $underUserName = $row['UnderName'];
            }

            $row2 = getRecord("SELECT * FROM tbl_zone WHERE id='" . $conn->real_escape_string((string)$row['ZoneId']) . "'");
            $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='" . $conn->real_escape_string((string)$row['SubZoneId']) . "'");

            $joinDate = $row['JoinDate'] ?? null;
            $duration = '-';
            $joinDateValid = (!empty($joinDate) && $joinDate !== '0000-00-00' && $joinDate !== '0000-00-00 00:00:00' && strtotime((string)$joinDate) !== false);
            if ($joinDateValid) {
                $date1 = new DateTime($joinDate);
                $date2 = new DateTime($today);
                $interval = $date1->diff($date2);
                $years = $interval->y;
                $months = $interval->m;
                $days = $interval->d;
                $duration = '';
                if ($years > 0) {
                    $duration .= $years . ' year' . ($years > 1 ? 's' : '');
                }
                if ($months > 0) {
                    $duration .= ($duration ? ' ' : '') . $months . ' month' . ($months > 1 ? 's' : '');
                }
                if ($days > 0) {
                    $duration .= ($duration ? ' ' : '') . $days . ' day' . ($days > 1 ? 's' : '');
                }
                if ($duration === '') {
                    $duration = '0 days';
                }
            } else {
                $joinDate = null;
            }

            $sql11x = "select sum(debit) as debit,sum(credit) as credit from (SELECT (case when Status='Cr' then sum(Amount) else 0 end) as credit,(case when Status='Dr' then sum(Amount) else 0 end) as debit FROM wallet WHERE UserId='" . $conn->real_escape_string((string)$row['id']) . "' group by Status) as a";
            $row11x = getRecord($sql11x);

            $sql22 = "SELECT * FROM employee_photo_added_log_new WHERE employee_id='" . $conn->real_escape_string((string)$row['CustomerId']) . "'";
            $rncnt22 = getRow($sql22);

            $photoTxt = $rncnt22 > 0 ? 'Photo Uploaded' : 'Photo Not Uploaded';
            $statusTxt = ((string)$row['Status'] === '1') ? 'Active' : 'In Active';
            $reportTxt = ($row['ReportingMgr'] == '1') ? 'Yes' : 'No';
            $modifiedCell = $showModified ? (string)($row['ModifiedName'] ?? '') : '-';

            $dobStr = (!empty($row['Dob']) && $row['Dob'] !== '0000-00-00') ? date('d/m/Y', strtotime((string)$row['Dob'])) : '-';
            $annStr = (!empty($row['AnniversaryDate']) && $row['AnniversaryDate'] !== '0000-00-00') ? date('d/m/Y', strtotime((string)$row['AnniversaryDate'])) : '-';
            $joinDisp = $joinDateValid ? date('d/m/Y', strtotime(str_replace('-', '/', (string)$joinDate))) : '-';

            $trackUrl = 'track-emp-location.php?id=' . (int)$row['id'];

            fputcsv($out, array(
                $modifiedCell,
                $photoTxt,
                (string)$row['CustomerId'],
                (string)$row['ShopName'],
                (string)round((float)($row11x['credit'] ?? 0) - (float)($row11x['debit'] ?? 0)),
                (string)($row2['Name'] ?? ''),
                (string)($row21['Name'] ?? ''),
                $joinDisp,
                $duration,
                (string)$row['Gender'],
                (string)$row['Phone'],
                (string)$row['Phone2'],
                $statusTxt,
                (string)$row['Password'],
                (string)$row['PumpId'],
                (string)$row['UnderFrName'],
                (string)$row['PumpPhone'],
                (string)$row['UserByEmpName'],
                (string)$row['Name'],
                $reportTxt,
                $underUserName,
                (string)$row['EmailId'],
                (string)$row['Address'],
                (string)$row['PettyAmount'],
                (string)$row['CityName'],
                $dobStr,
                $annStr,
                (string)$row['AadharNo'],
                (string)$row['PanNo'],
                (string)$row['AccountName'],
                (string)$row['BankName'],
                (string)$row['AccountNo'],
                (string)$row['Branch'],
                (string)$row['IfscCode'],
                (string)$row['UpiNo'],
                (string)$row['MonthlySalary'],
                (string)$row['Lattitude'],
                (string)$row['Longitude'],
                $trackUrl,
            ));
        }
    }
    fclose($out);
    exit;
}

$sqlCountTotal = "SELECT COUNT(*) AS c FROM tbl_users tu WHERE " . $whereBase;
$sqlCountFiltered = "SELECT COUNT(*) AS c FROM tbl_users tu WHERE " . $whereFiltered;

$rowTotal = getRecord($sqlCountTotal);
$rowFiltered = getRecord($sqlCountFiltered);
$recordsTotal = isset($rowTotal['c']) ? (int)$rowTotal['c'] : 0;
$recordsFiltered = isset($rowFiltered['c']) ? (int)$rowFiltered['c'] : 0;

$orderDir = (isset($_POST['order'][0]['dir']) && strtolower((string)$_POST['order'][0]['dir']) === 'asc') ? 'ASC' : 'DESC';
$idx = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : -1;

$orderMap = array(
    1 => 'tu5.Fname',
    3 => 'tu.CustomerId',
    4 => 'tu.ShopName',
    6 => 'tu.ZoneId',
    7 => 'tu.SubZoneId',
    8 => 'tu.JoinDate',
    10 => 'tu.Gender',
    11 => 'tu.Phone',
    13 => 'tu.Status',
    19 => 'tut.Name',
    22 => 'tu.EmailId',
    25 => 'tc.Name',
    36 => 'tu.MonthlySalary',
);

if ($idx >= 0 && isset($orderMap[$idx])) {
    $orderBy = ' ORDER BY ' . $orderMap[$idx] . ' ' . $orderDir . ' ';
} else {
    $orderBy = ' ORDER BY tu.CreatedDate DESC ';
}

$sqlData = "SELECT tu.*, tut.Name,tu2.Fname As UnderName,tu3.ShopName As UnderFrName,tu3.CustomerId AS PumpId,tu3.Phone AS PumpPhone,tu4.Fname AS UserByEmpName,tc.Name AS CityName,tu5.Fname As ModifiedName,tu6.Fname AS UserByBdmName FROM tbl_users tu 
    LEFT JOIN tbl_user_type tut ON tut.id=tu.Roll 
    LEFT JOIN tbl_users tu2 ON tu.UnderUser=tu2.id 
    LEFT JOIN tbl_users tu3 ON tu3.id=tu.UnderFrId 
    LEFT JOIN tbl_city tc ON tc.id=tu.CityId 
    LEFT JOIN tbl_users tu5 ON tu5.id=tu.ModifiedBy
    LEFT JOIN tbl_users tu4 ON tu4.id=tu.UnderByUser 
    LEFT JOIN tbl_users tu6 ON tu6.id=tu.UnderByBdm 
    WHERE " . $whereFiltered . $orderBy . " LIMIT " . (int)$start . ", " . (int)$length;

$res = $conn->query($sqlData);
$data = array();
$today = date('Y-m-d');
$self = 'view-employee.php';
$canDelete = in_array('125', $Options);
$showModified = ($user_id === 2651 || $user_id === 2650);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        if ((int)$row['UnderUser'] === 0) {
            $underUserName = 'NA';
        } else {
            $underUserName = $row['UnderName'];
        }

        $row2 = getRecord("SELECT * FROM tbl_zone WHERE id='" . $conn->real_escape_string((string)$row['ZoneId']) . "'");
        $row21 = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='" . $conn->real_escape_string((string)$row['SubZoneId']) . "'");

        $joinDate = $row['JoinDate'] ?? null;
        $duration = '-';
        $joinDateValid = (!empty($joinDate) && $joinDate !== '0000-00-00' && $joinDate !== '0000-00-00 00:00:00' && strtotime((string)$joinDate) !== false);
        if ($joinDateValid) {
            $date1 = new DateTime($joinDate);
            $date2 = new DateTime($today);
            $interval = $date1->diff($date2);
            $years = $interval->y;
            $months = $interval->m;
            $days = $interval->d;
            $duration = '';
            if ($years > 0) {
                $duration .= $years . ' year' . ($years > 1 ? 's' : '');
            }
            if ($months > 0) {
                $duration .= ($duration ? ' ' : '') . $months . ' month' . ($months > 1 ? 's' : '');
            }
            if ($days > 0) {
                $duration .= ($duration ? ' ' : '') . $days . ' day' . ($days > 1 ? 's' : '');
            }
            if ($duration === '') {
                $duration = '0 days';
            }
        } else {
            $joinDate = null;
        }

        $sql11x = "select sum(debit) as debit,sum(credit) as credit from (SELECT (case when Status='Cr' then sum(Amount) else 0 end) as credit,(case when Status='Dr' then sum(Amount) else 0 end) as debit FROM wallet WHERE UserId='" . $conn->real_escape_string((string)$row['id']) . "' group by Status) as a";
        $row11x = getRecord($sql11x);

        $sql22 = "SELECT * FROM employee_photo_added_log_new WHERE employee_id='" . $conn->real_escape_string((string)$row['CustomerId']) . "'";
        $rncnt22 = getRow($sql22);

        $delHref = htmlspecialchars($self . '?id=' . (int)$row['id'] . '&action=delete', ENT_QUOTES, 'UTF-8');

        $actionHtml = '<a href="add-employee.php?id=' . (int)$row['id'] . '"><i class="lnr lnr-pencil mr-2"></i></a>';
        if ($canDelete) {
            $actionHtml .= '&nbsp;&nbsp;<a href="#" class="js-delete-employee" data-delete-href="' . $delHref . '" title="Delete user"><i class="lnr lnr-trash text-danger"></i></a>';
        }

        $photoHtml = $rncnt22 > 0
            ? "<a href='view-uploaded-photos.php?employee_id=" . htmlspecialchars((string)$row['CustomerId'], ENT_QUOTES, 'UTF-8') . "'><span style='color:green;'>Photo Uploaded</span></a>"
            : "<span style='color:red;'>Photo Not Uploaded</span>";

        $statusHtml = ((string)$row['Status'] === '1')
            ? "<span style='color:green;'>Active</span>"
            : "<span style='color:red;'>In Active</span>";

        $reportHtml = ($row['ReportingMgr'] == '1')
            ? "<span style='color:green;'>Yes</span>"
            : "<span style='color:red;'>No</span>";

        $modifiedCell = $showModified ? htmlspecialchars((string)($row['ModifiedName'] ?? ''), ENT_QUOTES, 'UTF-8') : '-';

        $nameHtml = '<a href="customer-profile.php?id=' . (int)$row['id'] . '" target="_new">' . htmlspecialchars((string)$row['ShopName'], ENT_QUOTES, 'UTF-8') . '</a>';

        $dobStr = (!empty($row['Dob']) && $row['Dob'] !== '0000-00-00') ? date('d/m/Y', strtotime((string)$row['Dob'])) : '-';
        $annStr = (!empty($row['AnniversaryDate']) && $row['AnniversaryDate'] !== '0000-00-00') ? date('d/m/Y', strtotime((string)$row['AnniversaryDate'])) : '-';

        $joinDisp = $joinDateValid ? date('d/m/Y', strtotime(str_replace('-', '/', (string)$joinDate))) : '-';

        $data[] = array(
            $actionHtml,
            $modifiedCell,
            $photoHtml,
            htmlspecialchars((string)$row['CustomerId'], ENT_QUOTES, 'UTF-8'),
            $nameHtml,
            (string)round((float)($row11x['credit'] ?? 0) - (float)($row11x['debit'] ?? 0)),
            htmlspecialchars((string)($row2['Name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)($row21['Name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            $joinDisp,
            htmlspecialchars($duration, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Gender'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Phone'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Phone2'], ENT_QUOTES, 'UTF-8'),
            $statusHtml,
            htmlspecialchars((string)$row['Password'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['PumpId'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['UnderFrName'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['PumpPhone'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['UserByEmpName'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Name'], ENT_QUOTES, 'UTF-8'),
            $reportHtml,
            htmlspecialchars($underUserName, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['EmailId'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Address'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['PettyAmount'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['CityName'], ENT_QUOTES, 'UTF-8'),
            $dobStr,
            $annStr,
            htmlspecialchars((string)$row['AadharNo'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['PanNo'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['AccountName'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['BankName'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['AccountNo'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Branch'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['IfscCode'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['UpiNo'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['MonthlySalary'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Lattitude'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$row['Longitude'], ENT_QUOTES, 'UTF-8'),
            '<a href="track-emp-location.php?id=' . (int)$row['id'] . '" target="_new">Track Location</a>',
        );
    }
}

echo json_encode(array(
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data,
));
