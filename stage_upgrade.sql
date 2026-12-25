USE gatepass_db;

-- Step A: temporarily allow both old and new roles so existing data doesn't break
ALTER TABLE users MODIFY role ENUM('student','admin','teacher','hod','principal','security') NOT NULL;

-- Step B: turn your existing admin demo account into the Principal account
UPDATE users SET role='principal' WHERE role='admin';

-- Step C: now remove the old 'admin' role permanently
ALTER TABLE users MODIFY role ENUM('student','teacher','hod','principal','security') NOT NULL;

-- Step D: add the 3-stage approval tracking to each request
ALTER TABLE requests
  ADD COLUMN current_stage ENUM('teacher','hod','principal','done') DEFAULT 'teacher',
  ADD COLUMN teacher_status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  ADD COLUMN teacher_reason VARCHAR(255) NULL,
  ADD COLUMN hod_status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  ADD COLUMN hod_reason VARCHAR(255) NULL,
  ADD COLUMN principal_status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  ADD COLUMN principal_reason VARCHAR(255) NULL;