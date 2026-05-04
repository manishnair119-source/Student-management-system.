<?php
include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE students SET is_deleted = 1 WHERE id = $id";

if(mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>