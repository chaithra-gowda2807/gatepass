<?php
require '../config/db.php';
$role = $_GET['role'] ?? 'student';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id']);
    $pw = $_POST['pw'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE (user_code = ? OR email = ?) AND role = ?");
    $stmt->bind_param("sss", $id, $id, $role);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($pw, $user['password'])) {
        // Never store the password hash in the session
        unset($user['password']);
        $_SESSION['user'] = $user;
        $landing = $role === 'security' ? 'verify.php' : 'dashboard.php';
        redirect("/gatepass/$role/$landing");
    } else {
        $error = "Invalid ID or password for this role.";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Login</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="nav"><a class="logo" href="../index.php">🎓 College Gate Pass</a><a href="../index.php">Home</a></div>
<div class="auth"><div class="card">
<h2><?= ucfirst(h($role)) ?> Login</h2>
<?php if ($error): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<form method="post">
  <input type="hidden" name="role" value="<?= h($role) ?>">
  <label>ID or Email</label>
  <input name="id" required>
  <label>Password</label>
  <input name="pw" type="password" required>
  <p><button class="btn" style="width:100%">Login</button></p>
</form>
<p style="font-size:13px;color:#64748b">Demo password for all accounts: <b>password123</b></p>
<?php if ($role === 'student'): ?><p>New here? <a href="register.php">Register</a></p><?php endif; ?>
</div></div>
</body></html>