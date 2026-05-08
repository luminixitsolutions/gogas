<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'config.php';

$term = isset($_GET['term']) ? trim($conn->real_escape_string($_GET['term'])) : '';
$FrId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

$out = [];
if (strlen($term) >= 1 && $FrId > 0) {
    $sql = "SELECT id, ProductName
            FROM tbl_cust_products_2025
            WHERE Status = 1 AND CreatedBy = '" . $conn->real_escape_string($FrId) . "'
            AND ProdType2 != 2 AND checkstatus = 1
            AND ProductName LIKE '%$term%'
            ORDER BY ProductName
            LIMIT 20";
    $res = $conn->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $out[] = [
                'label' => $r['ProductName'],
                'value' => $r['ProductName'],
                'id'    => (int)$r['id']
            ];
        }
    }
}
echo json_encode($out);
