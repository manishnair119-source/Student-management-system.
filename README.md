# Student Management System (PHP + MySQL)

## Overview
This is a simple student management web app built with PHP and MySQL. It supports adding student records, soft-deleting students, viewing deleted entries, recovering deleted students, permanently deleting records, and resetting student IDs.

## Features
- Add new students with name, roll number, and course
- View active students in a table
- Soft delete students (hide them without removing from the database)
- View deleted students in a separate list
- Recover deleted students back to the active list
- Permanently delete student records from the database
- Restart student IDs and renumber existing records

## Files
- `index.php` – main page: add students and view active records
- `insert.php` – inserts new students into the database
- `delete.php` – soft deletes a student by setting `is_deleted = 1`
- `deleted_students.php` – lists soft deleted students with recover and permanent delete actions
- `recover.php` – restores a deleted student by setting `is_deleted = 0`
- `permanent_delete.php` – removes a student record permanently
- `reset_id.php` – resets the auto-increment IDs and renumbers students
- `db.php` – database connection and schema helper
- `database.sql` – SQL schema to create the `students` table

## Setup Instructions
1. Install a local PHP and MySQL environment such as XAMPP or WAMP.
2. Place the `student-management-system` folder in your web server's document root.
3. Start Apache and MySQL services.
4. Import `database.sql` into MySQL using phpMyAdmin or MySQL CLI.
5. Open the app in your browser at `http://localhost/student-management-system` or `http://localhost:8000` if using PHP built-in server.

## How it Works
- The app uses a `students` table with columns: `id`, `name`, `roll_no`, `course`, and `is_deleted`.
- Active students have `is_deleted = 0`.
- Deleted students have `is_deleted = 1`, allowing recovery later.
- `reset_id.php` rebuilds the table rows so IDs restart from 1 while preserving data.

## Notes
- This project is meant for learning PHP CRUD and basic soft-delete behavior.
- Do not use this code in production without adding security checks and input validation.
