<?php
require '../config/db.php';
require_role('student');
$u = $_SESSION['user'];
$stmt = $conn->prepare("SELECT * FROM requests WHERE student_id=? ORDER BY id DESC");
$stmt->bind_param("i", $u['id']);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html><head><title>My Requests</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="dashboard.php">🎓 Gate Pass</a><a href="dashboard.php">Dashboard</a></div>
<div class="wrap">
<div class="card">
<h2>My Requests</h2>
<?php if (!$requests): ?><p>No requests yet.</p><?php else: ?>
<table><tr><th>ID</th><th>Destination</th><th>Reason</th><th>Date</th><th>Teacher</th><th>HOD</th><th>Principal</th><th>Overall</th><th>Pass</th><th></th></tr>
<?php foreach ($requests as $r): ?>
<tr>
<td>#<?= $r['id'] ?></td><td><?= h($r['destination']) ?></td><td><?= h($r['reason']) ?></td><td><?= h($r['leave_date']) ?></td>
<td><span class="bdg <?= $r['teacher_status'] ?>"><?= $r['teacher_status'] ?></span></td>
<td><span class="bdg <?= $r['hod_status'] ?>"><?= $r['hod_status'] ?></span></td>
<td><span class="bdg <?= $r['principal_status'] ?>"><?= $r['principal_status'] ?></span></td>
<td><span class="bdg <?= $r['status'] ?>"><?= $r['status'] ?></span></td>
<td><?= h($r['pass_id'] ?: '—') ?></td>
<td>
<?php if ($r['pass_id']): ?><a class="btn o" href="view_pass.php?id=<?= $r['id'] ?>">View Pass</a>
<?php elseif ($r['status'] === 'Rejected'): ?><span title="<?= h($r['reject_reason']) ?>">Reason: <?= h($r['reject_reason']) ?></span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</div>
</body></html>