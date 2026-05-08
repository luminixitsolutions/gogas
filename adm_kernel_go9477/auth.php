<?php
$user_id = $_SESSION['Admin']['id'];
$uid  = $_GET['user_id'] ?? '';

if($_REQUEST['uid'] == ''){
$sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row = getRecord($sql11);
$_SESSION['Admin'] = $row;
}   
else{
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$row = getRecord($sql11);
$_SESSION['Admin'] = $row;
}

if($_REQUEST['uid'] == ''){
$sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row = getRecord($sql11);
$_SESSION['Admin'] = $row;
// HO Employee: refresh allowed state IDs from mapping table
$_SESSION['allowed_states'] = array();
if (!empty($row['ho_emp'])) {
    $q_states = "SELECT state_id FROM tbl_employee_state_access WHERE employee_id='" . (int)$user_id . "'";
    $res_states = $conn->query($q_states);
    if ($res_states) {
        while ($r_st = $res_states->fetch_assoc()) {
            $_SESSION['allowed_states'][] = (int)$r_st['state_id'];
        }
    }
}
}   
else{
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$row = getRecord($sql11);
$_SESSION['Admin'] = $row;
$_SESSION['allowed_states'] = array();
if (!empty($row['ho_emp'])) {
    $uid_int = (int)$uid;
    $q_states = "SELECT state_id FROM tbl_employee_state_access WHERE employee_id='$uid_int'";
    $res_states = $conn->query($q_states);
    if ($res_states) {
        while ($r_st = $res_states->fetch_assoc()) {
            $_SESSION['allowed_states'][] = (int)$r_st['state_id'];
        }
    }
}
}
// if($_SESSION['Admin']['id'] == 404){
//     header('Location:index.php');
// }
/*if(!isset($_SESSION['Admin'])){
  header('Location:index.php');
}*/
?>