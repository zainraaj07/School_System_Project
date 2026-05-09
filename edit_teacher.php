<?php
include 'db_connect.php';

$success = "";
$error = "";

// ID check
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM teachers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();

    if(!$teacher){
        die("Teacher not found");
    }
}else{
    die("Invalid Request");
}

// UPDATE
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $assigned_class = $_POST['assigned_class'];

    $stmt = $conn->prepare("UPDATE teachers SET name=?, email=?, subject=?, assigned_class=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $subject, $assigned_class, $id);

    if($stmt->execute()){
        $success = "Teacher updated successfully!";
        
        // refresh data
        $stmt = $conn->prepare("SELECT * FROM teachers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $teacher = $result->fetch_assoc();
    } else {
        $error = "Update failed!";
    }
}
?>

<link rel="stylesheet" href="edit_teacher.css">

<!-- NAVBAR -->
<div class="navbar">
    <div class="title">Edit Teacher</div>
    <a href="teacher_list.php" class="back-btn">← Back</a>
</div>

<div class="container">
    <h2 class="main">Edit Teacher</h2>

    <!-- SUCCESS MESSAGE -->
    <?php if($success != ""): ?>
        <div class="success-msg">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- ERROR MESSAGE -->
    <?php if($error != ""): ?>
        <div class="error-msg">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-box">
        
        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($teacher['name']) ?>" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($teacher['email']) ?>">
        </div>

        <div class="input-group">
            <label>Subject</label>
            <input type="text" name="subject" value="<?= htmlspecialchars($teacher['subject']) ?>" required>
        </div>

        <div class="input-group">
            <label>Assigned Class</label>
            <input type="text" name="assigned_class" value="<?= htmlspecialchars($teacher['assigned_class']) ?>">
        </div>

        <input type="submit" name="submit" value="Update Teacher" class="submit-btn">
    </form>
</div>