<?php 
include 'db_connect.php';  

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $student_class = $_POST['class'];
    $roll_no = $_POST['roll'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    mysqli_query($conn, "INSERT INTO students (name, class, roll, email, contact)
    VALUES ('$name','$student_class','$roll_no','$email','$contact')");

    echo "<p class='success'>Student added successfully!</p>";
}
?>

<link rel="stylesheet" href="add_student.css">

<!-- NAVBAR -->
<div class="navbar">
    <div class="title">School Management System</div>
    <a href="student.php" class="back-btn">← Back</a>
</div>

<div class="container">
    <h2 class="heading">Add Student</h2>

    <form method="post" class="form-box">
        
        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-group">
            <label>class</label>
            <input type="text" name="class" required>
        </div>

        <div class="input-group">
            <label>Roll No</label>
            <input type="text" name="roll" required>
        </div>

        <div class="input-group">
            <label>email</label>
            <input type="text" name="email">
        </div>

        <div class="input-group">
            <label>Contact</label>
            <input type="text" name="contact">
        </div>

        <input type="submit" name="submit" value="Add Student" class="submit-btn">

    </form>
</div>
