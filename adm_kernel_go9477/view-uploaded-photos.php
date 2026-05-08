<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";

// Support ZoneId from URL (e.g. from sidebar zone links)
if (isset($_GET['ZoneId']) && $_GET['ZoneId'] !== '' && $_GET['ZoneId'] !== 'all' && !isset($_POST['Search'])) {
    $_POST['ZoneId'] = $_GET['ZoneId'];
}

// // Zone sync: run only when explicitly requested (e.g. view-employee.php?sync_zones=1) to avoid slow page load
// if (!empty($_GET['sync_zones']) && $_GET['sync_zones'] === '1') {
// $sql = "SELECT UnderFrId,id FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63,3) ";
// $row = getList($sql);
// foreach($row as $result){
//     $UnderFrId = $result['UnderFrId'];
//     if (empty($UnderFrId)) continue;
//     $sql55 = "SELECT ZoneId,SubZoneId FROM tbl_users WHERE id='".$conn->real_escape_string($UnderFrId)."'";
//     $row55 = getRecord($sql55);
//     if (empty($row55)) continue;
//     $ZoneId = $row55['ZoneId'] ?? null;
//     $SubZoneId = $row55['SubZoneId'] ?? null;
//     // Use SQL NULL for null/empty integer columns (avoids #1366 incorrect integer value '')
//     $zoneIdVal = ($ZoneId === null || $ZoneId === '') ? 'NULL' : "'".$conn->real_escape_string($ZoneId)."'";
//     $subZoneIdVal = ($SubZoneId === null || $SubZoneId === '') ? 'NULL' : "'".$conn->real_escape_string($SubZoneId)."'";
//     $sql = "UPDATE tbl_users SET ZoneId=$zoneIdVal, SubZoneId=$subZoneIdVal WHERE id='".$conn->real_escape_string($result['id'])."'";
//     $conn->query($sql);
// }
// }
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> | View Employee Account List</title>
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
                        <h4 class="font-weight-bold py-3 mb-0">Uploaded Photos
                           
                        </h4>

                       <div class="card" style="padding:20px;">

<div style="display:flex; flex-wrap:wrap; gap:15px;">

<?php
$employee_id = $_GET['employee_id'];

 $sql = "SELECT * FROM employee_photo_added_log_new 
        WHERE employee_id='".$conn->real_escape_string($employee_id)."' 
        ORDER BY id DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc())
{

$photos = json_decode($row['photo_paths'], true);

if(!empty($photos))
{
foreach($photos as $img)
{
?>

<a href="../<?php echo $img; ?>" target="_blank">
    <img src="../<?php echo $img; ?>" 
         style="width:150px;height:150px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
</a>

<?php
}
}
}
?>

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
        $('#example').DataTable({
            "scrollX": true,
            dom: 'Bfrtip',
            order: [
                [5, 'asc']
            ],
            buttons: [
                'excelHtml5'
            ]
        });
    });
    </script>
</body>

</html>