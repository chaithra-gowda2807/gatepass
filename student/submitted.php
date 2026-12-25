<?php
require '../config/db.php';
require_role('student');
$id = (int)($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html><head><title>Submitted</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="wrap" style="text-align:center;max-width:500px;margin-top:60px">
<div class="card">
<h1>✅ Gate Pass Request Submitted Successfully</h1>
<p>Request #<?= $id ?> is now <span class="bdg Pending">Pending</span> staff approval.</p>
<a class="btn" href="my_requests.php">View My Requests</a>
<a class="btn o" href="dashboard.php">Dashboard</a>
</div>
</div>
</body></html>