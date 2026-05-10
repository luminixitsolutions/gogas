<?php
/**
 * Dropdown HTML fragments for exeapp_dev_ios/add-employee.php (no adm_kernel path).
 * Actions: getCity, getSubZone, getWorkLocationPumps — logic aligned with adm_kernel_go9477/ajax_files/ajax_dropdown.php.
 */
require_once __DIR__ . '/inc_bootstrap.php';

$action = isset($_POST['action']) ? (string) $_POST['action'] : '';

if ($action === 'getCity') {
    $StateId = $conn->real_escape_string((string) ($_POST['id'] ?? ''));
    ?>
    <option value="" selected="selected" disabled="">Select City</option>
    <?php
    $q = "SELECT * FROM tbl_city WHERE StateId = '$StateId' AND Status='1'";
    $r = $conn->query($q);
    if ($r) {
        while ($rw = $r->fetch_assoc()) {
            ?>
                <option value="<?php echo (int) $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name'], ENT_QUOTES, 'UTF-8'); ?></option>
            <?php
        }
    }
    exit;
}

if ($action === 'getSubZone') {
    list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);
    $extraSub = buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds);
    $ids = $_POST['id'] ?? array();
    if (!is_array($ids)) {
        $ids = explode(',', (string) $ids);
    }
    $zoneIds = array();
    foreach ($ids as $oneId) {
        $oneId = (int) $oneId;
        if ($oneId > 0) {
            $zoneIds[] = $oneId;
        }
    }
    if (!empty($zoneIds)) {
        $zoneList = implode(',', $zoneIds);
        $q = "SELECT * FROM tbl_sub_zone WHERE CatId IN ($zoneList) AND Status='1' $extraSub ORDER BY Name";
        $r = $conn->query($q);
        ?>
<option selected="" disabled="" value="">Select</option>
<?php
        if ($r) {
            while ($rw = $r->fetch_assoc()) {
                ?>
                <option value="<?php echo (int) $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php
            }
        }
    } else {
        ?>
<option selected="" disabled="" value="">Select</option>
<?php
    }
    exit;
}

if ($action === 'getWorkLocationPumps') {
    list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);
    $zoneId = isset($_POST['zoneId']) ? $_POST['zoneId'] : '';
    $subZoneId = isset($_POST['subZoneId']) ? $_POST['subZoneId'] : '';
    $q = "SELECT id, ShopName, Phone FROM tbl_users WHERE Status='1' AND Roll=5";
    $q .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
    if ($zoneId !== '' && $zoneId !== '0' && $zoneId !== 'all') {
        $q .= " AND ZoneId='" . $conn->real_escape_string((string) $zoneId) . "'";
    }
    if ($subZoneId !== '' && $subZoneId !== 'all') {
        $q .= " AND SubZoneId='" . $conn->real_escape_string((string) $subZoneId) . "'";
    }
    $q .= " ORDER BY ShopName";
    $r = $conn->query($q);
    if ($r) {
        while ($rw = $r->fetch_assoc()) {
            echo '<option value="' . (int) $rw['id'] . '">' . htmlspecialchars($rw['ShopName'] . ' (' . $rw['Phone'] . ')', ENT_QUOTES, 'UTF-8') . '</option>';
        }
    }
    exit;
}

http_response_code(400);
header('Content-Type: text/plain; charset=UTF-8');
echo '';
