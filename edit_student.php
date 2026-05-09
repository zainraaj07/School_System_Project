<?php
include 'db_connect.php';

// 🔍 GET STUDENT ID
if(isset($_GET['id'])){
    $id = $_GET['id'];
} else {
    header("Location: student.php");
    exit();
}

// 🔍 FETCH STUDENT DATA
$query = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
$student = mysqli_fetch_assoc($query);

// 🔄 UPDATE STUDENT
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll = $_POST['roll'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $update = mysqli_query($conn, "UPDATE students SET 
        name='$name',
        class='$class',
        roll='$roll',
        email='$email',
        contact='$contact'
        WHERE student_id='$id'");

    if($update){
        // ✅ Redirect after update
        header("Location: student.php");
        exit();
    } else {
        echo "<p class='error'>Update Failed!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student</title>
<link rel="stylesheet" href="edit_student.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="title">School Management System</div>
    <a href="student.php" class="back-btn">⬅ Back</a>
</div>

<div class="container">
    <h2 class="heading">Edit Student</h2>

    <form method="post" class="form-box">

        <table class="form-table">

            <!-- NAME -->
            <tr>
                <td><label>Name</label></td>
                <td>
                    <input type="text" name="name" value="<?= $student['name'] ?>" required>
                </td>
            </tr>

        tr>
                <td><label>Class</label></td>
                <td>
                    <input type="text" name="class" value="<?= $student['class'] ?>" required>
                </td>
            </tr>

            <!-- ROLL -->
            <tr>
                <td><label>Roll No</label></td>
                <td>
                    <input type="text" name="roll" value="<?= $student['roll'] ?>" required>
                </td>
            </tr>

            <!-- EMAIL -->
            <tr>
                <td><label>Email</label></td>
                <td>
                    <input type="text" name="email" value="<?= $student['email'] ?>" required>
                </td>
            </tr>

            <!-- CONTACT -->
            <tr>
                <td><label>Contact</label></td>
                <td>
                    <input type="text" name="contact" value="<?= $student['contact'] ?>">
                </td>
            </tr>

        </table>

        <input type="submit" name="submit" value="Update Student" class="submit-btn">

    </form>
</div>

</body>
</html>