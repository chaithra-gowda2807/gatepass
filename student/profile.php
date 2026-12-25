<?php
require '../config/db.php';
require_role('student');
$u = $_SESSION['user'];
?>
<!DOCTYPE html>
<html><head><title>Profile</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="dashboard.php">🎓 Gate Pass</a><a href="dashboard.php">Dashboard</a></div>
<div class="wrap" style="max-width:460px">
<div class="card">
<h2>Profile</h2>
<p><b>Name:</b> <?= h($u['name']) ?></p>
<p><b>Student ID:</b> <?= h($u['user_code']) ?></p>
<p><b>Email:</b> <?= h($u['email']) ?></p>
<p><b>Phone:</b> <?= h($u['phone']) ?></p>
<p><b>Department:</b> <?= h($u['department']) ?></p>
<p><b>Year/Semester:</b> <?= h($u['year_sem']) ?></p>
</div>
</div>
</body></html>