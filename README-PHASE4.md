# Phase 4 — Schedule Management and Attendance Monitoring

Built for the exported schema `student_assistant_dtr.sql` (MariaDB 10.4 / PHP 8.2).
**No SQL migration is required.** The pages use the existing `schedules` and `attendance_records` tables and their current columns/indexes.

## Install
1. Back up `C:\xampp\htdocs\student-assistant-dtr\`.
2. Extract this ZIP and merge the `admin`, `student`, and `assets` folders into that project.
3. Keep your existing `config/database.php`, `config/app.php`, `includes/bootstrap.php`, Phase 1–3 files, and root login/logout files.
4. Start Apache and MySQL in XAMPP.
5. Log in as administrator and open `admin/schedules.php`.

## Pages
- Admin schedule management: `/admin/schedules.php`
- Admin attendance monitoring: `/admin/attendance.php`
- Student clock in/out and attendance history: `/student/attendance.php`
- Student dashboard: `/student/dashboard.php` (Phase 3 page remains)

## Phase 4 behavior
- Admin can create schedules, edit schedule times/grace periods, and activate/deactivate schedules.
- Deactivation is used instead of deletion so historical attendance foreign keys remain valid.
- Students can clock in once for each assigned schedule per date and clock out once.
- The status is `Present` when clock-in is at or before scheduled start + grace period; otherwise `Late`.
- Admin can generate missing `Absent` records for a selected date. The operation is idempotent because the existing unique key `(assistant_id, schedule_id, attendance_date)` prevents duplicate rows.
- The same admin action marks past-day records with a time-in but no time-out as `Incomplete`.
- Students can see only their own attendance; admins can see all attendance and filter by date.

## Important operating notes
- Set PHP's timezone to `Asia/Manila` in `php.ini` (`date.timezone=Asia/Manila`) and restart Apache. The pages also set the timezone locally.
- Absence generation is an administrator action. Run it after the workday has ended, not in the morning.
- For reliable attendance, students should use the system clock on a trusted campus device/network. This version uses the server's current time and does not yet implement geofencing, biometric verification, or device attestation.
- The app uses the existing shared helpers from `includes/bootstrap.php`: `getPDO()`, `require_admin()`, `require_login()`, `page_start()`, `page_end()`, `e()`, `csrf_token()`, `verify_csrf()`, `log_action()`, and `APP_BASE_URL`.
- No database structure is changed by this package.
