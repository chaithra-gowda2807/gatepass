<?php
require '../config/db.php';
require_role('principal');
$u = $_SESSION['user'];

$pending = $conn->query("SELECT r.*, s.name, s.user_code, s.department FROM requests r JOIN users s ON r.student_id=s.id WHERE r.current_stage='principal' ORDER BY r.id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html><head><title>Principal Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><div class="logo">🎓 Principal: <?= h($u['name']) ?></div><div><a href="../auth/logout.php">Logout</a></div></div>
<div class="wrap">
<h2>Requests awaiting final approval</h2>
<div class="card">
<?php if (!$pending): ?><p>No requests waiting for you right now.</p><?php else: ?>
<table><tr><th>ID</th><th>Student</th><th>Dept</th><th>Destination</th><th>Date</th><th>Actions</th></tr>
<?php foreach ($pending as $r): ?>
<tr><td>#<?= $r['id'] ?></td><td><?= h($r['name']) ?> (<?= h($r['user_code']) ?>)</td><td><?= h($r['department']) ?></td><td><?= h($r['destination']) ?></td><td><?= h($r['leave_date']) ?></td>
<td><a class="btn o" href="view_request.php?id=<?= $r['id'] ?>">Review</a></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</div>
</body></html>