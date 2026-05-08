<?php
session_start();
include '../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ==== Input Data ====
    $id = intval($_POST['id'] ?? 0);
    $UserId = $_POST['UserId'] ?? '';
    $EmpId = $_POST['EmpId'] ?? '';
    $EmpName = $_POST['EmpName'] ?? '';
    $MobileNo = $_POST['MobileNo'] ?? '';
    $Department = $_POST['Department'] ?? '';
    $Designation = $_POST['Designation'] ?? '';
    $JoinDate = $_POST['JoinDate'] ?? '';
    $Month = $_POST['month'] ?? '';
    $Year = $_POST['year'] ?? '';
    $TotalDays = $_POST['TotalDays'] ?? 0;
    $PresentDays = $_POST['PresentDays'] ?? 0;
    $AbsentDays = $_POST['AbsentDays'] ?? 0;
    $Leaves = $_POST['Leaves'] ?? 0;
    $WeekOff = $_POST['WeekOff'] ?? 0;

    $GrossSalary = $_POST['GrossSalary'] ?? 0;
    $BasicSalary = $_POST['BasicSalary'] ?? 0;
    $Hra = $_POST['Hra'] ?? 0;
    $Da = $_POST['Da'] ?? 0;
    $Conveyance = $_POST['Conveyance'] ?? 0;

    $PT = $_POST['PT'] ?? 0;
    $PF = $_POST['PF'] ?? 0;
    $Esic = $_POST['Esic'] ?? 0;
    $TDS = $_POST['TDS'] ?? 0;
    $AdvanceSalary = $_POST['AdvanceSalary'] ?? 0;
    $OtherDeduction = $_POST['OtherDeduction'] ?? 0;
    $Arrears = $_POST['Arrears'] ?? 0;
    $NetSalary = $_POST['NetSalary'] ?? 0;

    $PFNo = $_POST['PFNo'] ?? '';
    $ESICNo = $_POST['ESICNo'] ?? '';
    $CreatedBy = $_SESSION['Admin']['id'] ?? 0;

    // ==== Sanitize all input ====
    foreach ($_POST as $key => $value) {
        $_POST[$key] = mysqli_real_escape_string($conn, trim($value));
    }

    // ==== Step 1: Check for duplicate for same employee, month, year ====
    $check_sql = "SELECT id FROM tbl_salary_slip 
                  WHERE UserId='$UserId' AND Month='$Month' AND Year='$Year'";

    // If editing, ignore current record in duplicate check
    if ($id > 0) {
        $check_sql .= " AND id!='$id'";
    }

    $check_result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($check_result) > 0) {
        $existing = mysqli_fetch_assoc($check_result);
        echo json_encode([
            "status" => "exists",
            "message" => "A salary slip already exists for this employee in this month.",
            "existing_id" => $existing['id']
        ]);
        exit;
    }

    // ==== Step 2: Update if ID > 0 ====
    if ($id > 0) {
        $update_sql = "UPDATE tbl_salary_slip SET 
            EmpId='$EmpId',
            EmpName='$EmpName',
            MobileNo='$MobileNo',
            Department='$Department',
            Designation='$Designation',
            JoinDate='$JoinDate',
            Month='$Month',
            Year='$Year',
            TotalDays='$TotalDays',
            PresentDays='$PresentDays',
            AbsentDays='$AbsentDays',
            Leaves='$Leaves',
            WeekOff='$WeekOff',
            GrossSalary='$GrossSalary',
            BasicSalary='$BasicSalary',
            Hra='$Hra',
            Da='$Da',
            Conveyance='$Conveyance',
            PT='$PT',
            PF='$PF',
            Esic='$Esic',
            TDS='$TDS',
            AdvanceSalary='$AdvanceSalary',
            OtherDeduction='$OtherDeduction',
            NetSalary='$NetSalary',
            PFNo='$PFNo',
            ESICNo='$ESICNo',
            Arrears='$Arrears'
        WHERE id='$id'";

        if (mysqli_query($conn, $update_sql)) {
            echo json_encode([
                "status" => "success",
                "message" => "Salary slip updated successfully.",
                "insert_id" => $id
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => mysqli_error($conn)
            ]);
        }
        exit;
    }

    // ==== Step 3: Insert new record ====
    $insert_sql = "INSERT INTO tbl_salary_slip 
        (UserId, EmpId, EmpName, MobileNo, Department, Designation, JoinDate, Month, Year, 
         TotalDays, PresentDays, AbsentDays, Leaves, WeekOff, GrossSalary, BasicSalary, Hra, Da, Conveyance, 
         PT, PF, Esic, TDS, AdvanceSalary, OtherDeduction, NetSalary, PFNo, ESICNo, CreatedBy,Arrears)
        VALUES 
        ('$UserId', '$EmpId', '$EmpName', '$MobileNo', '$Department', '$Designation', '$JoinDate', '$Month', '$Year',
         '$TotalDays', '$PresentDays', '$AbsentDays', '$Leaves', '$WeekOff', '$GrossSalary', '$BasicSalary', '$Hra', '$Da', '$Conveyance',
         '$PT', '$PF', '$Esic', '$TDS', '$AdvanceSalary', '$OtherDeduction', '$NetSalary', '$PFNo', '$ESICNo', '$CreatedBy','$Arrears')";

    if (mysqli_query($conn, $insert_sql)) {
        $insert_id = mysqli_insert_id($conn);
        echo json_encode([
            "status" => "success",
            "message" => "Salary slip created successfully.",
            "insert_id" => $insert_id
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => mysqli_error($conn)
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
}



?>
