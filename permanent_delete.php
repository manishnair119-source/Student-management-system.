<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = "DELETE FROM students WHERE id = $id";
    mysqli_query($conn, $sql);
}

header('Location: deleted_students.php');
exit;
?>