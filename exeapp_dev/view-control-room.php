<?php 
session_start();
require_once 'config.php';
require_once 'auth.php';

$PageName = "View Control Room";
$UserId = $_SESSION['User']['id'];

$id = $_GET['id'];

// Get control room main data
$sql = "SELECT cr.*, f.ShopName 
        FROM tbl_control_room cr
        LEFT JOIN tbl_users f ON f.id = cr.FrId
        WHERE cr.id='$id'";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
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

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
<?php include_once 'back-header.php'; ?>
<br><br>
<style>
.gallery-thumb {
    height: 140px;
    overflow: hidden;
    border-radius: 12px;
}

.gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    cursor: pointer;
    transition: transform .3s ease;
}

.gallery-thumb img:hover {
    transform: scale(1.05);
}

/* Modal images */
.modal-img {
    max-height: 90vh;
    width: auto;
    max-width: 100%;
    object-fit: contain;
}

.swiper-button-next,
.swiper-button-prev {
    color: white;
}
</style>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            Control Room Details
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Outlet:</strong><br>
                    <?php echo $row['ShopName']; ?>
                </div>

                <div class="col-md-6">
                    <strong>Created Date:</strong><br>
                    <?php echo date('d M Y h:i A', strtotime($row['CreatedDate'])); ?>
                </div>
            </div>

            <div class="mb-3">
                <strong>Details:</strong>
                <p><?php echo nl2br($row['Details']); ?></p>
            </div>

            <hr>

<h5 class="mb-3">Uploaded Photos</h5>

<?php
$sqlPhotos = "SELECT * FROM tbl_control_room_photos WHERE control_room_id='$id'";
$resPhotos = $conn->query($sqlPhotos);

$images = [];
while($p = $resPhotos->fetch_assoc()){
    $images[] = "../uploads/control_room/".$p['photo'];
}
?>

<?php if(count($images) > 0){ ?>
<div class="row">
    <?php foreach($images as $index => $img){ ?>
        <div class="col-6 mb-3">
            <div class="gallery-thumb" onclick="openGallery(<?php echo $index; ?>)">
                <img src="<?php echo $img; ?>" class="img-fluid rounded">
            </div>
        </div>
    <?php } ?>
</div>
<?php } else { ?>
<p class="text-muted">No photos uploaded.</p>
<?php } ?>



        </div>

        <div class="card-footer text-center">
            <a href="control-room-list.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
  <!-- footer-->
    <!-- Image Preview Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-fullscreen">
    <div class="modal-content bg-dark">

      <div class="modal-body p-0">

        <div class="swiper gallerySwiper">
          <div class="swiper-wrapper">
            <?php foreach($images as $img){ ?>
              <div class="swiper-slide text-center">
                <img src="<?php echo $img; ?>" class="modal-img">
              </div>
            <?php } ?>
          </div>

          <div class="swiper-button-next"></div>
          <div class="swiper-button-prev"></div>
        </div>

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
   <script>
let gallerySwiper;

function openGallery(index){
    $('#galleryModal').modal('show');

    setTimeout(() => {
        if(!gallerySwiper){
            gallerySwiper = new Swiper(".gallerySwiper", {
                initialSlide: index,
                loop: true,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                }
            });
        } else {
            gallerySwiper.slideToLoop(index);
        }
    }, 300);
}
</script>


</body>
</html>
