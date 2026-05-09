<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN CHECK
if(!isset($_SESSION['roll_no'])){
    header("Location: studenthome.php");
    exit();
}

$roll = $_SESSION['roll_no'];

$courses = [];
$class = "";

// 🎯 GET STUDENT CLASS
$stmt = $conn->prepare("SELECT class FROM students WHERE roll = ?");
$stmt->bind_param("s", $roll);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $student = $result->fetch_assoc();
    $class = $student['class'];

    // 📚 GET SUBJECTS (OPTIONAL: class-wise karna ho to condition lagao)
    $courses_query = mysqli_query($conn, "SELECT subject_name FROM subjects");

    while ($row = mysqli_fetch_assoc($courses_query)) {
        $courses[] = $row['subject_name'];
    }

} else {
    $error = "Student not found!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>
    <link rel="stylesheet" href="Mycourse.css">
</head>
<body>

<div class="navbar">
    <h2>School Management</h2>
    <a href="studenthome.php">⬅ Back</a>
</div>

<div class="container">

    <h3>My Courses</h3>

    <!-- ❌ ERROR -->
    <?php if (isset($error)) { ?>
        <p class="error"><?= $error ?></p>
    <?php } ?>

    <!-- 🎓 CLASS -->
    <?php if (!empty($class)) { ?>
        <h4>Your Class: <?= htmlspecialchars($class) ?></h4>
    <?php } ?>

    <!-- 📚 COURSES -->
    <?php if (!empty($courses)) { ?>
        <div class="course-box">
            <h3>Your Subjects</h3>
            <ul>
                <?php foreach ($courses as $course) { ?>
                    <li><?= htmlspecialchars($course) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

</div>

</body>
</html>