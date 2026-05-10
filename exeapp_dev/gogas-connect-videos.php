<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

$PageName = 'Gogas Connect Videos';

/**
 * Match admin panel: accept full YouTube URLs or bare video id.
 */
function exe_gogas_youtube_video_id($raw)
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $raw)) {
        return $raw;
    }
    if (preg_match('#^(?:https?://)?(?:www\.)?youtu\.be/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/embed/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/shorts/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/live/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    $parts = parse_url($raw);
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $q);
        if (!empty($q['v']) && preg_match('/^([a-zA-Z0-9_-]{11})/', $q['v'], $m)) {
            return $m[1];
        }
    }

    return $raw;
}

$sql = "SELECT * FROM tbl_gogass_connect_videos WHERE status = 1 ORDER BY sort_order ASC, id DESC";
$res = $conn->query($sql);
$videos = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $videos[] = $row;
    }
}
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $Proj_Title; ?> | Gogas Connect Videos</title>
    <link rel="manifest" href="manifest.json" />
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" id="style">
    <link rel="stylesheet" href="dist/css/styles.css" />
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f0f2f5; }
        .gcv-page-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
            text-align: left;
        }
        .gcv-card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
            overflow: hidden;
            margin-bottom: 1.25rem;
            background: #fff;
        }
        .gcv-card .card-body { padding: 1rem 1rem 1.1rem; }
        .gcv-card .card-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 0.5rem;
        }
        .gcv-card .card-text {
            font-size: 0.875rem;
            line-height: 1.45;
            color: #5c5c6c;
            margin-bottom: 0.85rem;
        }
        .gcv-embed-wrap {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #111;
        }
        .gcv-embed-wrap iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        .gcv-empty {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #888;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
    </style>
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">

<?php include_once 'sidebar.php'; ?>

<main class="flex-shrink-0 main">
    <?php include_once 'top_header.php'; ?>

    <div class="main-container" style="background:#f0f2f5; min-height: 60vh;">
        <div class="container py-3 pb-5">
            <h1 class="gcv-page-title">Gogas Connect Videos</h1>

            <?php if (count($videos) === 0) { ?>
                <div class="gcv-empty">
                    <span class="material-icons" style="font-size: 48px; opacity: .35;">video_library</span>
                    <p class="mb-0 mt-2">No videos available yet.</p>
                </div>
            <?php } else { ?>
                <div class="row">
                    <?php foreach ($videos as $v) {
                        $yid = exe_gogas_youtube_video_id($v['video']);
                        ?>
                    <div class="col-12">
                        <div class="card gcv-card">
                            <div class="card-body">
                                <h2 class="card-title"><?php echo htmlspecialchars($v['title']); ?></h2>
                                <?php if (trim((string)$v['detail']) !== '') { ?>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($v['detail'])); ?></p>
                                <?php } ?>
                                <?php if ($yid !== '') { ?>
                                <div class="gcv-embed-wrap">
                                    <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($yid); ?>"
                                        title="<?php echo htmlspecialchars($v['title']); ?>"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        loading="lazy"></iframe>
                                </div>
                                <?php } else { ?>
                                <p class="text-muted small mb-0">Video unavailable.</p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include_once 'footer.php'; ?>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
