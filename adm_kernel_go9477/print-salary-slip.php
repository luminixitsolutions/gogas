<?php
include 'config.php';
$id = intval($_GET['id'] ?? 0);

$sql = "SELECT * FROM tbl_salary_slip WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$abscentday = $row['AbsentDays'];
$presentday = $row['PresentDays'];
$weekoffday = $row['WeekOff'];
$leaveday = $row['Leaves'];

if(!$row){
  die("Invalid salary slip ID");
}

$UserId = $row['UserId'];
$sql2 = "SELECT MainBrEmp FROM tbl_users WHERE id='$UserId'";
$row2 = getRecord($sql2);
$MainBrEmp = intval($row2['MainBrEmp']);

// Company Info
$company_name = "Maha Chai Private Limited";
$company_address = "Plot No. 01, Khamla, Nagpur, Maharashtra - 440022";
$company_gst = "GSTIN: 27AANCM5897K1ZH";
$company_logo = "logo5.png"; // 🔹 Update with actual logo path

$month = intval($row['Month']);
$year = intval($row['Year']);
$userId = intval($row['UserId']); 

$start_date = date("$year-$month-01");
$end_date = date("Y-m-t", strtotime($start_date));
$total_days = date('t', strtotime($start_date));

$att_sql = "SELECT * FROM tbl_attendance 
            WHERE UserId='$userId' 
            AND CreatedDate BETWEEN '$start_date' AND '$end_date'
            ORDER BY CreatedDate, Type";
$att_result = mysqli_query($conn, $att_sql);

$attendance = [];
while($att = mysqli_fetch_assoc($att_result)){
    $date = $att['CreatedDate'];
    if(!isset($attendance[$date])) $attendance[$date] = [];
    $attendance[$date][$att['Type']] = $att['CreatedTime'];
}

// Initialize counters
$present_days = 0;
$absent_days = 0;
$week_off = 0;

// Prepare attendance display & count logic
$attendance_display = [];
for ($day = 1; $day <= $total_days; $day++) {
    $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $dayName = date('D', strtotime($date));

    $inTime  = isset($attendance[$date][1]) ? date('h:i A', strtotime($attendance[$date][1])) : '';
    $outTime = isset($attendance[$date][2]) ? date('h:i A', strtotime($attendance[$date][2])) : '';

    // --- Main Branch Employees ---
    if ($MainBrEmp == 1) {
        if ($dayName == 'Sun') {
            if ($inTime && $outTime) {
                $attendance_display[$date] = "In: $inTime<br>Out: $outTime";
                $present_days++;
            } else {
                $attendance_display[$date] = "Weekly Off";
                $week_off++;
            }
        } else {
            if ($inTime && $outTime) {
                $attendance_display[$date] = "In: $inTime<br>Out: $outTime";
                $present_days++;
            } else {
                $attendance_display[$date] = "A";
                $absent_days++;
            }
        }
    } 
    // --- Other Employees ---
    else {
        if ($inTime && $outTime) {
            $attendance_display[$date] = "In: $inTime<br>Out: $outTime";
            $present_days++;
        } else {
            $attendance_display[$date] = "A";
            $absent_days++;
        }
    }
}

// Total Days
$total_days_in_month = $total_days;

