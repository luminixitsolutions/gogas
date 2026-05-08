<?php
require_once "../config.php";

$ExpId = $_POST["ExpId"] ?? 0;

if (!$ExpId) {
    echo "Invalid Expense Id";
    exit;
}

// Get all child expenses
$sql = "SELECT * FROM tbl_emp_expense_prod_items WHERE ExpId='$ExpId' ORDER BY id ASC";
$rows = getList($sql);

if (!$rows) {
    echo "<p>No expense items found.</p>";
    exit;
}

foreach ($rows as $item):

    // PHOTO paths
    $photo1 = !empty($item['Photo']) ? "../uploads/".$item['Photo'] : "";
    $photo2 = !empty($item['Photo2']) ? "../uploads/".$item['Photo2'] : "";
    $photo3 = !empty($item['Photo3']) ? "../uploads/".$item['Photo3'] : "";

?>
<div class="item-card">

    <div class="item-header">
        ₹<?= number_format($item['Amount'],2) ?> 
        &nbsp; | &nbsp; <?= $item['PaymentMode'] ?>
        &nbsp; | &nbsp; <?= date("d M Y", strtotime($item['ExpenseDate'])) ?>
    </div>

    <div class="item-line"><b>Vendor Mobile:</b> <?= $item['VedPhone'] ?></div>
    <div class="item-line"><b>GST:</b> <?= $item['Gst'] ?></div>

    <?php if ($photo1): ?>
        <img src="<?= $photo1 ?>" class="item-photo">
    <?php endif; ?>

    <?php if ($photo2): ?>
        <img src="<?= $photo2 ?>" class="item-photo">
    <?php endif; ?>

    <?php if ($photo3): ?>
        <img src="<?= $photo3 ?>" class="item-photo">
    <?php endif; ?>

</div>
<?php endforeach; ?>
