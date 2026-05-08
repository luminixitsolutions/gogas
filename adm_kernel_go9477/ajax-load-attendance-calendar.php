<?php
include 'config.php';

$userId = $_POST['userId'];
$month  = $_POST['month'];
$year   = $_POST['year'];

$days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<table class="table table-bordered text-center">
<tr>
    <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th>
    <th>Thu</th><th>Fri</th><th>Sat</th>
</tr>

<tr>
<?php
$firstDay = date('w', strtotime("$year-$month-01"));

for($i=0;$i<$firstDay;$i++){
    echo "<td></td>";
}

for($day=1;$day<=$days;$day++){
    $date = "$year-$month-".str_pad($day,2,'0',STR_PAD_LEFT);

    $att = getRow("SELECT id FROM tbl_attendance 
                   WHERE UserId='$userId' 
                   AND CreatedDate='$date' 
                   AND Type=1");

    if(($day + $firstDay - 1) % 7 == 0){
        echo "</tr><tr>";
    }

    if($att > 0){
        echo "<td style='background:#28a745;color:#fff'><b>$day</b><br>Present</td>";
    }else{
        echo "<td style='cursor:pointer;background:#f8f9fa' 
              onclick=\"markAttendance('$userId','$date')\">
              $day<br>Absent</td>";
    }
}
?>
</tr>
</table>

<script>
function markAttendance(userId,date){
    if(confirm('Mark Present for '+date+'?')){
        $.post('ajax-mark-attendance.php',
        {userId:userId,date:date},
        function(){
            loadCalendar();
        });
    }
}
</script>
