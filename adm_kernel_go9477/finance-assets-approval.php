<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = 'Assets-Management';
$Page = 'Finance-Assets-Approval';

$hasCols = false;
$chk = @$conn->query("SHOW COLUMNS FROM tbl_assets LIKE 'finance_status'");
if ($chk && $chk->num_rows > 0) {
    $hasCols = true;
}

$hasAudit = false;
$chkA = @$conn->query("SHOW COLUMNS FROM tbl_assets LIKE 'finance_by'");
if ($chkA && $chkA->num_rows > 0) {
    $hasAudit = true;
}

$filter = isset($_GET['filter']) ? strtolower(trim($_GET['filter'])) : 'pending';
if (!in_array($filter, ['pending', 'approve', 'reject'], true)) {
    $filter = 'pending';
}

if ($hasCols && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_finance_approve'])) {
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
            $conn->query("UPDATE tbl_assets SET finance_status='" . $esc . "', finance_by='" . $uid . "', finance_approve_date='" . $dt . "', finance_approve_amount='" . $amtEsc . "' WHERE id='" . $rid . "' AND state_head_status='1' AND IFNULL(finance_status,'0')='0'");
        } else {
            $conn->query("UPDATE tbl_assets SET finance_status='" . $esc . "' WHERE id='" . $rid . "' AND state_head_status='1' AND IFNULL(finance_status,'0')='0'");
        }
    }
    header('Location: finance-assets-approval.php?filter=' . urlencode($filter));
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
            $conn->query("UPDATE tbl_assets SET finance_status='" . $esc . "', finance_by='" . $uid . "', finance_approve_date='" . $dt . "', finance_approve_amount=NULL WHERE id='" . $rid . "' AND state_head_status='1' AND IFNULL(finance_status,'0')='0'");
        } else {
            $conn->query("UPDATE tbl_assets SET finance_status='" . $esc . "' WHERE id='" . $rid . "' AND state_head_status='1' AND IFNULL(finance_status,'0')='0'");
        }
    }
    header('Location: finance-assets-approval.php?filter=' . urlencode($filter));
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
<title><?php echo $Proj_Title; ?> | Finance Assets Approval</title>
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
<h4 class="font-weight-bold py-3 mb-0">Finance Assets Approval</h4>
<p class="text-muted small mb-3">Pending list shows requests already approved by State Head. Approve or Reject tabs show finance decisions.</p>

<?php if (!$hasCols) { ?>
<div class="alert alert-warning">
    Approval columns are missing on <code>tbl_assets</code>. Run <code>exeapp_dev_ios/sql/alter_tbl_assets_approval.sql</code>, then refresh this page.
</div>
<?php } else { ?>

<?php if (!$hasAudit) { ?>
<div class="alert alert-info mb-3">
    Optional: run <code>exeapp_dev_ios/sql/alter_tbl_assets_approval_audit.sql</code> to store <strong>approved by</strong>, <strong>approve date</strong>, and <strong>approve amount</strong>.
</div>
<?php } ?>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'pending' ? 'active' : ''; ?>" href="finance-assets-approval.php?filter=pending">Pending</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'approve' ? 'active' : ''; ?>" href="finance-assets-approval.php?filter=approve">Approve</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter === 'reject' ? 'active' : ''; ?>" href="finance-assets-approval.php?filter=reject">Reject</a>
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
                <th>State head</th>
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
    $where = "a.state_head_status='1' AND IFNULL(a.finance_status,'0')='0'";
} elseif ($filter === 'approve') {
    $where = "a.finance_status='1'";
} else {
    $where = "a.finance_status='2'";
}

