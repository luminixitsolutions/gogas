<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

$PageName = "View PR Request";
$UserId = $_SESSION['User']['id'];
$FrId = $UserId;

$requests = [];
$requestIds = [];

if ($FrId > 0) {
    $FrIdEsc = $conn->real_escape_string($FrId);
    $sql = "SELECT r.id, r.FrId, r.request_date, r.narration, r.Status, r.created_at,
            COUNT(i.id) AS line_count,
            COALESCE(SUM(i.Qty), 0) AS total_qty,
            COALESCE(SUM(i.Qty * i.QuotationRate), 0) AS total_amt
            FROM tbl_pr_request r
            LEFT JOIN tbl_pr_request_items i ON i.pr_id = r.id
            WHERE r.FrId = '$FrIdEsc'
            GROUP BY r.id, r.FrId, r.request_date, r.narration, r.Status, r.created_at
            ORDER BY r.id DESC";
    $res = $conn->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $requests[] = $row;
            $requestIds[] = (int)$row['id'];
        }
    }
}

$itemsByPr = [];
if (!empty($requestIds)) {
    $ids = implode(',', array_map('intval', $requestIds));
    $sql2 = "SELECT * FROM tbl_pr_request_items WHERE pr_id IN ($ids) ORDER BY pr_id, id";
    $res2 = $conn->query($sql2);
    if ($res2) {
        while ($item = $res2->fetch_assoc()) {
            $pid = (int)$item['pr_id'];
            if (!isset($itemsByPr[$pid])) $itemsByPr[$pid] = [];
            $itemsByPr[$pid][] = $item;
        }
    }
}

