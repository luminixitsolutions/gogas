<?php
include_once '../config.php';

$start  = $_POST['start'];
$length = $_POST['length'];
$UserId = $_POST['UserId'] ?? 'all';
$ExpCatId = $_POST['ExpCatId'] ?? 'all';
$FromDate = $_POST['FromDate'] ?? '';
$ToDate = $_POST['ToDate'] ?? '';
$orderColumn = $_POST['order'][0]['column'];
$orderDir    = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

// Map table columns for ordering
$columns = [
    0 => "tei.ExpId",
    1 => "tei.ExpenseDate",
    2 => "tu.CustomerId",
    3 => "tu.Fname",
    4 => "tub.CustomerId",
    5 => "tub.ShopName",
    6 => "tec.Name",
    7 => "tei.Amount"
];

$orderBy = $columns[$orderColumn] ?? "tei.ExpenseDate";

// Base Query
$query = "FROM tbl_expense_request_items tei 
INNER JOIN tbl_expense_request te ON tei.ExpId=te.id 
INNER JOIN tbl_users tu ON tu.id=te.UserId 
LEFT JOIN tbl_expenses_category tec ON tec.id=tei.ExpCatId 
LEFT JOIN tbl_users tub ON tub.id=tei.FrId 
WHERE te.AdminStatus=1";

// Filters
if ($ExpCatId !== "all") $query .= " AND tei.ExpCatId = '$ExpCatId'";
if ($UserId !== "all") $query .= " AND te.UserId = '$UserId'";
if (!empty($FromDate))   $query .= " AND tei.ExpenseDate >= '$FromDate'";
if (!empty($ToDate))     $query .= " AND tei.ExpenseDate <= '$ToDate'";
if (!empty($searchValue)) {
    $query .= " AND (tu.Fname LIKE '%$searchValue%' OR tub.ShopName LIKE '%$searchValue%' OR tei.Amount LIKE '%$searchValue%')";
}

// Total filtered records
$totalFiltered = $conn->query("SELECT COUNT(*) AS total $query")->fetch_assoc()['total'];

// Fetch only visible page
$sql = "SELECT tei.*,tu.Fname,tu.Lname,tub.ShopName,tec.Name AS ExpCatName,tu.CustomerId,tub.CustomerId AS ShopId 
$query ORDER BY $orderBy $orderDir LIMIT $start,$length";
$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = [
        $row['ExpId'],
        date("d/m/Y", strtotime($row['ExpenseDate'])),
        $row['CustomerId'],
        $row['Fname']." ".$row['Lname'],
        $row['ShopId'],
        $row['ShopName'],
        $row['ExpCatName'],
        $row['Amount'],
        $row['PaymentMode'],
        $row['VedPhone'],
        nl2br($row['Narration']),
        $row['Gst'],
        receiptLink($row['Photo']),
        receiptLink($row['Photo2']),
        receiptLink($row['Photo3']),
        receiptLink($row['Photo4'])
    ];
}

function receiptLink($file) {
    if (empty($file) || !file_exists("../../uploads/$file"))
        return '<span style="color:red;">Not Found</span>';
    return '<a href="../uploads/'.$file.'" target="_blank">View</a>';
}

// Total records (without filter)
$totalRecords = $conn->query("SELECT COUNT(*) AS total FROM tbl_expense_request_items")->fetch_assoc()['total'];

echo json_encode([
    "draw" => intval($_POST['draw']),
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);

?>