# Phase 5 — Attendance Accuracy, Overtime, and Schedule Improvements

Prepared as a merge/update package for the existing Student Assistant DTR project using the supplied `student_assistant_dtr.sql` schema (MariaDB 10.4 / PHP 8.2). Existing registration, login, private document uploads, and shared database/bootstrap configuration are not replaced.

## IMPORTANT: database migration first

1. Back up the `student_assistant_dtr` database in phpMyAdmin (Export > Quick > SQL).
2. In phpMyAdmin, select `student_assistant_dtr` > Import.
3. Import `database/phase5_migration.sql` **once**. It adds overtime minutes, overtime approval status, reviewer, and review timestamp to `attendance_records`.
4. Do not run this migration a second time; the columns and index already exist after the first successful run.

The existing seven tables and their primary/foreign keys are retained. No schedule or attendance history is deleted by this migration.

## Install files

1. Back up `C:\xampp\htdocs\student-assistant-dtr\`.
2. Extract this ZIP and merge its `admin`, `student`, and `assets` folders into that project, allowing the Phase 5 versions to replace the matching Phase 4 pages.
3. Copy the included `database` folder into the project root (or keep it for reference after running the migration).
4. Keep the existing `config/database.php`, `config/app.php`, `includes/bootstrap.php`, root login/logout, registration, application review, and private upload folders unchanged.
5. Confirm PHP timezone is `Asia/Manila` in `php.ini`, then restart Apache.

## Phase 5 features

### Attendance status repair
- Clock-in status is Present when time-in is at or before scheduled start + grace period; otherwise Late.
- Admin's **Refresh Attendance / Generate Absences** recalculates existing recorded time-ins against each schedule and grace period.
- Absent rows are generated only after that individual shift's scheduled end time has passed. The operation is safe to repeat and does not duplicate existing rows.
- A clock-in without clock-out becomes Incomplete only after its scheduled shift end has passed.
- Early In and Early Out are separate indicators and do not overwrite Present/Late/Absent status.

### Overtime and early departure
- Clock-out later than the scheduled end records potential overtime minutes and sets the request to Pending.
- Administrator approves or rejects Pending overtime in Attendance Monitoring.
- Only Approved overtime is official/approved overtime. Rejected and Pending amounts remain visible for traceability.
- Clock-out before scheduled end displays Early Out for administrator review; it does not automatically penalize the student or alter the attendance status.
- Original `time_in` and `time_out` values are retained. No automatic edits overwrite clock timestamps.

### Schedules and student dashboard
- Admin can create, edit, activate/deactivate schedules.
- Permanent Delete is available only when no attendance records reference that schedule. Otherwise, deactivate it to preserve history.
- Student dashboard shows assigned future work dates/days for the next 15 days, attendance counts for the last 30 days, and recent attendance.
- Student attendance page shows Early In, Early Out, and overtime review status.

### Student profile editing
- Admin can edit student number, first/last name, email, department, and contact number from Student Assistants.
- Username, password, uploaded verification documents, and login status are not changed by this form.
- Changes are recorded in `account_logs`.

## Pages
- `/admin/dashboard.php`
- `/admin/assistants.php`
- `/admin/schedules.php`
- `/admin/attendance.php`
- `/student/dashboard.php`
- `/student/attendance.php`

## Test checklist

1. Create an 8:00 AM–5:00 PM schedule with a 15-minute grace period.
2. Clock in at 8:10 AM: expected Present.
3. Clock in at 8:16 AM on a separate test date: expected Late.
4. Clock in before 8:00 AM: expected Early In indicator; attendance status remains Present if within grace.
5. Clock out at 4:30 PM: expected Early Out indicator; no overtime request.
6. Clock out at 6:00 PM: expected 60 potential overtime minutes with Pending status.
7. Approve or reject the overtime request in admin Attendance Monitoring.
8. After a scheduled shift ends with no clock-in, process that date: expected Absent.
9. After a shift ends with time-in but no time-out, process that date: expected Incomplete.
10. Try deleting a schedule with attendance history: deletion must be blocked. A schedule with no history may be deleted.
11. Confirm future schedule dates/days and attendance summary appear on the student dashboard.
12. Edit a student's profile and confirm the directory displays the updated information.

## Notes / boundaries

- The server's clock is the source of time. This build does not implement GPS, geofencing, biometrics, QR verification, or device attestation.
- The current schedule model supports same-day shifts only, not overnight shifts.
- Absence and incomplete processing remains an administrator action. Process the date after the relevant shifts have ended; the page prevents marking a shift absent before its scheduled end.
- Overtime approval is a recordkeeping workflow, not payroll calculation. Your institution's rules determine whether approved overtime is compensable.
- The code was syntax-checked with PHP CLI but cannot be executed against your local XAMPP database from this environment. Test on a database backup first.