function prStatusText($s) {
    $s = (int)$s;
    if ($s === 2) return ['Approved', 'bg-success text-white'];
    if ($s === 3) return ['Rejected', 'bg-danger text-white'];
    return ['Pending', 'bg-warning text-dark'];
}
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $Proj_Title; ?> - View PR Request</title>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-title-pr { font-size:1.3rem; font-weight:700; color:#1a7f5c; margin-bottom:18px; }
        #searchBox { border-radius:10px; border:1px solid #a8d5b8; font-size:13px; }
        .table th, .table td { border:1px solid #e3dfff; font-size:13px; padding:9px; text-align:center; vertical-align:middle; }
        .table thead th { background:#1a7f5c; color:#fff; font-weight:600; }
        .pr-row { background:#f9f8ff; font-weight:500; }
        .btn-view-pr { background:#1a7f5c; border:none; font-size:12px; border-radius:8px; color:#fff; }
        .btn-view-pr:hover { color:#fff; background:#156b4a; }
        .pr-details-table { margin:0; font-size:12px; }
        .pr-details-table thead th { background:#156b4a; color:#fff; font-weight:600; }
        .pr-details-table td { padding:6px 8px; }
        .badge-status { font-size:11px; padding:4px 8px; border-radius:6px; }
        /* Mobile: card list */
        .pr-card-list { display: none; }
        .pr-table-wrap { display: block; }
        @media (max-width: 768px) {
            .pr-table-wrap { display: none !important; }
            .pr-card-list { display: block !important; }
        }
        @media (min-width: 769px) {
            .pr-card-list { display: none !important; }
        }
        .pr-card-item {
            background:#fff;
            border:1px solid #c8e6c9;
            border-radius:12px;
            padding:14px;
            margin-bottom:12px;
            box-shadow:0 2px 8px rgba(26,127,92,0.08);
        }
        .pr-card-item .pr-card-header { font-weight:700; color:#1a7f5c; font-size:1rem; margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #e8f5e9; }
        .pr-card-item .pr-card-row { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:4px 0; }
        .pr-card-item .pr-card-row .label { color:#6c757d; }
        .pr-card-item .pr-card-row .val { font-weight:600; color:#333; }
        .pr-card-item .pr-card-actions { margin-top:12px; padding-top:10px; border-top:1px solid #e8f5e9; }
        .pr-card-item .pr-card-details { margin-top:12px; padding:10px; background:#f8fdf9; border-radius:8px; font-size:12px; display:none; }
        .pr-card-item .pr-card-details.show { display:block; }
        .pr-card-item .item-line { padding:6px 0; border-bottom:1px solid #e8f5e9; }
        .pr-card-item .item-line:last-child { border-bottom:0; }
        .btn-add-pr-mobile { background:#1a7f5c; color:#fff; border:none; border-radius:8px; padding:8px 14px; font-size:13px; }
        .btn-add-pr-mobile:hover { color:#fff; background:#156b4a; }
    </style>
    <script src="js/jquery.min3.5.1.js"></script>
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <h5 class="page-title-pr"><i class="fa fa-box"></i> View Purchase Requests</h5>
                        <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
                            <input type="text" id="searchBox" class="form-control flex-grow-1" placeholder="Search PR no / date / amount" style="min-width:120px;">
                            <button id="clearSearch" class="btn btn-outline-secondary btn-sm">Clear</button>
                            <a href="add-pr-request.php" class="btn btn-add-pr-mobile btn-sm"><i class="fa fa-plus"></i> Add PR</a>
                        </div>

                        <!-- Mobile: card list -->
                        <div class="pr-card-list" id="prCardList">
<?php
if (empty($requests)) {
    echo '<p class="text-center text-muted py-4">No purchase requests found.</p>';
} else {
    foreach ($requests as $row) {
        $prId = (int)$row['id'];
        $prNo = 'PR' . str_pad($prId, 4, '0', STR_PAD_LEFT);
        $totalQty = (float)$row['total_qty'];
        $totalAmt = (float)$row['total_amt'];
        $lineCount = (int)$row['line_count'];
        $reqDate = $row['request_date'];
        $reqDateFmt = $reqDate ? date('d-M-Y', strtotime($reqDate)) : '-';
        list($statusText, $statusClass) = prStatusText($row['Status']);
        $items = isset($itemsByPr[$prId]) ? $itemsByPr[$prId] : [];
?>
                            <div class="pr-card-item pr-card" data-pr-id="<?= $prId ?>" data-pr-no="<?= htmlspecialchars($prNo) ?>" data-date="<?= htmlspecialchars($reqDate) ?>" data-amount="<?= $totalAmt ?>">
                                <div class="pr-card-header"><?= htmlspecialchars($prNo) ?></div>
                                <div class="pr-card-row"><span class="label">Total Lines</span><span class="val"><?= $lineCount ?></span></div>
                                <div class="pr-card-row"><span class="label">Total Qty</span><span class="val"><?= number_format($totalQty, 2) ?></span></div>
                                <div class="pr-card-row"><span class="label">Total (&#8377;)</span><span class="val">&#8377;<?= number_format($totalAmt, 2) ?></span></div>
                                <div class="pr-card-row"><span class="label">Request Date</span><span class="val"><?= $reqDateFmt ?></span></div>
                                <div class="pr-card-row"><span class="label">Status</span><span class="val"><span class="badge badge-status <?= $statusClass ?>"><?= $statusText ?></span></span></div>
                                <div class="pr-card-actions">
                                    <button type="button" class="btn btn-view-pr btn-sm btn-toggle-card" data-target="#prCardDetail<?= $prId ?>"><i class="fa fa-eye"></i> View</button>
                                </div>
                                <div class="pr-card-details" id="prCardDetail<?= $prId ?>">
                                    <?php
                                    if (empty($items)) {
                                        echo '<p class="text-muted mb-0">No items</p>';
                                    } else {
                                        $sn = 0;
                                        foreach ($items as $it) {
                                            $sn++;
                                            $lineTotal = (float)$it['Qty'] * (float)$it['QuotationRate'];
                                            echo '<div class="item-line">';
                                            echo '<strong>#' . $sn . '</strong> ' . htmlspecialchars($it['MaterialName'] ?? '') . ' &ndash; Qty: ' . number_format((float)$it['Qty'], 2);
                                            echo ' &times; &#8377;' . number_format((float)$it['QuotationRate'], 2) . ' = &#8377;' . number_format($lineTotal, 2);
                                            echo '<br><small class="text-muted">' . htmlspecialchars($it['MaterialType'] ?? '') . ' | ' . htmlspecialchars($it['VendorName'] ?? '-') . '</small>';
                                            echo '</div>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
<?php
    }
}
?>
                        </div>

                        <!-- Desktop: table -->
                        <div class="table-responsive pr-table-wrap">
                            <table class="table table-hover" id="prTable">
                                <thead>
                                    <tr>
                                        <th>PR No</th>
                                        <th>Total Lines</th>
                                        <th>Total Qty</th>
                                        <th>Total (&#8377;)</th>
                                        <th>Request Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php
if (empty($requests)) {
    echo "<tr><td colspan='7' class='text-center text-muted'>No purchase requests found.</td></tr>";
} else {
    foreach ($requests as $row) {
        $prId = (int)$row['id'];
        $prNo = 'PR' . str_pad($prId, 4, '0', STR_PAD_LEFT);
        $totalQty = (float)$row['total_qty'];
        $totalAmt = (float)$row['total_amt'];
        $lineCount = (int)$row['line_count'];
        $reqDate = $row['request_date'];
        $reqDateFmt = $reqDate ? date('d-M-Y', strtotime($reqDate)) : '-';
        list($statusText, $statusClass) = prStatusText($row['Status']);
?>
                                    <tr class="pr-row" data-pr-id="<?= $prId ?>" data-pr-no="<?= htmlspecialchars($prNo) ?>" data-date="<?= htmlspecialchars($reqDate) ?>" data-amount="<?= $totalAmt ?>">
                                        <td><?= htmlspecialchars($prNo) ?></td>
                                        <td><?= $lineCount ?></td>
                                        <td><?= number_format($totalQty, 2) ?></td>
                                        <td>&#8377;<?= number_format($totalAmt, 2) ?></td>
                                        <td><?= $reqDateFmt ?></td>
                                        <td><span class="badge badge-status <?= $statusClass ?>"><?= $statusText ?></span></td>
                                        <td>
                                            <button type="button" class="btn btn-view-pr btn-sm btn-toggle" data-target="#prDetail<?= $prId ?>"><i class="fa fa-eye"></i> View</button>
                                        </td>
                                    </tr>
                                    <tr class="pr-details collapse" id="prDetail<?= $prId ?>" style="display:none;">
                                        <td colspan="7" class="p-2 bg-light">
                                            <table class="table table-bordered pr-details-table mb-0">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Material Type</th>
                                                    <th>Material Name</th>
                                                    <th>Qty</th>
                                                    <th>Quotation Rate</th>
                                                    <th>UOM</th>
                                                    <th>Vendor Name</th>
                                                    <th>Total</th>
                                                </tr>
                                                </thead>
                                                <tbody>
<?php
        $items = isset($itemsByPr[$prId]) ? $itemsByPr[$prId] : [];
        if (empty($items)) {
            echo "<tr><td colspan='8' class='text-center text-muted'>No items</td></tr>";
        } else {
            $sn = 0;
            foreach ($items as $it) {
                $sn++;
                $lineTotal = (float)$it['Qty'] * (float)$it['QuotationRate'];
                echo "<tr>";
                echo "<td>{$sn}</td>";
                echo "<td>" . htmlspecialchars($it['MaterialType'] ?? '-') . "</td>";
                echo "<td>" . htmlspecialchars($it['MaterialName'] ?? '') . "</td>";
                echo "<td>" . number_format((float)$it['Qty'], 2) . "</td>";
                echo "<td>&#8377;" . number_format((float)$it['QuotationRate'], 2) . "</td>";
                echo "<td>" . htmlspecialchars($it['UOM'] ?? '-') . "</td>";
                echo "<td>" . htmlspecialchars($it['VendorName'] ?? '-') . "</td>";
                echo "<td>&#8377;" . number_format($lineTotal, 2) . "</td>";
                echo "</tr>";
            }
        }
?>
                                                </tbody>
                                            </table>
                                        </td>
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
        </div>
    </main>
    <br><br><br><br>
    <?php include 'footer.php'; ?>

    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.js"></script>
    <script src="js/main.js"></script>
    <script>
    $(function() {
        function normalize(v) { return (v || '').toString().toLowerCase().replace(/\s+/g, ' '); }
        function applySearchFilter(term) {
            var q = normalize(term);
            $('#prTable tbody tr.pr-row').each(function() {
                var row = $(this);
                var text = normalize(row.find('td').text());
                var match = q === '' || text.indexOf(q) !== -1;
                row.toggle(match);
                var detail = row.next('.pr-details');
                if (detail.length && !match) {
                    detail.hide();
                    row.find('.btn-toggle').html('<i class="fa fa-eye"></i> View');
                }
            });
            $('.pr-card-item').each(function() {
                var card = $(this);
                var text = normalize(card.text());
                var match = q === '' || text.indexOf(q) !== -1;
                card.toggle(match);
            });
        }
        $(document).on('click', '.btn-toggle', function(e) {
            e.preventDefault();
            var btn = $(this);
            var targetId = btn.attr('data-target');
            var target = $(targetId);
            if (!target.length) return;
            var isVisible = target.is(':visible');
            $('#prTable tbody tr.pr-details').hide();
            $('.btn-toggle').html('<i class="fa fa-eye"></i> View');
            if (!isVisible) {
                target.show();
                btn.html('<i class="fa fa-eye-slash"></i> Hide');
            }
        });
        $(document).on('click', '.btn-toggle-card', function(e) {
            e.preventDefault();
            var btn = $(this);
            var targetId = btn.attr('data-target');
            var target = $(targetId);
            if (!target.length) return;
            target.toggleClass('show');
            btn.html(target.hasClass('show') ? '<i class="fa fa-eye-slash"></i> Hide' : '<i class="fa fa-eye"></i> View');
        });
        $('#searchBox').on('input', function() { applySearchFilter($(this).val()); });
        $('#clearSearch').on('click', function() { $('#searchBox').val(''); applySearchFilter(''); });
    });
    </script>
</body>
</html>
