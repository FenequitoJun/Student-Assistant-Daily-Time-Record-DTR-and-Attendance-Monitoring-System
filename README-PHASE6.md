# Phase 6 — Venue Verification, Admin Attendance, and Assistant Account Management

This package is based on the complete project ZIP supplied for Phase 6 and retains the existing Phase 5 pages and workflow. It adds the following:

- Philippine time standardization (`Asia/Manila` in PHP and `+08:00` for the MySQL session).
- One official geofence for **Western Institute of Technology (RTS Venue)**, configured by an administrator while physically at the venue.
- Student self-service clock-in AND clock-out require both GPS inside the configured radius and a current rotating venue QR token.
- QR camera scanning on browsers supporting `BarcodeDetector`; manual entry of the short QR token is a fallback if camera scanning is unsupported.
- Administrator manual attendance entry/correction, with required reason, administrator identity, and a separate audit-history row.
- Administrator-created student assistant accounts with generated temporary passwords and mandatory first-login password setup.
- Archive/restore instead of destructive deletion. Archived users are disabled; schedules and attendance history remain in the database.
- Student assistant search by student number, name, or department, with Active/Archived filters.

## 1. Back up first

1. In phpMyAdmin, select `student_assistant_dtr`.
2. Choose **Export > Quick > SQL** and save a backup.
3. Also copy `C:\xampp\htdocs\student-assistant-dtr\` to a backup folder.

## 2. Apply the database migration once

1. Open phpMyAdmin and select `student_assistant_dtr`.
2. Choose **Import**.
3. Select `database/phase6_migration.sql` from this package.
4. Run the import once and confirm it completes without errors.

Do not import this migration twice. It adds the first-login flag, archive timestamp, verification metadata, attendance audit table, and the single workplace settings row. It does not delete or rewrite existing attendance rows.

Your Phase 5 overtime migration must already have been applied (as it was in the working Phase 5 system). Do not rerun the Phase 5 migration.

## 3. Install the updated project files

1. Extract this ZIP.
2. Merge the included `student-assistant-dtr` folder into `C:\xampp\htdocs\`.
3. Allow the included files to replace matching files in the existing project.
4. Keep your existing private upload folder outside `htdocs` unchanged.
5. Confirm `config/database.php` still has your correct local MySQL credentials. The supplied project uses the XAMPP default `root` with a blank password.
6. Restart Apache in XAMPP.

## 4. Configure RTS Venue GPS location

1. Log in as administrator.
2. Open **Workplace GPS / QR settings** from the admin dashboard.
3. Use a phone or laptop physically at Western Institute of Technology (RTS Venue).
4. Open the page in a browser that permits geolocation and click **Capture current location here**.
5. Use the interactive OpenStreetMap panel: click the map to place the venue marker or drag the marker to fine-tune it. The green circle previews the allowed area. You can also capture the device GPS while standing at RTS Venue.
6. Adjust the radius with the slider or numeric field; the circle updates immediately. Confirm the coordinates and radius, then save. The initial map view is only an approximate Iloilo City view when no location has been saved; it is not an official RTS Venue coordinate.
7. Begin with a 100-meter radius. Test at the actual entrance and work area. Adjust within the allowed 25–500 meter range only after testing GPS accuracy.
8. Keep the QR page open on a display at the venue. It refreshes every minute; the QR token changes every minute.

**Important browser requirement:** browser geolocation is restricted to secure contexts. `http://localhost` works on the same computer, but phones opening the XAMPP site over an ordinary LAN address such as `http://192.168.x.x` may not be allowed to use GPS. For student phones, deploy the site through HTTPS before relying on GPS verification. The interactive map uses Leaflet and OpenStreetMap tiles from public CDNs/services, and the QR generator uses a CDN. The map and QR display therefore need internet access unless those libraries and map tiles are hosted locally. The map preview shows the saved center marker and a circle drawn to scale in meters; it does not itself verify the GPS accuracy of a device.

## 5. Student clock-in / clock-out

- Students must allow precise location access.
- They scan the current QR shown at RTS Venue. On supported browsers, use **Scan QR**; otherwise type the 12-character code printed below the QR.
- The server independently checks the QR token and calculates distance from the saved venue coordinates. It does not trust a browser-only "inside" result.
- The same GPS + QR check is required for clock-out.
- If GPS is unavailable, inaccurate, the phone has no usable connection, or the QR display is unavailable, the student should contact the administrator. The administrator can record attendance manually with a reason.

The rotating QR is a deterrent, not an absolute anti-fraud guarantee. A student could share a live code with someone near the venue, and GPS can be spoofed on modified devices. Supervision and audit review remain important.

## 6. Administrator-created accounts

1. Open **Student assistants / Edit information**.
2. Complete **Add Student Assistant**. No registration form or photo upload is required.
3. The system generates a temporary password and displays it once after creation. Give it privately to the student.
4. The student signs in with the displayed username and temporary password.
5. The student must set and confirm a new password before reaching the dashboard.

The default username is the student number; an optional username can be supplied. Student number, email, and username must be unique.

## 7. Manual attendance and audit trail

In **Attendance Monitoring**, use **Administrator Attendance Entry / Correction** only for legitimate exceptions.

- Select the student and one of their schedules.
- Enter the attendance date and time-in and/or time-out.
- Provide a reason.
- The system marks the record as `Admin`, records the administrator ID, and writes old/new values and the reason to `attendance_audit`.
- New manual records require a time-in. Corrections can update one side of an existing record while preserving the other.
- Potential overtime is recalculated and remains Pending for the existing approval workflow.

## 8. Archive / restore

Use **Archive** for students who graduate, resign, or leave the program. This disables their login and removes them from active lists while preserving schedules and attendance history. Use the Archived filter to restore an account if necessary. Permanent deletion is intentionally not provided because attendance and application records may depend on these records.

## 9. Timezone note

PHP now explicitly uses `Asia/Manila`, and each database connection sets its MySQL session timezone to `+08:00`. The attendance columns are SQL `TIME` values and are stored as Philippine wall-clock times; they are not converted to UTC. Existing records are not shifted by this change. Check the Windows system clock and XAMPP/PHP timezone if future timestamps still look wrong.

## 10. Test checklist

1. Confirm admin dashboard and student login still work.
2. Configure venue coordinates while at RTS Venue.
3. At the venue, scan the live QR and clock in; verify the displayed time matches Philippine local time.
4. Try from outside the radius; the system should reject student self-service attendance.
5. Try an expired QR; the system should reject it.
6. Clock out with a current QR and verify the time.
7. Test admin manual entry and correction; confirm an `attendance_audit` row is created with the reason.
8. Create a new assistant; confirm first login requires password setup.
9. Search the directory by student number, name, and department.
10. Archive an assistant; confirm login is disabled and attendance history remains visible. Restore and confirm the account is active again.
11. Test existing schedule, absence processing, Early Out review, and overtime approval workflows.

## Limitations

- GPS + rotating QR reduces casual remote clock-ins but cannot prove the identity of the person holding the device or prevent all GPS spoofing/code sharing.
- Student phone geolocation requires HTTPS (except localhost on the same device).
- QR generation uses an external CDN; an offline/local QR library would remove that dependency.
- Manual attendance is available to administrators only and is audited; administrators should record a reason every time.
- The app is designed for same-day schedules, as in the existing project; overnight shifts are not added here.
- This package was syntax-checked, but it has not been run against your local XAMPP/MySQL instance. Test on the database backup first.
