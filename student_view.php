<?php
include 'db_connect.php';

if(isset($_GET['roll'])){
    $roll = mysqli_real_escape_string($conn, $_GET['roll']);

    $query = "SELECT * FROM students WHERE roll='$roll'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 0){
        echo "<h2>No student found with Roll No: $roll</h2>";
        echo '<a href="student_list.php">Back</a>';
        exit;
    }

    $student = mysqli_fetch_assoc($result);
} else {
    header("Location: student_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Details</title>
<link rel="stylesheet" href="student.css">
</head>
<body>

<div class="navbar">
    <div class="left">
        <h2>Student Details</h2>
    </div>
    <a href="student.php" class="logout">Back</a>
</div>

<div class="main-content" style="max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:5px; box-shadow:0px 2px 6px rgba(0,0,0,0.1);">
    <h3>Roll No: <?= $student['roll'] ?></h3>
    <p><strong>ID:</strong> <?= $student['id'] ?></p>
    <p><strong>Name:</strong> <?= $student['name'] ?></p>
    <p><strong>Student ID:</strong> <?= $student['id'] ?></p>
    <p><strong>Department:</strong> <?= $student['department'] ?></p>
    <p><strong>Contact:</strong> <?= $student['contact'] ?></p>
</div>

</body>
</html>
