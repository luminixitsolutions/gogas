<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'config.php';

$term = isset($_GET['term']) ? trim($conn->real_escape_string($_GET['term'])) : '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;

$out = [];
if (strlen($term) >= 1) {
    $sql = "SELECT id, Fname, Phone, Address FROM tbl_users WHERE Roll=3 AND Fname LIKE '%$term%' ORDER BY Fname LIMIT 20";
    if ($id !== null) {
        $stmt = $conn->prepare("SELECT id, Fname, Phone, Address FROM tbl_users WHERE Roll=3 AND id=? AND Fname LIKE '%$term%' ORDER BY Fname LIMIT 20");
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result();
        } else {
            $res = $conn->query($sql);
        }
    } else {
        $res = $conn->query($sql);
    }
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $out[] = [
                'label'       => $r['Fname'],
                'value'       => $r['Fname'],
                'id'          => (int)$r['id'],
                'vendor_name' => $r['Fname'],
                'contact_no'  => $r['Phone'] ?? '',
                'address'     => $r['Address'] ?? ''
            ];
        }
    }
}
echo json_encode($out);
