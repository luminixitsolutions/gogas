<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = (int) $_SESSION['Admin']['id'];
$MainPage = 'Employee';
$Page = 'Employee-Requests';
list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);

if (isset($_POST['approve_id']) && (int) $_POST['approve_id'] > 0) {
    $aid = (int) $_POST['approve_id'];
    if (isTblUsersIdInDivisionScope($aid, $allowedZoneIds, $allowedSubZoneIds)) {
        $modTime = date('Y-m-d H:i:s');
        $esc = $conn->real_escape_string((string) $aid);
        $sqlAp = "UPDATE tbl_users tu INNER JOIN tbl_users2 u2 ON u2.UserId = tu.id AND u2.EmpAddRequest = '1' SET tu.Status='1', u2.EmpAddRequest='0', tu.ModifiedBy='" . (int) $user_id . "', tu.ModifiedDate='" . $conn->real_escape_string($modTime) . "', tu.modified_time='" . $conn->real_escape_string($modTime) . "' WHERE tu.id='$esc'";
        if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
            $allowed = array_map('intval', $_SESSION['allowed_states']);
            $allowed = array_filter($allowed);
            if (!empty($allowed)) {
                $sqlAp .= ' AND tu.StateId IN (' . implode(',', $allowed) . ')';
            }
        }
        $conn->query($sqlAp);
    }
    header('Location: employee-requests.php');
    exit;
}

if (isset($_POST['reject_id']) && (int) $_POST['reject_id'] > 0) {
    $rid = (int) $_POST['reject_id'];
    if (isTblUsersIdInDivisionScope($rid, $allowedZoneIds, $allowedSubZoneIds)) {
        $modTime = date('Y-m-d H:i:s');
        $esc = $conn->real_escape_string((string) $rid);
        $sqlRj = "UPDATE tbl_users tu INNER JOIN tbl_users2 u2 ON u2.UserId = tu.id AND u2.EmpAddRequest = '1' SET tu.Status='0', u2.EmpAddRequest='0', tu.ModifiedBy='" . (int) $user_id . "', tu.ModifiedDate='" . $conn->real_escape_string($modTime) . "', tu.modified_time='" . $conn->real_escape_string($modTime) . "' WHERE tu.id='$esc'";
        if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
            $allowed = array_map('intval', $_SESSION['allowed_states']);
            $allowed = array_filter($allowed);
            if (!empty($allowed)) {
                $sqlRj .= ' AND tu.StateId IN (' . implode(',', $allowed) . ')';
            }
        }
        $conn->query($sqlRj);
    }
    header('Location: employee-requests.php');
    exit;
}

/**
 * Uploaded file cell: link to ../uploads/ or muted “No document found”.
 */
