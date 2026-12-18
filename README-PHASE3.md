# Phase 3 — Dashboards and role-based access

## Compatibility check
Prepared against the uploaded `student_assistant_dtr.sql` structure (MariaDB 10.4 / PHP 8.2). This phase does not require a database migration and does not add or rename columns.

## Install
1. Back up your current project folder.
2. Extract this ZIP.
3. Copy/merge its `admin`, `student`, and `assets` folders into:
   `C:\xampp\htdocs\student-assistant-dtr\`
4. Replace the existing root `login.php` with the included `login.php`.
5. Keep your existing `config/database.php`, `config/app.php`, and `includes/bootstrap.php`.
6. Start Apache and MySQL.

Open:
- Login: `http://localhost/student-assistant-dtr/login.php`
- Admin dashboard: `http://localhost/student-assistant-dtr/admin/dashboard.php`
- Student dashboard: `http://localhost/student-assistant-dtr/student/dashboard.php`

Use the admin account created in Phase 2 and the approved test student account.

## What this phase contains
- Login redirects based on role and account status.
- Student dashboard with profile, today's schedule, and recent attendance.
- Admin dashboard with totals and pending applications.
- Admin student assistant directory.
- Admin schedule list (read-only in this phase).
- Shared responsive styling.

## Important
This is a local development build. Before real deployment, use HTTPS, secure session cookies, CSRF protection on all state-changing forms, rate limiting / login throttling, backups, and a documented privacy/retention policy for uploaded school documents. Phase 4 will implement schedule CRUD and attendance clock-in/out workflows.
