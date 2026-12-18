# Phase 2: Registration and administrator verification

Copy/merge these files into `C:\xampp\htdocs\student-assistant-dtr\`.
Keep the Phase 1 `config/database.php` and imported database. In phpMyAdmin, select `student_assistant_dtr`, open **Import**, and import `database/phase2_migration.sql` before using the new pages. This adds the account-status and file-size columns required by Phase 2.

1. Start Apache and MySQL in XAMPP.
2. Visit `http://localhost/student-assistant-dtr/admin/setup.php` and create the first admin (minimum 12-character password).
3. Student registration: `/register.php`.
4. Student login/application status: `/login.php`.
5. Admin login: `/admin/login.php`.

The default private upload folder is `C:\xampp\student-assistant-dtr-private\uploads`, outside `htdocs`. Change it in `config/app.php` if needed and ensure Apache can write there.

Applicants can log in to see their status, but pending/rejected accounts cannot access attendance pages. Approval creates the student_assistants profile and activates the account. Rejected applicants cannot reapply in this phase.

Use test documents only during development. Before real use, get school authorization, use HTTPS, and define a document retention/deletion policy.
