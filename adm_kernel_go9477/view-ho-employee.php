<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$sql_chk = "SELECT Options2 FROM tbl_users WHERE id='$user_id'";
$row_chk = getRecord($sql_chk);
$Options = (isset($row_chk['Options2']) && $row_chk['Options2'] !== null && $row_chk['Options2'] !== '') ? explode(',', (string)$row_chk['Options2']) : array();
if (!in_array('174', $Options)) {
    header('Location: dashboard.php');
    exit;
}
$MainPage = "Employee";
$Page = "View-HO-Employee";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> | View HO Employee List</title>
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

                <?php
                if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "delete") {
                    $id = (int)$_REQUEST["id"];
                    $sql11 = "DELETE FROM tbl_users WHERE id = '$id'";
                    $conn->query($sql11);
                    ?>
                    <script type="text/javascript">
                        alert("Deleted Successfully!");
                        window.location.href = "view-ho-employee.php";
                    </script>
                    <?php
                }
                ?>

                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">View HO Employee List
                            <?php if (in_array("173", $Options)) { ?>
                            <span style="float: right;">
                                <a href="add-ho-employee.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Create HO Employee</a>
                            </span>
                            <?php } ?>
                        </h4>

                        <div class="card" style="padding: 10px;">
                            <div class="card-datatable table-responsive">
                                <table id="example" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Employee ID</th>
                                            <th>Employee Name</th>
                                            <th>Contact No</th>
                                            <th>Email</th>
                                            <th>Designation / Roll</th>
                                            <th>Joining Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT tu.*, tut.Name AS RollName FROM tbl_users tu 
                                                LEFT JOIN tbl_user_type tut ON tut.id = tu.Roll 
                                                WHERE tu.ho_emp = 1 AND tu.Roll NOT IN(1,5,55,9,22,23,63,3) AND tu.id NOT IN (2786,2787,2788)";
                                        if (!empty($_SESSION['allowed_states']) && is_array($_SESSION['allowed_states'])) {
                                            $allowed = array_map('intval', $_SESSION['allowed_states']);
                                            $allowed = array_filter($allowed);
                                            if (!empty($allowed)) {
                                                $sql .= " AND tu.StateId IN (" . implode(',', $allowed) . ")";
                                            }
                                        }
                                        $sql .= " ORDER BY tu.CreatedDate DESC";
                                        $res = $conn->query($sql);
                                        if ($res) {
                                            while ($row = $res->fetch_assoc()) {
                                                $joinDate = $row['JoinDate'] ?? '';
                                                $joinDateFormatted = (!empty($joinDate) && $joinDate !== '0000-00-00') ? date("d/m/Y", strtotime($joinDate)) : '-';
                                        ?>
                                        <tr>
                                            <td>
                                                <?php if (in_array("173", $Options)) { ?>
                                                <a href="add-ho-employee.php?id=<?php echo (int)$row['id']; ?>"><i class="lnr lnr-pencil mr-2"></i></a>
                                                <?php } ?>
                                                <?php if (in_array("11", $Options)) { ?>
                                                &nbsp;&nbsp;<a onclick="return confirm('Are you sure you want to delete this HO employee account?');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo (int)$row['id']; ?>&action=delete"><i class="lnr lnr-trash text-danger"></i></a>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['CustomerId'] ?? '-'); ?></td>
                                            <td><a href="customer-profile.php?id=<?php echo (int)$row['id']; ?>" target="_new"><?php echo htmlspecialchars(trim($row['Fname'] . ' ' . $row['Mname'] . ' ' . $row['Lname'])); ?></a></td>
                                            <td><?php echo htmlspecialchars($row['Phone'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['EmailId'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['RollName'] ?? $row['Designation'] ?? '-'); ?></td>
                                            <td><?php echo $joinDateFormatted; ?></td>
                                            <td><?php echo ($row['Status'] == '1') ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>'; ?></td>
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
        </div>
    </div>

    <?php include_once 'footer_script.php'; ?>
</body>
</html>
