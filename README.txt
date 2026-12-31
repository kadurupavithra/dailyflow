DAILYFLOW - PHP + MySQL

1. Extract dailyflow.zip into C:\xampp\htdocs\dailyflow
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Import database.sql (it creates database daily_tracker and starter activities).
5. Open config/db.php and set $port to your MySQL port (3307 or 3306).
6. Visit http://localhost/dailyflow/

Files:
- index.php: today's dashboard, filters, progress, add activity
- edit_activity.php / update_activity.php: edit activity
- toggle_activity.php: mark complete/pending
- delete_activity.php: delete activity
- weekly_report.php: this week's activity completion
- monthly_report.php: monthly completion history
- database.sql: schema and starter tasks

Notes:
- No login is included; this is a local personal tracker.
- Reports record completion history in activity_logs.
- Deleting an activity also deletes its related logs because of the foreign key.
- Current weekly report compares each day against currently active activities.
- For public deployment, add authentication, CSRF/session hardening, and production database credentials.
