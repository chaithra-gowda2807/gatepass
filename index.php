<?php require 'config/db.php'; ?>
<!DOCTYPE html>
<html><head><link rel="manifest" href="manifest.json"><title>College Gate Pass</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="nav"><div class="logo">🎓 College Gate Pass</div></div>
<div class="wrap">
<h1>College Gate Pass Management System</h1>
<p>From entry to exit — a safe and simple process. Click your role below to log in.</p>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-top:24px">

  <div class="card" style="text-align:center">
    <h3>🎓 Student</h3>
    <p style="font-size:13px;color:#64748b">Apply for a gate pass</p>
    <a class="btn" style="width:100%" href="auth/login.php?role=student">Login</a>
    <p style="margin-top:8px"><a href="auth/register.php" style="font-size:13px">New? Register</a></p>
  </div>

  <div class="card" style="text-align:center">
    <h3>🧑‍🏫 Teacher</h3>
    <p style="font-size:13px;color:#64748b">First-level approval</p>
    <a class="btn" style="width:100%;background:#7c3aed" href="auth/login.php?role=teacher">Login</a>
  </div>

  <div class="card" style="text-align:center">
    <h3>🏫 HOD</h3>
    <p style="font-size:13px;color:#64748b">Second-level approval</p>
    <a class="btn" style="width:100%;background:#7c3aed" href="auth/login.php?role=hod">Login</a>
  </div>

  <div class="card" style="text-align:center">
    <h3>🎓 Principal</h3>
    <p style="font-size:13px;color:#64748b">Final approval & pass</p>
    <a class="btn" style="width:100%;background:#7c3aed" href="auth/login.php?role=principal">Login</a>
  </div>

  <div class="card" style="text-align:center">
    <h3>🛡 Security</h3>
    <p style="font-size:13px;color:#64748b">Verify pass at gate</p>
    <a class="btn g" style="width:100%" href="auth/login.php?role=security">Login</a>
  </div>

</div>
</div>
</body></html>