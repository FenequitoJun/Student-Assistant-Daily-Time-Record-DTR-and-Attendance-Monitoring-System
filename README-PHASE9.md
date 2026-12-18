# Phase 9 – Website Design Refresh

## Before installing
1. In phpMyAdmin, export the `student_assistant_dtr` database as a backup.
2. Copy your current `C:\xampp\htdocs\student-assistant-dtr` folder somewhere safe.

## Install
1. Extract this ZIP.
2. Copy the included `student-assistant-dtr` folder into `C:\xampp\htdocs\`.
3. Replace matching files when prompted.
4. Restart Apache in XAMPP and refresh the website. If the old design remains, press Ctrl+F5.

**No database migration is required for Phase 9.** Do not re-import any SQL migration for this design update.

## What changed
- One consistent, clean modern light theme with navy and blue accents.
- Shared navigation for administrators and student assistants.
- Clearer page labels and simpler dashboard shortcut text.
- Cleaner cards, tables, forms, buttons, spacing, and responsive layouts.
- Subtle page fade-in and hover/press transitions.
- Keyboard focus indicators and reduced-motion support.
- Existing PHP workflows, database queries, attendance rules, GPS/QR checks, overtime approval, audit history, reports, and working-hour calculations were left in place.

## Notes
- The design uses the Inter font from Google Fonts when internet access is available; system fonts are used as a fallback.
- The project files were checked for PHP syntax and the ZIP archive was checked for integrity.
- This package was not run against your local XAMPP database or tested in your browser. Please check the main admin and student pages after installing.
