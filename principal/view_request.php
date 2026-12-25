<?php
require '../config/db.php';
require_role('principal');
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'approve') {
        // Principal is the last stage -> fully approved, generate the pass now
        $pass_id = "GP-" . date('Y') . "-" . rand(1000,9999);
        $stmt = $conn->prepare("UPDATE requests SET principal_status='Approved', current_stage='done', status='Approved', pass_id=? WHERE id=? AND current_stage='principal'");
        $stmt->bind_param("si", $pass_id, $id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'reject') {
        $reason = trim($_POST['reason']);
        $stmt = $conn->prepare("UPDATE requests SET principal_status='Rejected', status='Rejected', principal_reason=? WHERE id=? AND current_stage='principal'");
        $stmt->bind_param("si", $reason, $id);
        $stmt->execute();
    }
    redirect("view_request.php?id=$id");
}

$stmt = $conn->prepare("SELECT r.*, s.name, s.user_code, s.department, s.phone FROM requests r JOIN users s ON r.student_id=s.id WHERE r.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) die("Request not found.");
$myTurn = $r['current_stage'] === 'principal';
?>
<!DOCTYPE html>
<html><head><title>Review Request</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="dashboard.php">🎓 Principal</a><a href="dashboard.php">Dashboard</a></div>
<div class="wrap" style="max-width:560px">
<div class="card">
<h2>Request #<?= $r['id'] ?></h2>
<p><b><?= h($r['name']) ?></b> (<?= h($r['user_code']) ?>) — <?= h($r['department']) ?><br>
Phone: <?= h($r['phone']) ?><br>
Destination: <b><?= h($r['destination']) ?></b><br>
Reason: <?= h($r['reason']) ?><br>
Date: <?= h($r['leave_date']) ?>, <?= h($r['out_time']) ?> → <?= h($r['return_time']) ?><br>
Notes: <?= h($r['notes'] ?: '—') ?></p>

<h3>Approval progress</h3>
<p>1. Teacher: <span class="bdg <?= $r['teacher_status'] ?>"><?= $r['teacher_status'] ?></span>
&nbsp; 2. HOD: <span class="bdg <?= $r['hod_status'] ?>"><?= $r['hod_status'] ?></span>
&nbsp; 3. Principal: <span class="bdg <?= $r['principal_status'] ?>"><?= $r['principal_status'] ?></span></p>

<?php if ($myTurn): ?>
<form method="post" style="display:inline"><input type="hidden" name="action" value="approve"><button class="btn g">✔ Final Approve (generates pass)</button></form>
<form method="post" style="margin-top:10px">
<input type="hidden" name="action" value="reject">
<label>Rejection reason (required)</label>
<textarea name="reason" required></textarea>
<button class="btn r">✘ Reject</button>
</form>
<?php elseif ($r['pass_id']): ?>
<p><b>Pass ID:</b> <?= h($r['pass_id']) ?></p>
<?php else: ?>
<p style="color:#64748b">This request is no longer waiting on you.</p>
<?php endif; ?>
</div>
</div>
</body></html>