// Leaves (optional if you have separate leave records)
$total_leaves = isset($row['Leaves']) ? $row['Leaves'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Salary Slip - <?php echo htmlspecialchars($row['EmpName']); ?></title>
  <style>
  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #fff;
    margin: 0;
    padding: 0;
  }

  .slip-container {
    max-width: 900px;
    margin: 0 auto;
    background: #fff;
    padding: 30px 40px;
    position: relative;
  }

  /* Header */
  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #007b8f;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }

  .header-left {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .header-left img {
    width: 70px;
    height: 70px;
    object-fit: contain;
  }

  .company-info h2 {
    margin: 0;
    font-size: 22px;
    color: #007b8f;
    font-weight: 700;
  }

  .company-info p {
    margin: 3px 0;
    font-size: 13px;
    color: #333;
  }

  /* Info Section */
  .info-row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }

  .employee-info {
    width: 55%;
  }

  .employee-info p {
    margin: 4px 0;
    font-size: 14px;
  }

  .attendance-summary {
    width: 40%;
    border: 1px solid #007b8f;
    border-radius: 4px;
    font-size: 14px;
    background: #f9fcfc;
  }

  .attendance-summary table {
    width: 100%;
    border-collapse: collapse;
  }

  .attendance-summary th,
  .attendance-summary td {
    border: 1px solid #007b8f;
    padding: 6px 10px;
    text-align: right;
    font-size: 13px;
  }

  .attendance-summary th {
    background: #e2f5f7;
    text-align: left;
    font-weight: bold;
    color: #007b8f;
  }

  /* Salary Table */
  table.salary-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }

  .salary-table th,
  .salary-table td {
    border: 1px solid #ccc;
    padding: 8px 12px;
    font-size: 14px;
  }

  .salary-table th {
    background: #e2f5f7;
    color: #007b8f;
    font-weight: bold;
  }

  .salary-table .section-title {
    background: #007b8f;
    color: #fff;
    font-weight: bold;
  }

  .salary-table .right {
    text-align: right;
  }

  /* Calendar Styles */
  .calendar-container {
    margin-top: 30px;
    page-break-before: always;
  }

  .calendar {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
  }

  .calendar th {
    background: #007b8f;
    color: #fff;
    padding: 8px;
  }

  .calendar td {
    border: 1px solid #ccc;
    width: 14.2%;
    vertical-align: top;
    height: 90px;
    padding: 6px;
    font-size: 13px;
  }

  .date-cell {
    background: #f9fcfc;
    border-radius: 6px;
    padding: 6px;
    color: #333;
    line-height: 1.4em;
  }

  .date-cell small {
    font-weight: bold;
    color: #007b8f;
  }

  .date-cell.working { background: #e2f5f7; color: #007b8f; }
  .date-cell.off { background: #ffe6e6; }
  .date-cell.absent { background: #f8d7da; color: #721c24; }

  /* Footer on all pages */
  @page {
    size: A4;
    margin: 15mm;
    @bottom-center {
      content: element(footer);
    }
  }

  .footer-note {
    position: running(footer);
    font-size: 12px;
    color: #555;
    border-top: 1px dashed #ccc;
    text-align: center;
    padding-top: 5px;
    margin-top: 10px;
  }

  /* Print Optimization */
  @media print {
    html, body {
      background: #fff !important;
      margin: 0 !important;
      padding: 0 !important;
      overflow: visible !important;
      -webkit-print-color-adjust: exact !important;
      color-adjust: exact !important;
    }

    * {
      box-shadow: none !important;
      text-shadow: none !important;
      filter: none !important;
      transition: none !important;
      animation: none !important;
    }

    .slip-container {
      border: none !important;
      box-shadow: none !important;
      margin: 0 !important;
      padding: 15mm !important;
    }

    table, tr, td, th {
      page-break-inside: avoid !important;
      border-collapse: collapse !important;
    }

    .calendar-container {
      page-break-before: always !important;
    }

    .footer-note {
      border-top: none !important;
      font-size: 11px !important;
      color: #666 !important;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
    }

    .print-button {
      display: none !important;
    }
  }

  .print-button {
    margin-top: 20px;
    text-align: right;
  }

  .print-button button {
    background: #007b8f;
    color: #fff;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
  }

  .print-button button:hover {
    background: #005f6b;
  }
</style>

</head>
<body>

<div class="slip-container">
  <!-- Header -->
  <div class="header">
    <div class="header-left">
      <img src="<?php echo $company_logo; ?>" alt="Logo">
      <div class="company-info">
        <h2><?php echo $company_name; ?></h2>
        <p><?php echo $company_address; ?></p>
        <p><?php echo $company_gst; ?></p>
      </div>
    </div>
    <div class="text-center">
      <h3 style="color:#007b8f;margin:0;">Salary Slip</h3>
      <p style="margin:0;font-size:13px;"><?php echo date('F Y', strtotime($start_date)); ?></p>
    </div>
  </div>

  <!-- Employee Info -->
  <div class="info-row">
    <div class="employee-info">
      <p><strong>Employee Name:</strong> <?php echo htmlspecialchars(strtoupper(strtolower($row['EmpName']))); ?></p>
      <p><strong>Employee ID:</strong> <?php echo htmlspecialchars($row['EmpId']); ?></p>
      <p><strong>Designation:</strong> <?php echo htmlspecialchars($row['Designation']); ?></p>
      <p><strong>Department:</strong> <?php echo htmlspecialchars($row['Department']); ?></p>
      <p><strong>Joining Date:</strong> <?php echo date('d-M-Y', strtotime($row['JoinDate'])); ?></p>
      <?php if(!empty($row['PFNo'])){ ?>
    <p><strong>UAN No:</strong> <?php echo $row['PFNo']; ?></p>
<?php } ?>

<?php if(!empty($row['ESICNo'])){ ?>
    <p><strong>ESIC No:</strong> <?php echo $row['ESICNo']; ?></p>
<?php } ?>

    </div>

   <!-- ✅ Attendance Summary Display -->
<div class="attendance-summary">
  <table>
    <tr><th colspan="2">Attendance Summary</th></tr>
    <tr><td>Total Days</td><td><?php echo $total_days_in_month; ?></td></tr>
    <tr><td>Present Days</td><td><?php echo $presentday; ?></td></tr>
    <tr><td>Absent Days</td><td><?php echo $abscentday; ?></td></tr>
    <tr><td>Total Leaves</td><td><?php echo $leaveday; ?></td></tr>
    <tr><td>Total Week Off</td><td><?php echo $weekoffday; ?></td></tr>
  </table>
</div>
  </div>

  <!-- Salary -->
  <table class="salary-table">
    <thead>
      <tr><th colspan="2">Earnings</th><th colspan="2">Deductions</th></tr>
    </thead>
    <?php
// --- Earnings ---
$basicSalary = floatval($row['BasicSalary']);
$hra = floatval($row['Hra']);
$da = floatval($row['Da']);
$conveyance = floatval($row['Conveyance']);
$Arrears = floatval($row['Arrears']);
$otherEarnings = isset($row['OtherEarnings']) ? floatval($row['OtherEarnings']) : 0; // optional

// --- Deductions ---
$pt = floatval($row['PT']);
$pf = floatval($row['PF']);
$esic = floatval($row['Esic']);
$tds = floatval($row['TDS']);
$advance = floatval($row['AdvanceSalary']);
$otherDeduction = floatval($row['OtherDeduction']);

// --- Calculations ---
$totalEarnings = $basicSalary + $hra + $da + $conveyance + $otherEarnings + $Arrears;
$totalDeductions = $pt + $pf + $esic + $tds + $advance + $otherDeduction;
$netPay = $totalEarnings - $totalDeductions;
?>

<tbody>
  <tr>
    <td>Basic Salary</td><td class="right">₹<?php echo number_format($basicSalary,2); ?></td>
    <td>Professional Tax</td><td class="right">₹<?php echo number_format($pt,2); ?></td>
  </tr>

  <tr>
    <td>HRA</td><td class="right">₹<?php echo number_format($hra,2); ?></td>
    <td>PF</td><td class="right">₹<?php echo number_format($pf,2); ?></td>
  </tr>

  <tr>
    <td>DA</td><td class="right">₹<?php echo number_format($da,2); ?></td>
    <td>ESIC</td><td class="right">₹<?php echo number_format($esic,2); ?></td>
  </tr>

  <tr>
    <td>Conveyance</td><td class="right">₹<?php echo number_format($conveyance,2); ?></td>
    <td>TDS</td><td class="right">₹<?php echo number_format($tds,2); ?></td>
  </tr>

  <tr>
    <td>Salary Arrears</td><td class="right">₹<?php echo number_format($Arrears,2); ?></td>
    <td>Advance Deduction</td><td class="right">₹<?php echo number_format($advance,2); ?></td>
  </tr>

  <tr>
    <td></td><td></td>
    <td>Other Deductions</td><td class="right">₹<?php echo number_format($otherDeduction,2); ?></td>
  </tr>

  <tr class="section-title">
    <td><strong>Total Earnings</strong></td>
    <td class="right"><strong>₹<?php echo number_format($totalEarnings,2); ?></strong></td>
    <td><strong>Total Deductions</strong></td>
    <td class="right"><strong>₹<?php echo number_format($totalDeductions,2); ?></strong></td>
  </tr>

  <tr class="section-title">
    <td colspan="2"><strong>Net Pay</strong></td>
    <td colspan="2" class="right"><strong>₹<?php echo number_format($netPay,2); ?></strong></td>
  </tr>
</tbody>

  </table>

  <!-- Attendance Calendar -->
<!--<div class="calendar-container">
    <h3 style="text-align:center;color:#007b8f;">
        Attendance Calendar - <?php echo date('F Y', strtotime($start_date)); ?>
    </h3>

    <table class="calendar">
        <thead>
            <tr>
                <th>Mon</th><th>Tue</th><th>Wed</th>
                <th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $first_day = date('N', strtotime($start_date));
            $total_days = date('t', strtotime($start_date));
            $day = 1;

            echo "<tr>";
            for($i=1; $i<$first_day; $i++) echo "<td></td>";

            for($i=$first_day; $i<=7; $i++){
                $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);
                $day_name = date('D', strtotime($date_str));
                $display = isset($attendance_display[$date_str]) 
                    ? $attendance_display[$date_str] 
                    : (($MainBrEmp == 1 && $day_name=='Sun') ? 'Weekly Off' : 'A');
                $class = (strpos($display,'In:')!==false && strpos($display,'Out:')!==false) 
                    ? 'working' 
                    : ($display=='Weekly Off' ? 'off' : 'absent');
                echo "<td><div class='date-cell $class'><small>".date('d M',strtotime($date_str))."</small><br>$display</div></td>";
                $day++;
            }
            echo "</tr>";

            while($day <= $total_days){
                echo "<tr>";
                for($i=1; $i<=7; $i++){
                    if($day > $total_days){
                        echo "<td></td>";
                    } else {
                        $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);
                        $day_name = date('D', strtotime($date_str));
                        $display = isset($attendance_display[$date_str]) 
                            ? $attendance_display[$date_str] 
                            : (($MainBrEmp == 1 && $day_name=='Sun') ? 'Weekly Off' : 'A');
                        $class = (strpos($display,'In:')!==false && strpos($display,'Out:')!==false) 
                            ? 'working' 
                            : ($display=='Weekly Off' ? 'off' : 'absent');
                        echo "<td><div class='date-cell $class'><small>".date('d M',strtotime($date_str))."</small><br>$display</div></td>";
                        $day++;
                    }
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>-->

  <!-- Footer -->
 <div class="footer-note">
  This is a computer-generated salary slip and does not require any physical signature.
</div>


  <div class="print-button">
    <button onclick="window.print()">🖨️ Print</button>
  </div>
</div>

</body>
</html>

