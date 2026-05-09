<?php 
include 'db_connect.php';  

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $teacher_id = $_POST['teacher_id'];
    $department = $_POST['department'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $assigned_class = $_POST['assigned_class'];

    mysqli_query($conn, "INSERT INTO teachers (name, teacher_id, department, contact, email, assigned_class) 
    VALUES ('$name','$teacher_id','$department','$contact','$email','$assigned_class')");

    echo "<p class='success'>Teacher added successfully!</p>";
}
?>

<link rel="stylesheet" href="add_teacher.css">

<!-- NAVBAR -->
<div class="navbar">
    <div class="title">Teacher Management</div>
    <a href="teacher_list.php" class="back-btn">← Back</a>
</div>

<div class="container">
    <h2 class = "main">Add Teacher</h2>
    <form method="post" class="form-box">
        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="input-group">
            <label>Teacher ID</label>
            <input type="text" name="teacher_id" required>
        </div>
        <div class="input-group">
            <label>Department</label>
            <input type="text" name="department">
        </div>
        <div class="input-group">
            <label>Contact</label>
            <input type="text" name="contact">
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        <div class="input-group">
            <label>Assigned Class</label>
            <input type="text" name="assigned_class">
        </div>
        <input type="submit" name="submit" value="Add Teacher" class="submit-btn">
    </form>
</div>
