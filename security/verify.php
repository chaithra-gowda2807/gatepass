<?php
require '../config/db.php';
require_role('security');
$u = $_SESSION['user'];
$r = null; $notfound = false; $q = trim($_GET['q'] ?? '');

if ($q) {
    $stmt = $conn->prepare("SELECT r.*, s.name, s.user_code, s.department FROM requests r JOIN users s ON r.student_id=s.id WHERE r.pass_id=?");
    $stmt->bind_param("s", $q);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $notfound = !$r;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    if ($_POST['action'] === 'exit') {
        $stmt = $conn->prepare("UPDATE requests SET status='Exited', exit_at=NOW(), exit_by=? WHERE id=?");
        $stmt->bind_param("ii", $u['id'], $id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'return') {
        $stmt = $conn->prepare("UPDATE requests SET status='Completed', return_at=NOW(), return_by=? WHERE id=?");
        $stmt->bind_param("ii", $u['id'], $id);
        $stmt->execute();
    }
    redirect("verify.php?q=" . urlencode($_POST['pass_id']));
}

$today = date('Y-m-d');
$valid = $r && $r['status'] === 'Approved' && $r['leave_date'] === $today;
$already_out = $r && $r['status'] === 'Exited';
?>
<!DOCTYPE html>
<html><head><title>Verify Pass</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><div class="logo">🎓 Security: <?= h($u['name']) ?></div>
<div><a href="active.php">Outside Campus</a> &nbsp; <a href="../auth/logout.php">Logout</a></div></div>
<div class="wrap" style="max-width:560px">
<div class="card">
<h2>Verify Gate Pass</h2>
<form method="get" style="display:flex;gap:8px">
<input name="q" placeholder="Enter or scan Pass ID (e.g. GP-2026-1234)" value="<?= h($q) ?>">
<button class="btn">Verify</button>
</form>
</div>

<?php if ($notfound): ?>
<div class="card" style="background:#fee2e2"><h2>PASS INVALID</h2><p>No pass found for "<?= h($q) ?>".</p></div>

<?php elseif ($r): ?>
<div class="card" style="background:<?= ($valid || $already_out) ? '#dcfce7' : '#fee2e2' ?>">
<h2><?= ($valid || $already_out) ? 'PASS VERIFIED' : 'PASS INVALID' ?></h2>
<p>
<?php if ($already_out): ?>Already used for exit — student is outside campus.
<?php elseif ($valid): ?>Approved and valid today.
<?php elseif ($r['status'] === 'Completed'): ?>Pass already used and completed.
<?php elseif ($r['status'] === 'Pending'): ?>Not yet approved.
<?php elseif ($r['status'] === 'Rejected'): ?>Request was rejected.
<?php elseif ($r['leave_date'] !== $today): ?>Valid on a different date (<?= h($r['leave_date']) ?>).
<?php endif; ?>
</p>
</div>
<div class="card">
<h3><?= h($r['name']) ?> (<?= h($r['user_code']) ?>) <span class="bdg <?= $r['status'] ?>"><?= $r['status'] ?></span></h3>
<p>Dept: <?= h($r['department']) ?><br>Destination: <b><?= h($r['destination']) ?></b><br>
Valid: <?= h($r['leave_date']) ?>, <?= h($r['out_time']) ?> → <?= h($r['return_time']) ?></p>

<?php if ($valid): ?>
<form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="pass_id" value="<?= h($r['pass_id']) ?>"><input type="hidden" name="action" value="exit">
<button class="btn g">✔ Allow Exit / Mark Exit</button></form>
<?php elseif ($already_out): ?>
<form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="pass_id" value="<?= h($r['pass_id']) ?>"><input type="hidden" name="action" value="return">
<button class="btn">↩ Mark Return</button></form>
<?php endif; ?>
</div>
<?php endif; ?>
</div>
</body></html>