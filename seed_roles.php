<?php
// Run this ONCE at http://localhost/gatepass/seed_roles.php then delete it.
require 'config/db.php';
$pw = password_hash("12345678", PASSWORD_DEFAULT);

$new = [
    ['TCH001', 'Prof. Anil Rao', 'teacher@college.edu', '9876522222', 'teacher'],
    ['HOD001', 'Dr. Sunita Rao', 'hod@college.edu', '9876533333', 'hod'],
];

$stmt = $conn->prepare("INSERT IGNORE INTO users (user_code,name,email,phone,role,password) VALUES (?,?,?,?,?,?)");
foreach ($new as $u) {
    $stmt->bind_param("ssssss", $u[0], $u[1], $u[2], $u[3], $u[4], $pw);
    $stmt->execute();
}
echo "Teacher & HOD accounts created!<br>Teacher: teacher@college.edu | HOD: hod@college.edu | Principal: admin@college.edu<br>Password for all: 12345678<br><b>Now delete seed_roles.php.</b>";