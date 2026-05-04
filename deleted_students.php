<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM students WHERE is_deleted = 1");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Deleted Students</title>
    <style>
        body { font-family: Arial; margin: 40px; background:#f4f4f4; }
        .container { background:white; padding:20px; border-radius:8px; max-width:800px; margin:auto; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#333; color:white; }
        a { text-decoration:none; color:#333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Deleted Students</h2>
    <p><a href="index.php">Back to Active Students</a></p>
    <table>
        <tr>
            <th>No.</th>
            <th>ID</th>
            <th>Name</th>
            <th>Roll No</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0) {
            $serial = 1;
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$serial}</td>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['roll_no']}</td>
                        <td>{$row['course']}</td>
                        <td>
                            <a href='recover.php?id={$row['id']}'>Recover</a> |
                            <a href='permanent_delete.php?id={$row['id']}' onclick='return confirm(\'Delete permanently?\')'>Delete Permanently</a>
                        </td>
                      </tr>";
                $serial++;
            }
        } else {
            echo "<tr><td colspan='6'>No deleted students found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>