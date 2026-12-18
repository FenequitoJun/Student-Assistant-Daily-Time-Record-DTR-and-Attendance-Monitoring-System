USE student_assistant_dtr;

-- Phase 1 schema upgrade required by Phase 2.
ALTER TABLE users
    ADD COLUMN account_status ENUM('pending','approved','rejected','disabled')
    NOT NULL DEFAULT 'pending' AFTER role;

UPDATE users SET account_status='approved' WHERE role='admin';
UPDATE users SET account_status='approved' WHERE role='student_assistant' AND assistant_id IS NOT NULL;

ALTER TABLE application_documents
    ADD COLUMN file_size INT UNSIGNED NOT NULL DEFAULT 0 AFTER mime_type;
