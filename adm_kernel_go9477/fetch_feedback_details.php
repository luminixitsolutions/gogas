<?php
include 'config.php';
$type = $_GET['type'] ?? 'all';

switch ($type) {
  case 'happy':
    $sql = "SELECT * FROM tbl_customer_feedback WHERE Experience >= 4 ORDER BY id DESC";
    $title = "😊 Happy Customers (Experience ≥ 4)";
    break;
  case 'average':
    $sql = "SELECT * FROM tbl_customer_feedback WHERE Experience != '' ORDER BY Experience DESC";
    $title = "⭐ All Experience Ratings";
    break;
  case 'outlet':
    $sql = "SELECT Outlet, COUNT(*) AS total FROM tbl_customer_feedback WHERE Outlet!='' GROUP BY Outlet ORDER BY total DESC";
    $title = "🏪 Feedback Count by Outlet";
    break;
  default:
    $sql = "SELECT * FROM tbl_customer_feedback ORDER BY id DESC";
    $title = "📋 All Customer Feedback";
}

$res = mysqli_query($conn, $sql);
echo "<h5 class='text-primary fw-bold mb-3'>$title</h5>";

if (mysqli_num_rows($res) == 0) {
  echo "<p class='text-muted'>No records found.</p>";
  exit;
}

if ($type == 'outlet') {
  echo "<table class='table table-striped table-hover'><thead><tr><th>Outlet</th><th>Total Feedbacks</th></tr></thead><tbody>";
  while ($r = mysqli_fetch_assoc($res)) {
    echo "<tr><td>{$r['Outlet']}</td><td>{$r['total']}</td></tr>";
  }
  echo "</tbody></table>";
} else {
  echo "<table class='table table-bordered table-striped align-middle'><thead><tr><th>Name</th><th>Outlet</th><th>Experience</th><th>Date</th><th>Feedback</th></tr></thead><tbody>";
  while ($r = mysqli_fetch_assoc($res)) {
    echo "<tr>
      <td>".htmlspecialchars($r['Name'])."</td>
      <td>".htmlspecialchars($r['Outlet'])."</td>
      <td><span class='badge bg-primary'>{$r['Experience']}</span></td>
      <td>{$r['CreatedDate']}</td>
      <td>".htmlspecialchars($r['Recommendation'])."</td>
    </tr>";
  }
  echo "</tbody></table>";
}
?>
