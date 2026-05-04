<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = "UPDATE students SET is_deleted = 0 WHERE id = $id";
    mysqli_query($conn, $sql);
}

header('Location: deleted_students.php');
exit;
?>