<?php
require '../config/db.php';
require_role('student');
$u = $_SESSION['user'];
$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM requests WHERE id=? AND student_id=?");
$stmt->bind_param("ii", $id, $u['id']);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r || !$r['pass_id']) { die("Pass not found."); }
?>
<!DOCTYPE html>
<html><head><title>Gate Pass</title><link rel="stylesheet" href="../assets/style.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script></head>
<body>
<div class="wrap" style="max-width:460px">
<div class="pass">
  <div class="h"><small>YOUR COLLEGE NAME</small><h2>COLLEGE GATE PASS</h2></div>
  <div class="bd">
    <dt>STUDENT</dt><dd><?= h($u['name']) ?> (<?= h($u['user_code']) ?>)</dd>
    <dt>DEPARTMENT</dt><dd><?= h($u['department']) ?></dd>
    <dt>DESTINATION</dt><dd><?= h($r['destination']) ?></dd>
    <dt>REASON</dt><dd><?= h($r['reason']) ?></dd>
    <dt>DATE</dt><dd><?= h($r['leave_date']) ?></dd>
    <dt>OUT / RETURN</dt><dd><?= h($r['out_time']) ?> → <?= h($r['return_time']) ?></dd>
    <dt>PASS ID</dt><dd><?= h($r['pass_id']) ?></dd>
    <div id="qr" style="margin-top:12px"></div>
  </div>
  <div class="stamp">✔ <?= strtoupper($r['status']) ?></div>
</div>
<p style="text-align:center;margin-top:14px">
  <button class="btn" onclick="window.print()">🖨 Print Pass</button>
  <a class="btn o" href="dashboard.php">Back to Dashboard</a>
</p>
</div>
<script>new QRCode(document.getElementById("qr"), { text: "<?= h($r['pass_id']) ?>", width: 110, height: 110 });</script>
</body></html>