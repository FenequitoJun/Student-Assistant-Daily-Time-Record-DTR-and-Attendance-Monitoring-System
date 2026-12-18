-- Phase 8: working-hours summaries, auditable attendance voiding, and deletion safeguards.
-- BACK UP the database first. Import this file ONCE in phpMyAdmin.
ALTER TABLE attendance_records
  ADD COLUMN is_void TINYINT(1) NOT NULL DEFAULT 0 AFTER manual_reason,
  ADD COLUMN voided_at DATETIME NULL AFTER is_void,
  ADD COLUMN voided_by INT UNSIGNED NULL AFTER voided_at,
  ADD COLUMN void_reason VARCHAR(255) NULL AFTER voided_by,
  ADD CONSTRAINT fk_attendance_voided_by FOREIGN KEY (voided_by) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD KEY idx_attendance_void_date (is_void, attendance_date);

ALTER TABLE attendance_audit
  MODIFY action_type ENUM('Manual Entry','Correction','Archive','Restore','Deletion') NOT NULL;

-- Keep database-generated timestamps aligned with the PHP Asia/Manila timezone.
