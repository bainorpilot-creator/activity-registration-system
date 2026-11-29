Activity Registration Information System

Case study 2 | Bainor Usman Pilot, BSIT 3rd Year, CETC

A community center records activity registrations on paper. This system lets the coordinator look up activities, correct details, and mark a registration as withdrawn while keeping its record.

Details

- Database: `activity_registration_db`
- Table: `registrations`
- Fields: registration_number, participant_name, activity_name, event_period, status
- Rule: All fields are required. Status is either Registered or Withdrawn, checked by a dropdown and again in PHP.

Features

Create, list, view, edit and delete. Changes use POST and PDO prepared statements, and output is escaped. An invalid or missing ID shows "Record not found".

How to run

1. Put the `activity-registration-system` folder in `C:\xampp\htdocs`.
2. Start Apache and MySQL in XAMPP, then import `database.sql` in phpMyAdmin (`http://localhost/phpmyadmin`).
3. Check `config.php` (XAMPP default: user `root`, empty password).
4. Open `http://localhost/activity-registration-system/`

Files

- `index.php`: list of records
- `create.php`, `view.php`, `edit.php`, `delete.php`
- `config.php`: database connection
- `database.sql`: creates the database, table and sample records