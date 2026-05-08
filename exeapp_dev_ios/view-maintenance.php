<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "View Maintenance";
$UserId = $_SESSION['User']['id'];

$msg = isset($_GET['msg']) ? trim($_GET['msg']) : '';
$list = [];
$sql = "SELECT id, pump_name, inspection_date, dispensing_unit_status, air_machine_status, generator_status, fire_extinguisher_status, electrical_status, cctv_status, lighting_status, remarks, created_at FROM tbl_maintenance ORDER BY created_at DESC";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $list[] = $row;
    }
}
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $Proj_Title; ?> - View Maintenance</title>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
        body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
        .pretty-page-title{ font-size: 18px; font-weight: 600; color: #1a1a1a; }
        .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
        .pretty-empty{ background: #fff; border-radius: 18px; padding: 32px 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); text-align: center; }
        .pretty-empty .icon-wrap{ width: 72px; height: 72px; margin: 0 auto 16px; background: linear-gradient(135deg,#e0e7ff,#eef2ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; }
        .pretty-empty .msg{ font-size: 16px; font-weight: 500; color: #374151; margin-bottom: 20px; }
        .view-cards-page { padding-bottom: 2rem; }
        .view-cards-page .page-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem; }
        .view-cards-page .page-head h5 { margin: 0; font-weight: 600; color: #1a1a1a; }
        .view-cards-page .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem; }
        .view-cards-page .record-card { background: #fff; border-radius: 18px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
        .view-cards-page .record-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .view-cards-page .record-card .card-head { background: linear-gradient(135deg, #016bb5 0%, #0280d4 100%); color: #fff; padding: 1rem 1.25rem; }
        .view-cards-page .record-card .card-head .pump-name { font-weight: 600; font-size: 1.05rem; margin: 0 0 0.25rem 0; }
        .view-cards-page .record-card .card-head .card-meta { font-size: 0.8rem; opacity: 0.9; }
        .view-cards-page .record-card .card-body { padding: 1.25rem; }
        .view-cards-page .record-card .detail-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 0.4rem 0; font-size: 0.9rem; border-bottom: 1px solid #f0f0f0; }
        .view-cards-page .record-card .detail-row:last-child { border-bottom: none; }
        .view-cards-page .record-card .detail-label { color: #666; flex-shrink: 0; margin-right: 0.5rem; }
        .view-cards-page .record-card .detail-value { text-align: right; font-weight: 500; color: #333; }
        .view-cards-page .record-card .status-badges { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.5rem; }
        .view-cards-page .record-card .badge-pill { font-size: 0.7rem; padding: 0.25rem 0.5rem; border-radius: 20px; font-weight: 500; }
        .view-cards-page .record-card .badge-ok { background: #d4edda; color: #155724; }
        .view-cards-page .record-card .badge-warn { background: #fff3cd; color: #856404; }
        .view-cards-page .record-card .badge-fail { background: #f8d7da; color: #721c24; }
        .view-cards-page .record-card .card-foot { padding: 0.75rem 1.25rem; background: #f8f9fa; border-top: 1px solid #eee; }
        .view-cards-page .record-card .btn-delete { font-size: 0.8rem; padding: 0.35rem 0.75rem; border-radius: 8px; }
        .view-cards-page .empty-state { text-align: center; padding: 3rem 1.5rem; background: #f8f9fa; border-radius: 12px; color: #666; }
        .view-cards-page .empty-state .icon-placeholder { font-size: 3rem; opacity: 0.4; margin-bottom: 0.75rem; }
    </style>
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>
        <div class="main-container">
            <div class="container view-cards-page">
                <?php if ($msg === 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">Saved successfully.
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php elseif ($msg === 'deleted'): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">Record deleted.
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php elseif ($msg === 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">An error occurred.
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php endif; ?>
                <div class="page-head d-flex justify-content-between align-items-center mt-2">
                    <h5 class="pretty-page-title mb-0">🔧 Maintenance</h5>
                    <a href="add-maintenance.php" class="btn-pretty">Add New</a>
                </div>
                <?php if (empty($list)): ?>
                    <div class="pretty-empty">
                        <div class="icon-wrap">🔧</div>
                        <p class="msg">No maintenance records yet.</p>
                        <a href="add-maintenance.php" class="btn-pretty">Add first record</a>
                    </div>
                <?php else: ?>
                    <div class="cards-grid">
                        <?php foreach ($list as $r):
                            $statuses = array_filter([
                                'Dispensing' => $r['dispensing_unit_status'] ?? null,
                                'Air' => $r['air_machine_status'] ?? null,
                                'Generator' => $r['generator_status'] ?? null,
                                'Fire Ext.' => $r['fire_extinguisher_status'] ?? null,
                                'Electrical' => $r['electrical_status'] ?? null,
                                'CCTV' => $r['cctv_status'] ?? null,
                                'Lighting' => $r['lighting_status'] ?? null,
                            ]);
                        ?>
                        <article class="record-card">
                            <div class="card-head">
                                <h6 class="pump-name"><?php echo htmlspecialchars($r['pump_name']); ?></h6>
                                <div class="card-meta">Inspection: <?php echo htmlspecialchars($r['inspection_date']); ?> · #<?php echo (int)$r['id']; ?></div>
                            </div>
                            <div class="card-body">
                                <?php foreach ($statuses as $label => $val): if ($val === '' || $val === null) continue;
                                    $v = strtolower($val);
                                    $badgeClass = (strpos($v, 'ok') !== false || strpos($v, 'good') !== false || $v === 'yes') ? 'badge-ok' : ((strpos($v, 'fail') !== false || strpos($v, 'no') !== false) ? 'badge-fail' : 'badge-warn');
                                ?>
                                <div class="detail-row">
                                    <span class="detail-label"><?php echo htmlspecialchars($label); ?></span>
                                    <span class="badge-pill <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($val); ?></span>
                                </div>
                                <?php endforeach; ?>
                                <?php if (!empty(trim($r['remarks'] ?? ''))): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Remarks</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($r['remarks']); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="detail-row">
                                    <span class="detail-label">Created</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($r['created_at']); ?></span>
                                </div>
                            </div>
                            <div class="card-foot">
                                <a href="delete-maintenance.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-danger btn-delete" onclick="return confirm('Delete this record?');">Delete</a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
