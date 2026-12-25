CREATE DATABASE IF NOT EXISTS gatepass_db;
USE gatepass_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_code VARCHAR(50) UNIQUE NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(15),
  department VARCHAR(80),
  year_sem VARCHAR(20),
  role ENUM('student','admin','security') NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  destination VARCHAR(150),
  reason VARCHAR(255),
  leave_date DATE,
  out_time TIME,
  return_time TIME,
  notes TEXT,
  status ENUM('Pending','Approved','Rejected','Exited','Completed') DEFAULT 'Pending',
  reject_reason VARCHAR(255),
  pass_id VARCHAR(30) UNIQUE,
  exit_at DATETIME NULL,
  exit_by INT NULL,
  return_at DATETIME NULL,
  return_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id)
);

-- Demo accounts (password for all = "password123", hashed with PHP's password_hash)
-- We insert these from PHP instead (see seed.php) so the hash matches your PHP version.