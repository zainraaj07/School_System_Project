<?php
include 'db_connect.php';//database connection

if(isset($_POST['submit'])){              // check submit button
    $name = $_POST['course_name'];       // data reviece from course_name
}

{
    mysqli_query($conn, "INSERT INTO subjects (subject_name) VALUES ('$name')");
    header("Location: course.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Course</title>
<link rel="stylesheet" href="add_course.css">
</head>
<body>
<h2>Add New Course</h2>
<form method="post">
    <label>Course Name:</label><br>
    <input type="text" name="course_name" required><br><br>

    <input type="submit" name="submit" value="Add Course">
</form>
</body>
</html>
