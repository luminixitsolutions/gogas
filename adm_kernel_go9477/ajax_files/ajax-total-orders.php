<?php
include_once '../config.php';

$draw   = $_POST['draw'];
$start  = $_POST['start'];
$length = $_POST['length'];

$from = $_POST['FromDate'];
$to   = $_POST['ToDate'];

$filter = "";

/* Filters */
if (!empty($_POST['UserId']) && $_POST['UserId'] != 'all') {
    $filter .= " AND tu.id='" . $_POST['UserId'] . "'";
}
if (!empty($_POST['ZoneId']) && $_POST['ZoneId'] != 'all') {
    $filter .= " AND tu.ZoneId='" . $_POST['ZoneId'] . "'";
}
if (!empty($_POST['SubZoneId']) && $_POST['SubZoneId'] != 'all') {
    $filter .= " AND tu.SubZoneId='" . $_POST['SubZoneId'] . "'";
}

$sql = "
SELECT 
    tu.ShopName,
    z.Name AS ZoneName,
    sz.Name AS SubZoneName,

    SUM(ci.NetAmount) AS Sales,
    SUM(ci.Discount) AS Discount,
    COUNT(ci.Unqid) AS Invoices,

    SUM(CASE WHEN ci.PayType='Cash' THEN ci.NetAmount ELSE 0 END) AS CashSales,
    SUM(CASE WHEN ci.PayType IN ('UPI','Online','Paytm','Phone Pay') THEN ci.NetAmount ELSE 0 END) AS UpiSales,
    SUM(CASE WHEN ci.PayType='Borrowing' THEN ci.NetAmount ELSE 0 END) AS CreditSales,
    SUM(CASE WHEN ci.PayType IN ('Zomato','Swiggy') THEN ci.NetAmount ELSE 0 END) AS ZomatoSales

FROM (
    SELECT FrId, NetAmount, Discount, PayType, Unqid, InvoiceDate
    FROM tbl_customer_invoice
    UNION ALL
    SELECT FrId, NetAmount, Discount, PayType, Unqid, InvoiceDate
    FROM tbl_customer_invoice_2025
) ci

INNER JOIN tbl_users tu ON tu.id = ci.FrId
LEFT JOIN tbl_zone z ON z.id = tu.ZoneId
LEFT JOIN tbl_sub_zone sz ON sz.id = tu.SubZoneId

WHERE ci.InvoiceDate BETWEEN '$from' AND '$to'
$filter

GROUP BY tu.id
ORDER BY Sales DESC
LIMIT $start, $length
";

$data = [];
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        $row['ShopName'],
        $row['ZoneName'],
        $row['SubZoneName'],
        number_format($row['Sales'], 2),
        number_format($row['Discount'], 2),
        $row['Invoices'],
        number_format($row['CashSales'], 2),
        number_format($row['UpiSales'], 2),
        number_format($row['CreditSales'], 2),
        number_format($row['ZomatoSales'], 2)
    ];
}

/* Total Count */
$totalQuery = "
SELECT COUNT(DISTINCT FrId) AS total
FROM tbl_customer_invoice
WHERE InvoiceDate BETWEEN '$from' AND '$to'
";
$total = mysqli_fetch_assoc(mysqli_query($conn, $totalQuery))['total'];

echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => $total,
    "recordsFiltered" => $total,
    "data" => $data
]);
