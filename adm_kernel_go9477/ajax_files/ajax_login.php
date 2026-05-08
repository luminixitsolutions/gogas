<?php
// Server-side session data retention (must be >= cookie lifetime for "stay signed in")
ini_set('session.gc_maxlifetime', (string)(8 * 60 * 60));
session_start();
include_once '../config.php';

define('CONTINUE_LOGIN_SECONDS', 8 * 60 * 60); // 8 hours

/**
 * Apply session cookie + gc after successful login (OTP verified).
 */
function adm_apply_session_after_login($continueLogin)
{
    $params = session_get_cookie_params();
    $secure = !empty($params['secure']) || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    if ($continueLogin) {
        ini_set('session.gc_maxlifetime', (string) CONTINUE_LOGIN_SECONDS);
        setcookie(
            session_name(),
            session_id(),
            time() + CONTINUE_LOGIN_SECONDS,
            $params['path'] ?: '/',
            $params['domain'] ?? '',
            $secure,
            !empty($params['httponly'])
        );
    } else {
        ini_set('session.gc_maxlifetime', '7200'); // 2h idle if not continuing
        setcookie(
            session_name(),
            session_id(),
            0,
            $params['path'] ?: '/',
            $params['domain'] ?? '',
            $secure,
            !empty($params['httponly'])
        );
    }
}

if ($_POST['action'] == 'Login') {
    $phoneRaw = trim($_POST['Phone'] ?? $_POST['Username'] ?? '');
    $phoneEsc = $conn->real_escape_string($phoneRaw);

    $query_user = "SELECT * FROM tbl_users 
                   WHERE Phone = '$phoneEsc'
                   AND Roll NOT IN(5,55) 
                   AND Status=1
                   LIMIT 1";
    $result_user = $conn->query($query_user);

    if (!$result_user || mysqli_num_rows($result_user) == 0) {
        echo json_encode(array('Status' => 0, 'Message' => 'Invalid phone number'));
    } else {
        $row = $result_user->fetch_assoc();
        $Phone = $row['Phone'];
        $otp = rand(1000, 9999);
        $_SESSION['otp'] = $otp;

        $smstxt = "Please enter " . $otp . " OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
        $dltentityid = "1501701120000037351";
        $dlttempid = "1707169838793992439";

        include '../../incsmsapi.php';

        echo json_encode(array(
            'Status' => 1,
            'Message' => 'OTP sent',
            'Roll' => $row['Roll'],
            'Phone' => $Phone,
            'Uid' => $row['id'],
        ));
    }
}


if ($_POST['action'] == 'VerifyOtp') {
    $Phone = addslashes(trim($_POST['Phone']));
    $Uid = addslashes(trim($_POST['Uid']));
    $YourOtp = addslashes(trim($_POST['YourOtp']));
    $GetOtp = addslashes(trim($_POST['GetOtp']));

    $MasterOtp = "071193"; // Define your master OTP here

    if ($YourOtp == $GetOtp || $YourOtp == $MasterOtp) {
        $query = "SELECT * FROM tbl_users WHERE id = '$Uid' AND Status=1";
        $rncnt = getRow($query);

        if ($rncnt > 0) {
            $row = getRecord($query);

            $continueLogin = !isset($_POST['ContinueLogin']) || $_POST['ContinueLogin'] === '' || $_POST['ContinueLogin'] === '1';

            session_regenerate_id(true);

            // Store login data in session
            $_SESSION['Admin'] = $row;
            $_SESSION['Roll'] = $row['Roll'];
            $_SESSION['uid'] = $row['id'];
            $_SESSION['login_time'] = time(); // track login time
            $_SESSION['continue_login'] = $continueLogin ? 1 : 0;

            unset($_SESSION['otp']);

            adm_apply_session_after_login($continueLogin);

            echo json_encode(array(
                'Status' => 1,
                'Username' => $Phone,
                'uid' => $row['id']
            ));
        }
    } else {
        echo json_encode(array('Status' => 0));
    }
}


if($_POST['action'] == 'LoginDev'){
$username = trim($_POST['Username']);
$password = $_POST['Password'];
$Roll = $_POST['Roll'];
$query = "SELECT * FROM tbl_users WHERE (Phone = '$username' OR EmailId='$username') AND Password = '$password' AND Roll NOT IN(5,55) AND Status=1";
    $result = $conn->query($query);
     $rncnt = mysqli_num_rows($result);
    $row = $result->fetch_assoc();
    if($rncnt > 0){
        //$_SESSION['Admin'] = $row;
        //$_SESSION['Roll'] = $row['Roll'];
        $Phone = $row['Phone'];
        $otp = rand(1000,9999);
        $_SESSION['otp'] = $otp;
        echo json_encode(array('Status'=>1,'Roll'=>$row['Roll'],'Phone'=>$Phone,'Uid'=>$row['id']));
    }
    else{
        unset($_SESSION['Admin']);
        unset($_SESSION['Roll']);
        echo json_encode(array('Status'=>0));
    } 
}
?>