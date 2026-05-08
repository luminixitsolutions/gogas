<?php
include_once '../config.php';
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Expenses_Report.xls");

$ExpCatId = $_POST['ExpCatId'];
$UserId = $_POST['UserId'];
$FromDate = $_POST['FromDate'];
$ToDate = $_POST['ToDate'];

$sql = "SELECT tei.*, tu.Fname, tu.Lname, tcat.Name AS ExpCatName
FROM tbl_expense_request_items tei
INNER JOIN tbl_expense_request te ON tei.ExpId=te.id
INNER JOIN tbl_users tu ON tu.id = te.UserId
LEFT JOIN tbl_expenses_category tcat ON tcat.id = tei.ExpCatId
WHERE te.AdminStatus=1 ";

if ($ExpCatId != 'all') $sql .= " AND tei.ExpCatId = '$ExpCatId'";
if ($UserId != 'all') $sql .= " AND te.UserId = '$UserId'";
if (!empty($FromDate)) $sql .= " AND tei.ExpenseDate >= '$FromDate'";
if (!empty($ToDate)) $sql .= " AND tei.ExpenseDate <= '$ToDate'";

$sql .= " ORDER BY tei.ExpenseDate DESC";
$res = $conn->query($sql);

echo "<table border='1'>";
echo "<thead>
<tr>
<th>Expense Id</th>
<th>Expense Date</th>
<th>Employee Name</th>
<th>Category</th>
<th>Amount</th>
<th>Payment Mode</th>
<th>Narration</th>
</tr></thead><tbody>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>
    <td>{$row['ExpId']}</td>
    <td>".date('d/m/Y', strtotime($row['ExpenseDate']))."</td>
    <td>{$row['Fname']} {$row['Lname']}</td>
    <td>{$row['ExpCatName']}</td>
    <td>{$row['Amount']}</td>
    <td>{$row['PaymentMode']}</td>
    <td>{$row['Narration']}</td>
    </tr>";
}
echo "</tbody></table>";
?>