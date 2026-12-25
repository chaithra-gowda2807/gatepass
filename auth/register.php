<?php
require '../config/db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $sid = trim($_POST['sid']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dept = trim($_POST['dept']);
    $year = trim($_POST['year']);
    $pw = $_POST['pw'];
    $pw2 = $_POST['pw2'];

    if (!$name) $errors[] = "Full name is required.";
    if (!$sid) $errors[] = "Student ID is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
    if (!preg_match('/^\d{10}$/', $phone)) $errors[] = "Phone must be 10 digits.";
    if (strlen($pw) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($pw !== $pw2) $errors[] = "Passwords do not match.";

    if (!$errors) {
        $check = $conn->prepare("SELECT id FROM users WHERE user_code=? OR email=?");
        $check->bind_param("ss", $sid, $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = "Student ID or email already registered.";
        } else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (user_code,name,email,phone,department,year_sem,role,password) VALUES (?,?,?,?,?,?,'student',?)");
            $stmt->bind_param("sssssss", $sid, $name, $email, $phone, $dept, $year, $hash);
            $stmt->execute();
            redirect("login.php?role=student&registered=1");
        }
    }
}
?>
<!DOCTYPE html>
<html><head><title>Register</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="../index.php">🎓 College Gate Pass</a><a href="login.php?role=student">Login</a></div>
<div class="auth" style="max-width:520px"><div class="card">
<h2>Student Registration</h2>
<?php foreach ($errors as $e): ?><p class="err"><?= h($e) ?></p><?php endforeach; ?>
<form method="post">
  <label>Full Name</label><input name="name" value="<?= h($_POST['name'] ?? '') ?>" required>
  <label>Student ID / Roll Number</label><input name="sid" value="<?= h($_POST['sid'] ?? '') ?>" required>
  <label>Email</label><input name="email" type="email" value="<?= h($_POST['email'] ?? '') ?>" required>
  <label>Phone Number</label><input name="phone" value="<?= h($_POST['phone'] ?? '') ?>" required>
  <label>Department</label><input name="dept" value="<?= h($_POST['dept'] ?? '') ?>" required>
  <label>Year / Semester</label><input name="year" value="<?= h($_POST['year'] ?? '') ?>" required>
  <label>Password</label><input name="pw" type="password" required>
  <label>Confirm Password</label><input name="pw2" type="password" required>
  <p><button class="btn" style="width:100%">Create Account</button></p>
</form>
</div></div>
</body></html>