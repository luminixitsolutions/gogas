<?php session_start();
require_once 'config.php';
$user_id = $_SESSION['User']['id'];
$PageName = "My Assets";
$Page = "Recharge";
$WallMsg = "NotShow";

$assets = [];
$res = @$conn->query("SELECT * FROM tbl_assets WHERE CreatedBy='" . (int) $user_id . "' ORDER BY id DESC");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $assets[] = $r;
    }
}

function asset_approval_badge($st)
{
    $st = (string) $st;
    if ($st === '1') {
        return ['approved', 'Approved'];
    }
    if ($st === '2') {
        return ['rejected', 'Rejected'];
    }

    return ['pending', 'Pending'];
}
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
  <style>
    .assets-view-page { background: #f5f7fb; min-height: 100vh; }
    .assets-view-wrap { padding-bottom: 1.5rem; }
    .assets-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
      padding: 0 2px;
    }
    .assets-toolbar h1 {
      font-size: 1.125rem;
      font-weight: 600;
      color: #1e293b;
      margin: 0;
      letter-spacing: -0.02em;
    }
    .assets-add-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.5rem 1rem;
      font-size: 0.8125rem;
      font-weight: 500;
      border-radius: 999px;
      box-shadow: 0 4px 14px rgba(54, 41, 183, 0.35);
    }
    .assets-add-btn .material-icons { font-size: 1.125rem; }
    .asset-card {
      border: none;
      border-radius: 18px;
      overflow: hidden;
      margin-bottom: 1rem;
      box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
      background: #fff;
    }
    .asset-card-top {
      height: 4px;
      background: linear-gradient(90deg, #3629b7 0%, #5b4bdb 50%, #7c6ae8 100%);
    }
    .asset-card-inner { padding: 1rem 1.15rem 1.1rem; }
    .asset-card-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 0.75rem;
      margin-bottom: 0.85rem;
    }
    .asset-product-name {
      font-size: 1.05rem;
      font-weight: 600;
      color: #0f172a;
      line-height: 1.35;
      margin: 0 0 0.2rem 0;
    }
    .asset-amount {
      font-size: 1.35rem;
      font-weight: 600;
      color: #3629b7;
      white-space: nowrap;
      letter-spacing: -0.03em;
    }
    .asset-amount small {
      font-size: 0.75rem;
      font-weight: 500;
      color: #64748b;
      vertical-align: 0.15em;
    }
    .asset-meta-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.65rem 0.75rem;
    }
    .asset-meta-item {
      display: flex;
      align-items: flex-start;
      gap: 0.45rem;
      font-size: 0.8125rem;
      color: #475569;
      line-height: 1.4;
    }
    .asset-meta-item .mi {
      font-size: 1.125rem;
      color: #3629b7;
      opacity: 0.85;
      flex-shrink: 0;
      margin-top: 1px;
    }
    .asset-meta-item span.label {
      display: block;
      font-size: 0.6875rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #94a3b8;
      font-weight: 600;
      margin-bottom: 0.1rem;
    }
    .asset-meta-full { grid-column: 1 / -1; }
    .asset-remark {
      margin-top: 0.75rem;
      padding: 0.75rem 0.9rem;
      background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
      border-radius: 12px;
      border-left: 3px solid #3629b7;
      font-size: 0.875rem;
      color: #334155;
      line-height: 1.45;
    }
    .asset-remark .asset-remark-label {
      font-size: 0.6875rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #3629b7;
      font-weight: 600;
      margin-bottom: 0.35rem;
    }
    .asset-actions {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
      flex-shrink: 0;
    }
    .asset-actions a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 12px;
      text-decoration: none;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .asset-actions a:active { transform: scale(0.96); }
    .asset-actions .btn-edit {
      background: #eef2ff;
      color: #3629b7;
      box-shadow: 0 2px 8px rgba(54, 41, 183, 0.12);
    }
    .asset-actions .btn-edit:hover { background: #e0e7ff; color: #2d2199; }
    .asset-actions .btn-del {
      background: #fef2f2;
      color: #dc2626;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.1);
    }
    .asset-actions .btn-del:hover { background: #fee2e2; color: #b91c1c; }
    .asset-badge {
      display: inline-block;
      font-size: 0.6875rem;
      font-weight: 600;
      padding: 0.2rem 0.5rem;
      border-radius: 6px;
      background: #f1f5f9;
      color: #64748b;
    }
    .assets-empty {
      text-align: center;
      padding: 2.5rem 1.25rem;
      border-radius: 18px;
      background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
      border: 1px dashed #cbd5e1;
    }
    .assets-empty .material-icons {
      font-size: 3rem;
      color: #cbd5e1;
      margin-bottom: 0.75rem;
    }
    .assets-empty p { color: #64748b; font-size: 0.9rem; margin: 0 0 1rem; }
    .asset-req-meta {
      font-size: 0.8125rem;
      color: #4b5563;
      margin-bottom: 0.75rem;
      line-height: 1.5;
    }
    .asset-req-meta strong { color: #374151; font-weight: 600; }
    .asset-status-block {
      margin-top: 0.85rem;
      padding-top: 0.85rem;
      border-top: 1px solid #e5e7eb;
    }
    .asset-status-label {
      font-size: 0.6875rem;
      font-weight: 600;
      color: #6b7280;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      margin-bottom: 0.45rem;
    }
    .asset-status-row {
      font-size: 0.8125rem;
      color: #374151;
      line-height: 1.6;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.35rem 0.25rem;
    }
    .asset-status-sep { color: #d1d5db; font-weight: 300; margin: 0 0.15rem; }
    .badge-pending {
      background: linear-gradient(135deg, #fef3c7, #fde68a);
      color: #92400e;
      padding: 4px 10px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 11px;
      display: inline-block;
    }
    .badge-approved {
      background: linear-gradient(135deg, #d1fae5, #a7f3d0);
      color: #065f46;
      padding: 4px 10px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 11px;
      display: inline-block;
    }
    .badge-rejected {
      background: linear-gradient(135deg, #fee2e2, #fecaca);
      color: #991b1b;
      padding: 4px 10px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 11px;
      display: inline-block;
    }
  </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay assets-view-page">


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <!-- page content start -->
<?php
if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "delete") {
    $id = $_REQUEST["id"];
    $sql11 = "DELETE FROM tbl_assets WHERE id = '$id'";
    $conn->query($sql11);
    ?>
    <script type="text/javascript">
      window.location.href="view-assets.php";
    </script>
<?php } ?>


        <div class="main-container assets-view-wrap">
            <div class="container">

                <div class="assets-toolbar">
                  <h1>My assets</h1>
                  <a href="add-assets.php" class="btn btn-sm btn-default rounded-pill assets-add-btn">
                    <i class="material-icons">add</i> Add new
                  </a>
                </div>

                        <?php if (count($assets) === 0) { ?>
                        <div class="assets-empty">
                          <i class="material-icons">inventory_2</i>
                          <p>No assets yet. Add your first product with quantity, date, and remarks.</p>
                          <a href="add-assets.php" class="btn btn-default rounded-pill btn-sm px-4">Add asset</a>
                        </div>
                        <?php } ?>

                        <?php foreach ($assets as $result) {
                            $pd = $result['PurchaseDate'] ?? '';
                            $reqDateDm = '';
                            if ($pd !== '' && $pd !== null && $pd !== '0000-00-00') {
                                $reqDateDm = date('d/m/Y', strtotime(str_replace('-', '/', $pd)));
                            }
                            $shRaw = isset($result['state_head_status']) ? $result['state_head_status'] : '0';
                            $fnRaw = isset($result['finance_status']) ? $result['finance_status'] : '0';
                            list($shClass, $shText) = asset_approval_badge($shRaw);
                            list($fnClass, $fnText) = asset_approval_badge($fnRaw);
                            $qtyFromShop = null;
                            if (preg_match('/Qty:\s*(\d+)/i', (string) ($result['ShopName'] ?? ''), $m)) {
                                $qtyFromShop = (int) $m[1];
                            }
                            $remark = trim((string) ($result['Address'] ?? ''));
                            $showRemark = ($remark !== '' && $remark !== '-');
                            $phone = trim((string) ($result['Phone'] ?? ''));
                            $legacyShop = trim((string) ($result['ShopName'] ?? ''));
                            $gst = trim((string) ($result['Gst'] ?? ''));
                            $showGst = ($gst !== '' && strcasecmp($gst, 'No') !== 0);
                            ?>
                        <div class="card asset-card">
                            <div class="asset-card-top"></div>
                            <div class="asset-card-inner">
                                <div class="asset-card-head">
                                    <div style="min-width:0;">
                                        <p class="asset-product-name"><?php echo htmlspecialchars($result['ProductName'] ?? ''); ?></p>
                                        <div class="asset-amount"><small>₹</small><?php echo number_format((float) $result['Price'], 2); ?></div>
                                    </div>
                                   <!-- <div class="asset-actions">
                                        <a href="add-assets.php?id=<?php echo (int) $result['id']; ?>" class="btn-edit" title="Edit"><i class="fa fa-edit"></i></a>
                                        <a href="view-assets.php?action=delete&id=<?php echo (int) $result['id']; ?>" class="btn-del" title="Delete" onclick="return confirm('Delete this asset?');"><i class="fa fa-trash"></i></a>
                                    </div>-->
                                </div>

                                <?php if ($reqDateDm !== '') { ?>
                                <div class="asset-req-meta">
                                    <strong>Req. date:</strong> <?php echo htmlspecialchars($reqDateDm); ?>
                                </div>
                                <?php } ?>

                                <div class="asset-meta-grid">
                                    <?php if ($qtyFromShop !== null) { ?>
                                    <div class="asset-meta-item <?php echo ($reqDateDm !== '') ? 'asset-meta-full' : ''; ?>">
                                        <i class="material-icons mi">layers</i>
                                        <div>
                                            <span class="label">Quantity</span>
                                            <?php echo (int) $qtyFromShop; ?>
                                        </div>
                                    </div>
                                    <?php } elseif ($legacyShop !== '') { ?>
                                    <div class="asset-meta-item asset-meta-full">
                                        <i class="material-icons mi">store</i>
                                        <div>
                                            <span class="label">Shop / details</span>
                                            <?php echo htmlspecialchars($legacyShop); ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php if ($showGst) { ?>
                                    <div class="asset-meta-item <?php echo ($qtyFromShop !== null && $reqDateDm !== '') ? 'asset-meta-full' : ''; ?>">
                                        <i class="material-icons mi">receipt_long</i>
                                        <div>
                                            <span class="label">GST on bill</span>
                                            <span class="asset-badge"><?php echo htmlspecialchars($gst); ?></span>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php if ($phone !== '') { ?>
                                    <div class="asset-meta-item asset-meta-full">
                                        <i class="material-icons mi">phone</i>
                                        <div>
                                            <span class="label">Phone</span>
                                            <?php echo htmlspecialchars($phone); ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>

                                <?php if ($showRemark) { ?>
                                <div class="asset-remark">
                                    <div class="asset-remark-label">Remark</div>
                                    <?php echo nl2br(htmlspecialchars($remark)); ?>
                                </div>
                                <?php } ?>

                                <div class="asset-status-block">
                                    <div class="asset-status-label">Approval</div>
                                    <div class="asset-status-row">
                                        State head: <span class="badge-<?php echo $shClass; ?>"><?php echo $shText; ?></span>
                                        <span class="asset-status-sep">|</span>
                                        Finance: <span class="badge-<?php echo $fnClass; ?>"><?php echo $fnText; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <?php } ?>

                        <input type="text" class="Exp_Id" value="" style="display:none;">

                    <div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">

        <h5 class="modal-title">Are you sure?</h5>
      </div>
      <div class="modal-body">

        <button type="button" class="btn btn-success" onclick="delete()">YES</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">NO</button>
      </div>

    </div>

  </div>
</div>

            </div>
        </div>
    </main>

<?php include 'footer.php';?>
    <!-- Required jquery and libraries -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>


    <!-- page level custom script -->
    <script src="js/app.js"></script>
<script>
    function getExpId(id){
        $('#myModal').modal('show');
        $('.Exp_Id').val(id);
    }
</script>

</body>

</html>
