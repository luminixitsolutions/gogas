<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = 'Assets-Management';
$Page = 'State-Head-Assets-Approval';

$hasCols = false;
$chk = @$conn->query("SHOW COLUMNS FROM tbl_assets LIKE 'state_head_status'");
if ($chk && $chk->num_rows > 0) {
    $hasCols = true;
}

$hasAudit = false;
$chkA = @$conn->query("SHOW COLUMNS FROM tbl_assets LIKE 'state_head_by'");
if ($chkA && $chkA->num_rows > 0) {
    $hasAudit = true;
}

$filter = isset($_GET['filter']) ? strtolower(trim($_GET['filter'])) : 'pending';
if (!in_array($filter, ['pending', 'approve', 'reject'], true)) {
    $filter = 'pending';
}

if ($hasCols && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_state_head_approve'])) {
    $filter = isset($_POST['filter_redirect']) ? strtolower(trim($_POST['filter_redirect'])) : 'pending';
    if (!in_array($filter, ['pending', 'approve', 'reject'], true)) {
        $filter = 'pending';
    }
    $rid = (int) ($_POST['asset_id'] ?? 0);
    $amtRaw = isset($_POST['approve_amount']) ? trim((string) $_POST['approve_amount']) : '';
    if ($rid > 0 && $amtRaw !== '' && is_numeric($amtRaw)) {
        $amt = (float) $amtRaw;
        if ($amt < 0) {
            $amt = 0;
        }
        $esc = $conn->real_escape_string('1');
        $uid = (int) $user_id;
        $dt = $conn->real_escape_string(date('Y-m-d H:i:s'));
        $amtEsc = $conn->real_escape_string((string) $amt);
        if ($hasAudit) {
            $conn->query("UPDATE tbl_assets SET state_head_status='" . $esc . "', state_head_by='" . $uid . "', state_head_approve_date='" . $dt . "', state_head_approve_amount='" . $amtEsc . "' WHERE id='" . $rid . "' AND IFNULL(state_head_status,'0')='0'");
        } else {
            $conn->query("UPDATE tbl_assets SET state_head_status='" . $esc . "' WHERE id='" . $rid . "' AND IFNULL(state_head_status,'0')='0'");
        }
    }
    header('Location: state-head-assets-approval.php?filter=' . urlencode($filter));
    exit;
}

if ($hasCols && isset($_GET['do'], $_GET['id']) && $_GET['do'] === 'reject') {
    $rid = (int) $_GET['id'];
    $filter = isset($_GET['filter']) ? strtolower(trim($_GET['filter'])) : 'pending';
    if (!in_array($filter, ['pending', 'approve', 'reject'], true)) {
        $filter = 'pending';
    }
    if ($rid > 0) {
        $esc = $conn->real_escape_string('2');
        $uid = (int) $user_id;
        $dt = $conn->real_escape_string(date('Y-m-d H:i:s'));
        if ($hasAudit) {
            $conn->query("UPDATE tbl_assets SET state_head_status='" . $esc . "', state_head_by='" . $uid . "', state_head_approve_date='" . $dt . "', state_head_approve_amount=NULL WHERE id='" . $rid . "' AND IFNULL(state_head_status,'0')='0'");
        } else {
            $conn->query("UPDATE tbl_assets SET state_head_status='" . $esc . "' WHERE id='" . $rid . "' AND IFNULL(state_head_status,'0')='0'");
        }
    }
    header('Location: state-head-assets-approval.php?filter=' . urlencode($filter));
    exit;
}

function asset_qty_from_shop($shop)
{
    if (preg_match('/Qty:\s*(\d+)/i', (string) $shop, $m)) {
        return (int) $m[1];
    }

    return '—';
}

function status_label($v)
{
    $v = (string) $v;
    if ($v === '1') {
        return '<span class="text-success font-weight-bold">Approved</span>';
    }
    if ($v === '2') {
        return '<span class="text-danger font-weight-bold">Rejected</span>';
    }

    return '<span class="text-warning font-weight-bold">Pending</span>';
}

function remark_short($s, $max = 80)
{
    $s = (string) $s;
    if (function_exists('mb_strlen') && mb_strlen($s, 'UTF-8') > $max) {
        return mb_substr($s, 0, $max - 1, 'UTF-8') . '…';
    }
    if (strlen($s) > $max) {
        return substr($s, 0, $max - 3) . '...';
    }

    return $s;
}

