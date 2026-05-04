<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        body { font-family: Arial; margin: 40px; background:#f4f4f4; }
        .container { background:white; padding:20px; border-radius:8px; max-width:800px; margin:auto; }
        input { padding:8px; margin:5px; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#333; color:white; }
        .btn { padding:8px 12px; }
        a { color:red; text-decoration:none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Management System</h2>
    <p>
        <a href="deleted_students.php">View Deleted Students</a> |
        <a href="reset_id.php" onclick="return confirm('Restart student IDs from 1? This will renumber all existing students.')">Restart IDs</a>
    </p>

    <form action="insert.php" method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="text" name="roll_no" placeholder="Roll No" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="submit" value="Add Student" class="btn">
    </form>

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
        $result = mysqli_query($conn, "SELECT * FROM students WHERE is_deleted = 0");
        $serial = 1;
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$serial}</td>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['roll_no']}</td>
                    <td>{$row['course']}</td>
                    <td><a href='delete.php?id={$row['id']}'>Delete</a></td>
                  </tr>";
            $serial++;
        }
        ?>
    </table>
</div>
</body>
</html>
