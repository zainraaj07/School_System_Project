<?php
include 'db_connect.php';

// 🔍 GET ID
if(isset($_GET['id'])){
    $id = $_GET['id'];
} else {
    header("Location: exam.php");
    exit();
}

// 🔍 FETCH DATA
$query = mysqli_query($conn, "SELECT * FROM exams WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// 🔄 UPDATE
if(isset($_POST['update'])){
    $exam_name = $_POST['exam_name'];
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $date = $_POST['date'];

    $update = mysqli_query($conn, "UPDATE exams SET 
        exam_name='$exam_name',
        class='$class',
        subject='$subject',
        exam_date='$date'
        WHERE id='$id'");

    if($update){
        header("Location: exam.php?class=" . str_replace("Class ","",$class));
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Exam</title>
<link rel="stylesheet" href="edit_exams.css"> <!-- CSS LINK -->
</head>
<body>

<!-- 🔷 NAVBAR -->
<div class="navbar">
    <h2>School Management</h2>
    <a href="exam.php">⬅ Back</a>
</div>

<div class="container">

    <form method="post" class="form-box">

        <label>Exam Name</label>
        <input type="text" name="exam_name" value="<?= $data['exam_name'] ?>" required>

        <label>Class</label>
        <select name="class" required>
            <?php for($i=1; $i<=10; $i++) { 
                $className = "Class $i";
            ?>
            <option value="<?= $className ?>" <?= ($data['class']==$className)?'selected':'' ?>>
                <?= $className ?>
            </option>
            <?php } ?>
        </select>

        <label>Subject</label>
        <input type="text" name="subject" value="<?= $data['subject'] ?>" required>

        <label>Date</label>
        <input type="date" name="date" value="<?= $data['exam_date'] ?>" required>

        <button type="submit" name="update">Update Exam</button>

    </form>

</div>

</body>
</html>