function fmt_dt($raw)
{
    if ($raw === null || $raw === '' || $raw === '0000-00-00 00:00:00') {
        return '—';
    }

    return date('d/m/Y H:i', strtotime($raw));
}

function fmt_amt($amt)
{
    if ($amt === null || $amt === '') {
        return '—';
    }

    return '₹' . number_format((float) $amt, 2);
}

/** Pump / outlet: prefer parent pump (UnderFrId), else submitter ShopName, else pump user name */
function resolve_pump_name($row)
{
    $a = trim((string) ($row['pump_fr_shop'] ?? ''));
    if ($a !== '') {
        return $a;
    }
    $b = trim((string) ($row['creator_shop'] ?? ''));
    if ($b !== '') {
        return $b;
    }
    $c = trim((string) (($row['pump_fr_fname'] ?? '') . ' ' . ($row['pump_fr_lname'] ?? '')));

    return $c !== '' ? $c : '—';
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | State Head Assets Approval</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

<div class="layout-container">

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">State Head Assets Approval</h4>

<?php if (!$hasCols) { ?>
<div class="alert alert-warning">
    Approval columns are missing on <code>tbl_assets</code>. Run <code>exeapp_dev_ios/sql/alter_tbl_assets_approval.sql</code> (or add <code>state_head_status</code> / <code>finance_status</code>), then refresh this page.
</div>
<?php } else { ?>

<?php if (!$hasAudit) { ?>
<div class="alert alert-info mb-3">
    Optional: run <code>exeapp_dev_ios/sql/alter_tbl_assets_approval_audit.sql</code> to store <strong>approved by</strong>, <strong>approve date</strong>, and <strong>approve amount</strong>.
</div>
<?php } ?>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'pending' ? 'active' : ''; ?>" href="state-head-assets-approval.php?filter=pending">Pending</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'approve' ? 'active' : ''; ?>" href="state-head-assets-approval.php?filter=approve">Approve</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'reject' ? 'active' : ''; ?>" href="state-head-assets-approval.php?filter=reject">Reject</a>
    </li>
</ul>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Purchase date</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Remark</th>
                <th>Pump name</th>
                <th>Finance status</th>
                <th>Approved by</th>
                <th>Approval status</th>
                <th>Approve date</th>
                <th>Approve amount</th>
                <?php if ($filter === 'pending') { ?><th>Action</th><?php } ?>
            </tr>
        </thead>
        <tbody>
<?php
$where = '1=0';
if ($filter === 'pending') {
    $where = "IFNULL(a.state_head_status,'0')='0'";
} elseif ($filter === 'approve') {
    $where = "a.state_head_status='1'";
} else {
    $where = "a.state_head_status='2'";
}

$joinSh = $hasAudit ? 'LEFT JOIN tbl_users sh ON sh.id = a.state_head_by' : '';
$sql = "SELECT a.*, 
        tu.Fname AS UFname, tu.Lname AS ULname,
        cr.ShopName AS creator_shop,
        pump.ShopName AS pump_fr_shop, pump.Fname AS pump_fr_fname, pump.Lname AS pump_fr_lname
        " . ($hasAudit ? ", sh.Fname AS sh_Fname, sh.Lname AS sh_Lname" : '') . "
        FROM tbl_assets a
        LEFT JOIN tbl_users tu ON tu.id = a.UserId
        LEFT JOIN tbl_users cr ON cr.id = a.CreatedBy
        LEFT JOIN tbl_users pump ON pump.id = cr.UnderFrId
        " . $joinSh . "
        WHERE " . $where . "
        ORDER BY a.id DESC";
$res = @$conn->query($sql);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $pd = $row['PurchaseDate'] ?? '';
        $pdDisp = ($pd && $pd !== '0000-00-00') ? date('d/m/Y', strtotime(str_replace('-', '/', $pd))) : '—';
        $remark = trim((string) ($row['Address'] ?? ''));
        if ($remark === '-' || $remark === '') {
            $remark = '—';
        }
        $fnSt = isset($row['finance_status']) ? $row['finance_status'] : '0';
        $shSt = isset($row['state_head_status']) ? $row['state_head_status'] : '0';

        $apprBy = '—';
        if ($hasAudit) {
            $t = trim(($row['sh_Fname'] ?? '') . ' ' . ($row['sh_Lname'] ?? ''));
            $apprBy = $t !== '' ? $t : '—';
        }

        $apprDate = ($hasAudit && !empty($row['state_head_approve_date'])) ? fmt_dt($row['state_head_approve_date']) : '—';
        $apprAmt = '—';
        if ($hasAudit && array_key_exists('state_head_approve_amount', $row) && $row['state_head_approve_amount'] !== null && $row['state_head_approve_amount'] !== '') {
            $apprAmt = fmt_amt($row['state_head_approve_amount']);
        }
        $pumpName = resolve_pump_name($row);
        ?>
            <tr>
                <td><?php echo (int) $row['id']; ?></td>
                <td><?php echo htmlspecialchars($pdDisp); ?></td>
                <td><?php echo htmlspecialchars($row['ProductName'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars((string) asset_qty_from_shop($row['ShopName'] ?? '')); ?></td>
                <td><?php echo number_format((float) ($row['Price'] ?? 0), 2); ?></td>
                <td><?php echo htmlspecialchars(remark_short($remark, 80)); ?></td>
                <td><?php echo htmlspecialchars($pumpName); ?></td>
                <td><?php echo status_label($fnSt); ?></td>
                <td><?php echo htmlspecialchars($apprBy); ?></td>
                <td><?php echo status_label($shSt); ?></td>
                <td><?php echo htmlspecialchars($apprDate); ?></td>
                <td><?php echo htmlspecialchars($apprAmt); ?></td>
                <?php if ($filter === 'pending') { ?>
                <td>
                    <button type="button" class="btn btn-sm btn-success btn-sh-open-approve" data-toggle="modal" data-target="#modalStateHeadApprove"
                        data-id="<?php echo (int) $row['id']; ?>"
                        data-price="<?php echo htmlspecialchars((string) ((float) ($row['Price'] ?? 0)), ENT_QUOTES, 'UTF-8'); ?>"
                        data-product="<?php echo htmlspecialchars($row['ProductName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        data-pump="<?php echo htmlspecialchars($pumpName, ENT_QUOTES, 'UTF-8'); ?>">Approve</button>
                    <a href="state-head-assets-approval.php?filter=<?php echo urlencode($filter); ?>&amp;do=reject&amp;id=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject this asset request?');">Reject</a>
                </td>
                <?php } ?>
            </tr>
<?php
    }
}
?>
        </tbody>
    </table>
</div>
</div>

<div class="modal fade" id="modalStateHeadApprove" tabindex="-1" role="dialog" aria-labelledby="modalStateHeadApproveLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="post" action="state-head-assets-approval.php" id="formStateHeadApprove">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalStateHeadApproveLabel">State head — Approve</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
          <p class="mb-1"><strong>Product:</strong> <span id="sh_modal_product"></span></p>
          <p class="mb-3"><strong>Pump name:</strong> <span id="sh_modal_pump"></span></p>
          <div class="form-group">
            <label class="form-label">Approve amount <span class="text-danger">*</span></label>
            <input type="number" name="approve_amount" id="sh_approve_amount" class="form-control" step="0.01" min="0" required placeholder="Enter amount">
            <small class="text-muted">Default is the request price; you can change it.</small>
          </div>
          <input type="hidden" name="post_state_head_approve" value="1">
          <input type="hidden" name="asset_id" id="sh_approve_asset_id" value="">
          <input type="hidden" name="filter_redirect" value="<?php echo htmlspecialchars($filter, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Confirm approve</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php } ?>

</div>

<?php include_once 'footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>

<?php include_once 'footer_script.php'; ?>
<?php if ($hasCols) { ?>
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        scrollX: true
    });
    $(document).on('click', '.btn-sh-open-approve', function() {
        var btn = $(this);
        $('#sh_approve_asset_id').val(btn.data('id'));
        $('#sh_modal_product').text(btn.data('product') || '—');
        $('#sh_modal_pump').text(btn.data('pump') || '—');
        var p = btn.data('price');
        $('#sh_approve_amount').val(p !== undefined && p !== '' ? p : '');
    });
});
</script>
<?php } ?>
</body>
</html>
