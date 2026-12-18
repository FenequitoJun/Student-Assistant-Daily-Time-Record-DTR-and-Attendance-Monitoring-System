-- Phase 5 migration for student_assistant_dtr (MariaDB 10.4+)
-- Back up the database before running. Run once in phpMyAdmin.
ALTER TABLE attendance_records
  ADD COLUMN overtime_minutes INT UNSIGNED NOT NULL DEFAULT 0 AFTER remarks,
  ADD COLUMN overtime_status ENUM('None','Pending','Approved','Rejected') NOT NULL DEFAULT 'None' AFTER overtime_minutes,
  ADD COLUMN overtime_reviewed_by INT(10) UNSIGNED DEFAULT NULL AFTER overtime_status,
  ADD COLUMN overtime_reviewed_at DATETIME DEFAULT NULL AFTER overtime_reviewed_by,
  ADD KEY idx_attendance_overtime_status (overtime_status),
  ADD CONSTRAINT fk_attendance_overtime_reviewer FOREIGN KEY (overtime_reviewed_by) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE;
