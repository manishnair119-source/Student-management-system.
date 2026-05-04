<?php
include 'db.php';
$name = $_POST['name'];
$roll_no = $_POST['roll_no'];
$course = $_POST['course'];

$sql = "INSERT INTO students (name, roll_no, course) VALUES ('$name', '$roll_no', '$course')";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
