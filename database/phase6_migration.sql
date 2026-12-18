-- Phase 6 migration for MariaDB 10.4+. Back up the database first. Run ONCE.
ALTER TABLE users ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER assistant_id;
ALTER TABLE student_assistants ADD COLUMN archived_at DATETIME NULL AFTER status;
ALTER TABLE attendance_records
  ADD COLUMN verification_method ENUM('Legacy','GPS_QR','Admin') NOT NULL DEFAULT 'Legacy' AFTER remarks,
  ADD COLUMN verified_latitude DECIMAL(10,7) NULL AFTER verification_method,
  ADD COLUMN verified_longitude DECIMAL(10,7) NULL AFTER verified_latitude,
  ADD COLUMN recorded_by INT UNSIGNED NULL AFTER verified_longitude,
  ADD COLUMN manual_reason VARCHAR(255) NULL AFTER recorded_by,
  ADD CONSTRAINT fk_attendance_recorded_by FOREIGN KEY (recorded_by) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE;
CREATE TABLE attendance_audit (
 audit_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 attendance_id INT UNSIGNED NOT NULL,
 admin_user_id INT UNSIGNED NOT NULL,
 action_type ENUM('Manual Entry','Correction','Archive','Restore') NOT NULL,
 old_time_in TIME NULL, old_time_out TIME NULL,
 new_time_in TIME NULL, new_time_out TIME NULL,
 reason VARCHAR(255) NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_audit_attendance FOREIGN KEY(attendance_id) REFERENCES attendance_records(attendance_id) ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_audit_admin FOREIGN KEY(admin_user_id) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
 INDEX idx_audit_attendance(attendance_id,created_at)
) ENGINE=InnoDB;
CREATE TABLE workplace_settings (
 setting_id TINYINT UNSIGNED PRIMARY KEY,
 venue_name VARCHAR(180) NOT NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 allowed_radius_m INT UNSIGNED NOT NULL DEFAULT 100,
 qr_secret CHAR(64) NOT NULL,
 updated_by INT UNSIGNED NULL,
 updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_workplace_updated_by FOREIGN KEY(updated_by) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;
INSERT INTO workplace_settings(setting_id,venue_name,qr_secret) VALUES(1,'Western Institute of Technology (RTS Venue)',SHA2(CONCAT(UUID(),RAND(),NOW()),256));
