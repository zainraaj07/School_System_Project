<?php
include 'db_connect.php';

// Get selected class safely
$class = isset($_GET['class']) ? intval($_GET['class']) : null;

if($class){
    $className = "Class $class";

    $stmt = $conn->prepare("SELECT * FROM exams WHERE class = ?");
    $stmt->bind_param("s", $className);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = null;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Management</title>
<link rel="stylesheet" href="exam.css">
</head>
<body>

<!-- 🔷 NAVBAR -->
<div class="navbar">
    <h2>School Management</h2>
    <a href="adminhome.php">⬅ Back</a>
</div>

<div class="container">

<?php if(!$class) { ?>

    <!-- 🎓 SELECT CLASS -->
    <h2>Select Class</h2>

    <div class="class-box">
        <?php for($i=1; $i<=10; $i++) { ?>
            <a href="exam.php?class=<?= $i ?>" class="class-btn">
                Class <?= $i ?>
            </a>
        <?php } ?>
    </div>

<?php } else { ?>

    <!-- 📊 SHOW EXAMS -->
    <h2>Exams of Class <?= $class ?></h2>

    <a href="exam.php" class="back-btn">⬅ Back to Classes</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Exam</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Actions</th> <!-- ✅ NEW -->
            </tr>
        </thead>

        <tbody>
        <?php
        if($result && mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['exam_name'] ?></td>
                <td><?= $row['class'] ?></td>
                <td><?= $row['subject'] ?></td>
                <td><?= $row['exam_date'] ?></td>
                <td>
                    <!-- ✏️ EDIT -->
                    <a href="edit_exams.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>

                    <!-- 🗑 DELETE -->
                    <a href="delete_exams.php?id=<?= $row['id'] ?>" 
                       onclick="return confirm('Are you sure you want to delete this exam?');" 
                       class="delete-btn">
                       Delete
                    </a>
                </td>
            </tr>
        <?php 
            }
        } else { 
        ?>
            <tr>
                <td colspan="6" style="text-align:center;">No exams found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

<?php } ?>

</div>

</body>
</html>