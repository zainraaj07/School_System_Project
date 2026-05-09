<?php
include 'db_connect.php';

// Fetch all unique classes
$classes = mysqli_query($conn, "SELECT DISTINCT class FROM students ORDER BY class ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance - Classes</title>
    <link rel="stylesheet" href="student_attendence.css">
</head>
<body>

<div class="navbar">
    <h2>Student Attendance</h2>
</div>

<h2 style="margin-left:30px; margin-top:25px;">Select a Class</h2>

<div class="table-area">
<table>
    <tr>
        <th>Class</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($classes)) { ?>
    <tr>
        <td><?= $row['class'] ?></td>
        <td>
            <a class="badge present" href="attendence_student.php?class=<?= $row['class'] ?>">
                View Students
            </a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>

</body>
</html>
