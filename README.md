# Student Assistant DTR and Attendance Monitoring System
Phase 1 starter package — XAMPP + PHP + MySQL + Vanilla HTML/CSS/JavaScript.

## Requirements
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- MySQL/MariaDB included with XAMPP
- Visual Studio Code

## Installation
1. Extract `student-assistant-dtr` into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel. Start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select the **Import** tab and import `database/student_assistant_dtr.sql`.
   - The SQL creates the `student_assistant_dtr` database and its seven tables.
5. Open `config/database.php`.
   - Default XAMPP settings are `localhost`, user `root`, blank password, database `student_assistant_dtr`.
   - Change these values if your MySQL setup uses different credentials.
6. Visit `http://localhost/student-assistant-dtr/`.

## What is included in this package
- Seven-table MySQL schema with primary keys, foreign keys, indexes, and constraints.
- PDO database connection.
- Basic connection test homepage.
- Initial CSS.
- Private document-storage path configuration.

## Important design notes
- Student accounts begin as `pending`; they cannot use protected pages until approved.
- The administrator account is provisioned separately; there is no public administrator registration.
- A student applicant may submit another application after rejection. Therefore `users` to `registration_applications` is designed as one-to-many so the application history is preserved.
- When an application is approved, the future approval workflow will create the `student_assistants` row and link it to the user's account.
- `registration_applications.reviewed_by` references `users.user_id`.
- Uploaded identity documents must be stored outside the public web root. The configured default is `C:\xampp\student-assistant-dtr-private\uploads` (adjust if your XAMPP installation is elsewhere). Do not place student IDs or registration forms in a publicly browsable folder.
- The schema is a development foundation. Before real deployment, add CSRF protection, rate limiting, email verification if required, audit logging for all sensitive actions, secure session settings, and a documented retention/deletion policy for uploaded documents.

## Next development milestone
After confirming that the database connection works, the next package/module should implement registration, secure document uploads, application status tracking, and administrator approval/rejection.
