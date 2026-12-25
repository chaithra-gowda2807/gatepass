<?php
require '../config/db.php';
require_role('student');
$u = $_SESSION['user'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dest = trim($_POST['dest']);
    $reason = trim($_POST['reason']);
    $date = $_POST['date'];
    $out = $_POST['out'];
    $ret = $_POST['ret'];
    $notes = trim($_POST['notes']);

    if (!$dest) $errors[] = "Destination is required.";
    if (!$reason) $errors[] = "Reason is required.";
    if (!$date) $errors[] = "Date is required.";
    if (!$out || !$ret) $errors[] = "Out time and return time are required.";
    if ($out && $ret && $ret <= $out) $errors[] = "Return time must be after out time.";

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO requests (student_id,destination,reason,leave_date,out_time,return_time,notes) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("issssss", $u['id'], $dest, $reason, $date, $out, $ret, $notes);
        $stmt->execute();
        redirect("submitted.php?id=" . $conn->insert_id);
    }
}
?>
<!DOCTYPE html>
<html><head><title>Apply for Pass</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="dashboard.php">🎓 Gate Pass</a><a href="dashboard.php">Dashboard</a></div>
<div class="wrap" style="max-width:600px">
<div class="card">
<h2>Apply for Gate Pass</h2>
<?php foreach ($errors as $e): ?><p class="err"><?= h($e) ?></p><?php endforeach; ?>
<form method="post">
  <label>Student Name</label><input value="<?= h($u['name']) ?>" disabled>
  <label>Destination</label><input name="dest" required>
  <label>Reason for leaving</label><input name="reason" required>
  <label>Date</label><input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
  <label>Out time</label><input type="time" name="out" required>
  <label>Expected return time</label><input type="time" name="ret" required>
  <label>Additional notes</label><textarea name="notes" rows="3"></textarea>
  <p><button class="btn">Submit Request</button> <a class="btn o" href="dashboard.php">Cancel</a></p>
</form>
</div>
</div>
</body></html>