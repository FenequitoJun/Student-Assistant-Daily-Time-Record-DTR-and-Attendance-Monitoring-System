# Phase 9 – Table Glassmorphism and Border Glow Update

This update builds on the Phase 9 Gradient Waves + Glass Navigation package.

## What's updated
- Table containers now have a more visible frosted-glass surface.
- Every table container gets the blue gradient Border Glow effect when the pointer approaches within approximately 92 pixels.
- The glow follows the pointer position around the nearest table or navigation bar.
- Plain tables that were not previously inside a `.table-wrap` are automatically wrapped so they receive the same appearance.
- The glow is rendered in the table wrapper's border background, avoiding clipping caused by horizontal table scrolling.
- Existing navigation glow and Gradient Waves background remain.
- Touch devices and users who prefer reduced motion do not receive the moving glow.

## Installation
1. Back up your current `student-assistant-dtr` folder.
2. Extract this ZIP.
3. Copy the included `student-assistant-dtr` folder into `C:\xampp\htdocs\`, replacing matching files.
4. Restart Apache in XAMPP if needed.
5. Hard-refresh the browser with `Ctrl + F5`.

No database migration is required. No attendance, schedule, GPS/QR, overtime, report, working-hours, or audit logic was intentionally changed.