function employee_request_doc_cell($storedFilename) {
    $name = trim((string) $storedFilename);
    if ($name === '') {
        return '<span class="text-muted small">No document found</span>';
    }
    $href = '../uploads/' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    return '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">View document</a>';
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> | Employee requests (field portal)</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <?php include_once 'header_script.php'; ?>
    <style>
        /* Employee requests: stable DataTables + horizontal scroll (avoids broken card-datatable layout) */
        .employee-requests-dt-wrap { padding: 0; }
        .employee-requests-dt-wrap .dataTables_wrapper { padding: 1rem; }
        .employee-requests-dt-wrap table.dataTable { margin-top: 0 !important; margin-bottom: 0 !important; }
        .employee-requests-dt-wrap div.dataTables_scrollHead table { margin-bottom: 0 !important; }
    </style>
</head>
<body>
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">
            <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>
            <div class="layout-container">

                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Employee requests (field portal)</h4>
                        <p class="text-muted small mb-3">Submitted by pump / field users. Approve to activate the account and show the employee under All Employees.</p>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="employee-requests-dt-wrap">
                                <table id="tblEmployeeRequests" class="table table-striped table-bordered table-sm mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="align-middle text-nowrap">Action</th>
                                            <th class="align-middle">Employee ID</th>
                                            <th class="align-middle">Name</th>
                                            <th class="align-middle">Phone</th>
                                            <th class="align-middle">Division</th>
                                            <th class="align-middle">Pump / franchise</th>
                                            <th class="align-middle">Submitted by</th>
                                            <th class="align-middle text-nowrap">Created</th>
                                            <th class="align-middle text-center text-nowrap">Photo</th>
                                            <th class="align-middle text-center text-nowrap">Aadhaar (F)</th>
                                            <th class="align-middle text-center text-nowrap">Aadhaar (B)</th>
                                            <th class="align-middle text-center text-nowrap">PAN</th>
                                            <th class="align-middle text-center text-nowrap">Bank</th>
                                            <th class="align-middle text-center text-nowrap">Edu. cert.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$sql = "SELECT tu.*, tz.Name AS ZoneName, tp.ShopName AS PumpName, tcreator.ShopName AS CreatorName
        FROM tbl_users tu
        INNER JOIN tbl_users2 u2 ON u2.UserId = tu.id AND u2.EmpAddRequest = '1'
        LEFT JOIN tbl_zone tz ON tz.id = tu.ZoneId
        LEFT JOIN tbl_users tp ON tp.id = tu.UnderFrId
        LEFT JOIN tbl_users tcreator ON tcreator.id = tu.CreatedBy
        WHERE tu.Roll NOT IN(1,5,55,9,22,23,63,3) AND tu.OtherEmp = 0";
$sql .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
    $allowed = array_map('intval', $_SESSION['allowed_states']);
    $allowed = array_filter($allowed);
    if (!empty($allowed)) {
        $sql .= ' AND tu.StateId IN (' . implode(',', $allowed) . ')';
    }
}
$sql .= ' ORDER BY tu.CreatedDate DESC';
$res = $conn->query($sql);
$n = 0;
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $n++;
        $eid = (int) $row['id'];
        ?>
                                        <tr>
                                            <td class="text-nowrap align-middle">
                                                <form method="post" class="d-inline" onsubmit="return confirm('Approve this employee and activate the account?');">
                                                    <input type="hidden" name="approve_id" value="<?php echo $eid; ?>">
                                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                </form>
                                                <form method="post" class="d-inline" onsubmit="return confirm('Reject this request? The employee will stay inactive and leave the pending queue.');">
                                                    <input type="hidden" name="reject_id" value="<?php echo $eid; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                                </form>
                                                <a class="btn btn-sm btn-secondary" href="add-employee.php?id=<?php echo $eid; ?>">Edit</a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row['CustomerId']); ?></td>
                                            <td><?php echo htmlspecialchars((string) $row['ShopName']); ?></td>
                                            <td><?php echo htmlspecialchars((string) $row['Phone']); ?></td>
                                            <td><?php echo htmlspecialchars((string) ($row['ZoneName'] ?? '')); ?></td>
                                            <td><?php echo htmlspecialchars((string) ($row['PumpName'] ?? '')); ?></td>
                                            <td><?php echo htmlspecialchars((string) ($row['CreatorName'] ?? '')); ?> (<?php echo (int) ($row['CreatedBy'] ?? 0); ?>)</td>
                                            <td><?php echo !empty($row['CreatedDate']) ? htmlspecialchars(date('d/m/Y H:i', strtotime($row['CreatedDate']))) : ''; ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell($row['Photo'] ?? ''); ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell($row['AadharCard'] ?? ''); ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell($row['AadharCard2'] ?? ''); ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell($row['PanCard'] ?? ''); ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell($row['BankAcProof'] ?? ''); ?></td>
                                            <td class="small text-center align-middle text-break"><?php echo employee_request_doc_cell(isset($row['EducationCertificate']) ? $row['EducationCertificate'] : ''); ?></td>
                                        </tr>
<?php
    }
}
?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <?php include_once 'footer.php'; ?>

                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>

    <?php include_once 'footer_script.php'; ?>
    <script type="text/javascript">
    $(document).ready(function() {
        if (!$.fn.DataTable || !$('#tblEmployeeRequests').length) {
            return;
        }
        $('#tblEmployeeRequests').DataTable({
            scrollX: true,
            autoWidth: false,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
            order: [[7, 'desc']],
            language: {
                emptyTable: 'No pending employee requests.'
            },
            columnDefs: [
                { targets: [8, 9, 10, 11, 12, 13], orderable: false, className: 'align-middle' }
            ]
        });
    });
    </script>
</body>
</html>