$joinFn = $hasAudit ? 'LEFT JOIN tbl_users fn ON fn.id = a.finance_by' : '';
$sql = "SELECT a.*, 
        cr.ShopName AS creator_shop,
        pump.ShopName AS pump_fr_shop, pump.Fname AS pump_fr_fname, pump.Lname AS pump_fr_lname
        " . ($hasAudit ? ", fn.Fname AS fn_Fname, fn.Lname AS fn_Lname" : '') . "
        FROM tbl_assets a
        LEFT JOIN tbl_users cr ON cr.id = a.CreatedBy
        LEFT JOIN tbl_users pump ON pump.id = cr.UnderFrId
        " . $joinFn . "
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
        $shSt = isset($row['state_head_status']) ? $row['state_head_status'] : '0';
        $fnSt = isset($row['finance_status']) ? $row['finance_status'] : '0';

        $apprBy = '—';
        if ($hasAudit) {
            $t = trim(($row['fn_Fname'] ?? '') . ' ' . ($row['fn_Lname'] ?? ''));
            $apprBy = $t !== '' ? $t : '—';
        }

        $apprDate = ($hasAudit && !empty($row['finance_approve_date'])) ? fmt_dt($row['finance_approve_date']) : '—';
        $apprAmt = '—';
        if ($hasAudit && array_key_exists('finance_approve_amount', $row) && $row['finance_approve_amount'] !== null && $row['finance_approve_amount'] !== '') {
            $apprAmt = fmt_amt($row['finance_approve_amount']);
        }
        $prefFinanceAmt = (float) ($row['Price'] ?? 0);
        if ($hasAudit && isset($row['state_head_approve_amount']) && $row['state_head_approve_amount'] !== null && $row['state_head_approve_amount'] !== '') {
            $prefFinanceAmt = (float) $row['state_head_approve_amount'];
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
                <td><?php echo status_label($shSt); ?></td>
                <td><?php echo htmlspecialchars($apprBy); ?></td>
                <td><?php echo status_label($fnSt); ?></td>
                <td><?php echo htmlspecialchars($apprDate); ?></td>
                <td><?php echo htmlspecialchars($apprAmt); ?></td>
                <?php if ($filter === 'pending') { ?>
                <td>
                    <button type="button" class="btn btn-sm btn-success btn-fn-open-approve" data-toggle="modal" data-target="#modalFinanceApprove"
                        data-id="<?php echo (int) $row['id']; ?>"
                        data-price="<?php echo htmlspecialchars((string) $prefFinanceAmt, ENT_QUOTES, 'UTF-8'); ?>"
                        data-product="<?php echo htmlspecialchars($row['ProductName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        data-pump="<?php echo htmlspecialchars($pumpName, ENT_QUOTES, 'UTF-8'); ?>">Approve</button>
                    <a href="finance-assets-approval.php?filter=<?php echo urlencode($filter); ?>&amp;do=reject&amp;id=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject (finance) this asset request?');">Reject</a>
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

<div class="modal fade" id="modalFinanceApprove" tabindex="-1" role="dialog" aria-labelledby="modalFinanceApproveLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="post" action="finance-assets-approval.php" id="formFinanceApprove">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalFinanceApproveLabel">Finance — Approve</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
          <p class="mb-1"><strong>Product:</strong> <span id="fn_modal_product"></span></p>
          <p class="mb-3"><strong>Pump name:</strong> <span id="fn_modal_pump"></span></p>
          <div class="form-group">
            <label class="form-label">Approve amount <span class="text-danger">*</span></label>
            <input type="number" name="approve_amount" id="fn_approve_amount" class="form-control" step="0.01" min="0" required placeholder="Enter amount">
            <small class="text-muted">Default is the request price; you can change it.</small>
          </div>
          <input type="hidden" name="post_finance_approve" value="1">
          <input type="hidden" name="asset_id" id="fn_approve_asset_id" value="">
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
    $(document).on('click', '.btn-fn-open-approve', function() {
        var btn = $(this);
        $('#fn_approve_asset_id').val(btn.data('id'));
        $('#fn_modal_product').text(btn.data('product') || '—');
        $('#fn_modal_pump').text(btn.data('pump') || '—');
        var p = btn.data('price');
        $('#fn_approve_amount').val(p !== undefined && p !== '' ? p : '');
    });
});
</script>
<?php } ?>
</body>
</html>
