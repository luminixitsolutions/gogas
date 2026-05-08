<?php
include_once 'config.php';

$expenseItemId = $_POST['expenseId'] ?? '';
$newCategory   = $_POST['newCategory'] ?? '';

if($expenseItemId == '' || $newCategory == ''){
  echo "Invalid input";
  exit;
}

$sql = "UPDATE tbl_expense_request_items SET ExpCatId = '$newCategory' WHERE id = '$expenseItemId'";

if(mysqli_query($conn, $sql)){
  echo "success";
} else {
  echo "Database error: " . mysqli_error($conn);
}
?>
