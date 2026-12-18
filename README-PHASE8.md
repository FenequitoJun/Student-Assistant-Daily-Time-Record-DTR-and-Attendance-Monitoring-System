# Phase 8 – Working Hours, Data Management, Philippine Time

## Backup first
1. In phpMyAdmin, select `student_assistant_dtr` and choose Export.
2. Copy your current `C:\xampp\htdocs\student-assistant-dtr` folder somewhere safe.

## Install
1. Extract this ZIP.
2. Copy/merge the included `student-assistant-dtr` folder into `C:\xampp\htdocs\`.
3. Replace matching files when prompted.
4. In phpMyAdmin, select the `student_assistant_dtr` database.
5. Open the SQL tab and import `database/phase8_migration.sql` exactly once.
6. Restart Apache and MySQL in XAMPP, then sign in again.

Do NOT re-import Phase 2, 5, or 6 migrations. Phase 8 has its own migration and must be imported once only.

## Features
- Admin Working Hours page: daily, weekly, monthly, yearly totals; all assistants or one assistant.
- Student My Working Hours page: the signed-in student sees only their own totals.
- Actual worked duration is calculated from complete time-in/time-out pairs. Incomplete records do not count.
- Approved overtime is displayed separately to avoid double counting.
- Admin attendance deletion is a reversible-in-data soft removal: record is excluded from active reports, but the row and audit trail remain in the database.
- Student assistant permanent deletion is allowed only when no attendance or registration-application history depends on the account. Otherwise archive the account.
- Schedule permanent deletion remains available when no attendance records exist. Schedules with history must be deactivated to preserve historical records.
- PHP timezone is `Asia/Manila`; MySQL session timezone is `+08:00`. Existing TIME and DATE values are not shifted.

## Important
- Do not manually add or subtract eight hours from existing attendance values.
- The project has been syntax-checked, but you must test it against your own XAMPP database and browser.
- Working-hour totals include only rows with both time-in and time-out and with time-out not earlier than time-in. They represent elapsed recorded duration, not payroll-approved paid hours.
