<?php
include 'db_connect.php';
$result = mysqli_query($conn, "SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Courses</title>
<!-- Link to CSS file -->
<link rel="stylesheet" href="Course.css">
</head>
<body>
<div class="navbar">
    <div class="left">
        <h2>School Management</h2>
    </div>
    <div class="right">
        <a href="adminhome.php" class="logout">Back</a>
    </div>
</div>

<div class="main-content">
    <a href="add_course.php" class="add-btn">Add New Course</a>
    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Actions</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['subject_name'] ?></td>
                <td>
                    <a class="edit-btn" href="edit_course.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="delete-btn" href="delete_course.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
