<?php
include 'db_connect.php';

$class = isset($_GET['class']) ? $_GET['class'] : null;

if($class){
    $class_name = "Class " . $class;
    $result = mysqli_query($conn, "SELECT * FROM students WHERE class='$class_name'");
} else {
    $result = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student List</title>
<link rel="stylesheet" href="Students.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="left">
        <h2>School Management</h2>
    </div>
    <a href="adminhome.php" class="logout">Back</a>
</div>

<div class="main-content">

<h2>Select Class</h2>

<!-- 🔥 DROPDOWN -->
<form method="GET" action="" class="class-form">
    <select name="class" required>
        <option value="">-- Select Class --</option>
        <?php for($i=1; $i<=10; $i++) { ?>
            <option value="<?= $i ?>" <?= ($class == $i) ? 'selected' : '' ?>>
                Class <?= $i ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit" class="filter-btn">Show Students</button>
</form>

<?php if($class) { ?>

    <div class="top-bar">
        <a href="student.php" class="back-btn">⬅ Reset</a>
        <a href="add_student.php" class="add-btn">+ Add Student</a>
    </div>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Class</th>
                <th>Roll No</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>

            <?php
            if($result && mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $row['student_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['class'] ?></td>
                <td><?= $row['roll'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['contact'] ?></td>
                <td>
                    <a class="edit-btn" href="edit_student.php?id=<?= $row['student_id'] ?>">Edit</a>
                    <a class="delete-btn" href="delete_student.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php }} else { ?>
                <tr><td colspan="7">No students found</td></tr>
            <?php } ?>
        </table>
    </div>

<?php } ?>

</div>

</body>
</html>