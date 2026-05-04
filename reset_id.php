<?php
include 'db.php';

// Reset IDs in the students table. This renumbers all rows sequentially.
$sql = "CREATE TABLE IF NOT EXISTS students_temp LIKE students";
mysqli_query($conn, $sql);

$sql = "TRUNCATE TABLE students_temp";
mysqli_query($conn, $sql);

$sql = "INSERT INTO students_temp (name, roll_no, course, is_deleted)
        SELECT name, roll_no, course, is_deleted FROM students ORDER BY id";
mysqli_query($conn, $sql);

$sql = "TRUNCATE TABLE students";
mysqli_query($conn, $sql);

$sql = "INSERT INTO students (name, roll_no, course, is_deleted)
        SELECT name, roll_no, course, is_deleted FROM students_temp";
mysqli_query($conn, $sql);

$sql = "DROP TABLE students_temp";
mysqli_query($conn, $sql);

$sql = "ALTER TABLE students AUTO_INCREMENT = 1";
mysqli_query($conn, $sql);

header('Location: index.php');
exit;
?>