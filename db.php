<?php
$conn = mysqli_connect("localhost", "root", "Manish@123", "student_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure the soft-delete column exists for the student table.
$result = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'is_deleted'");
if ($result && mysqli_num_rows($result) === 0) {
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN is_deleted TINYINT(1) NOT NULL DEFAULT 0");
}
?>