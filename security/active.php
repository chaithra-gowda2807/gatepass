<?php
require '../config/db.php';
require_role('security');

$out = $conn->query("SELECT r.*, s.name FROM requests r JOIN users s ON r.student_id=s.id WHERE r.status='Exited' ORDER BY r.exit_at DESC")->fetch_all(MYSQLI_ASSOC);
$today = date('Y-m-d');
$approved = $conn->query("SELECT r.*, s.name FROM requests r JOIN users s ON r.student_id=s.id WHERE r.status='Approved' AND r.leave_date='$today' ORDER BY r.out_time")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html><head><title>Campus Movement</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="verify.php">🎓 Security</a><a href="verify.php">Verify</a></div>
<div class="wrap">
<div class="card">
<h3>Currently outside campus</h3>
<?php if (!$out): ?><p>Nobody is outside.</p><?php else: ?>
<table><tr><th>Pass ID</th><th>Student</th><th>Exit time</th><th></th></tr>
<?php foreach ($out as $r): ?>
<tr><td><?= h($r['pass_id']) ?></td><td><?= h($r['name']) ?></td><td><?= h($r['exit_at']) ?></td>
<td><a class="btn o" href="verify.php?q=<?= urlencode($r['pass_id']) ?>">Mark Return</a></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
<div class="card">
<h3>Approved for today</h3>
<?php if (!$approved): ?><p>No approved passes today.</p><?php else: ?>
<table><tr><th>Pass ID</th><th>Student</th><th>Window</th><th></th></tr>
<?php foreach ($approved as $r): ?>
<tr><td><?= h($r['pass_id']) ?></td><td><?= h($r['name']) ?></td><td><?= h($r['out_time']) ?>–<?= h($r['return_time']) ?></td>
<td><a class="btn o" href="verify.php?q=<?= urlencode($r['pass_id']) ?>">Mark Exit</a></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</div>
</body></html>