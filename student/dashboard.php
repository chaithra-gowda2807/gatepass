<?php
require '../config/db.php';
require_role('student');
$u = $_SESSION['user'];

$stmt = $conn->prepare("SELECT * FROM requests WHERE student_id=? ORDER BY id DESC");
$stmt->bind_param("i", $u['id']);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$count = function($status) use ($requests) {
    return count(array_filter($requests, fn($r) => $r['status'] === $status));
};
?>
<!DOCTYPE html>
<html><head><title>Student Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><div class="logo">🎓 <?= h($u['name']) ?></div>
<div><a href="apply.php">Apply for Pass</a> &nbsp; <a href="my_requests.php">My Requests</a> &nbsp; <a href="profile.php">Profile</a> &nbsp; <a href="../auth/logout.php">Logout</a></div>
</div>
<div class="wrap">
<h2>Welcome, <?= h($u['name']) ?></h2>
<div class="stats">
  <div class="card stat"><b><?= $count('Pending') ?></b><span>Pending</span></div>
  <div class="card stat"><b><?= $count('Approved') + $count('Exited') + $count('Completed') ?></b><span>Approved passes</span></div>
  <div class="card stat"><b><?= $count('Rejected') ?></b><span>Rejected</span></div>
  <div class="card stat"><b><?= count($requests) ?></b><span>Total requests</span></div>
</div>
<p><a class="btn" href="apply.php">+ Apply for Gate Pass</a></p>
<div class="card">
<h3>Recent Requests</h3>
<?php if (!$requests): ?><p>No requests yet.</p><?php else: ?>
<table><tr><th>ID</th><th>Destination</th><th>Date</th><th>Status</th><th>Pass</th></tr>
<?php foreach (array_slice($requests, 0, 5) as $r): ?>
<tr><td>#<?= $r['id'] ?></td><td><?= h($r['destination']) ?></td><td><?= h($r['leave_date']) ?></td>
<td><span class="bdg <?= $r['status'] ?>"><?= $r['status'] ?></span></td>
<td><?= $r['pass_id'] ? "<a href='view_pass.php?id={$r['id']}'>{$r['pass_id']}</a>" : '—' ?></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</div>
</body></html>