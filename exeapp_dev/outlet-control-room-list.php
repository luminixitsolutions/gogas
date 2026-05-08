<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Control Room";
$UserId = $_SESSION['User']['id']; 


?>

<!doctype html>
<html lang="en">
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
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">
      <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
</head>
<style>
.card {
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}
.btn-primary {
    border-radius: 20px;
}
</style>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

<?php include_once 'back-header.php'; ?>
<br><br>
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            Control Room Records
        </div>
        <div class="card-body">
    <div class="row">

        <?php 
       
        $sql = "SELECT tc.*,tu.CustomerId,tu.ShopName,tu2.Fname,tu.MainZoneId,tu.ZoneId,tu.SubZoneId FROM tbl_control_room tc 
                    LEFT JOIN tbl_users tu ON tu.id=tc.FrId 
                    LEFT JOIN tbl_users tu2 ON tu2.id=tc.CreatedBY WHERE 1";
           if($cpfranchise != ''){
    $sql .= " AND tc.FrId IN ($cpfranchise)";
}

if($cpzones != ''){
    $sql .= " AND tu.ZoneId IN ($cpzones)";
}

if($cpsubzones != ''){
    $sql .= " AND tu.SubZoneId IN ($cpsubzones)";
}

$res = $conn->query($sql);

        if($res->num_rows > 0){
            while($row = $res->fetch_assoc()){ 

                // Get first photo for thumbnail
                $photoSql = "SELECT photo FROM tbl_control_room_photos 
                             WHERE control_room_id='".$row['id']."' 
                             LIMIT 1";
                $photoRes = $conn->query($photoSql);
                $photoRow = $photoRes->fetch_assoc();
                $photoPath = !empty($photoRow['photo']) 
                    ? "uploads/control_room/".$photoRow['photo'] 
                    : "img/no-image.png";
        ?>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">

                <!-- Image -->
                
                <div class="card-body d-flex flex-column">

                    <h6 class="mb-1 text-primary">
                        <?php echo $row['ShopName'] ?: 'Unknown Outlet'; ?>
                    </h6>

                    <p class="text-muted mb-2" style="font-size:13px;">
                        <?php echo date('d M Y, h:i A', strtotime($row['CreatedDate'])); ?>
                    </p>

                    <p class="card-text flex-grow-1" style="font-size:14px;">
                        <?php echo strlen($row['Details']) > 90 
                            ? substr($row['Details'],0,90).'...' 
                            : $row['Details']; ?>
                    </p>

                    <a href="view-control-room.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-sm btn-primary mt-auto">
                        View Details
                    </a>
                </div>

            </div>
        </div>

        <?php } } else { ?>

            <div class="col-12 text-center text-muted">
                <p>No control room records found.</p>
            </div>

        <?php } ?>

    </div>
</div>

    </div>
</div>
    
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
</body>
</html>

