<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['roll_no'])){
    header("Location: studenthome.php");
    exit();
}

$roll = $_SESSION['roll_no'];

$subjects = [];
$student_name = "";
$error = "";

// 🔍 STUDENT FETCH
$stmt = $conn->prepare("SELECT student_id, name FROM students WHERE roll = ?");
$stmt->bind_param("s", $roll);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){

    $student = $res->fetch_assoc();
    $student_id = $student['student_id'];
    $student_name = $student['name'];

    // ✅ FINAL CORRECT QUERY (NO SUM)
    $query = $conn->prepare("
        SELECT 
            sub.subject_name,
            IFNULL(a.present_days,0) AS present,
            IFNULL(a.total_days,0) AS total

        FROM student_subjects ss

        JOIN subjects sub 
            ON ss.subject_id = sub.id

        LEFT JOIN attendance a 
            ON a.student_id = ss.student_id 
            AND a.subject_id = ss.subject_id

        WHERE ss.student_id = ?
    ");

    $query->bind_param("i", $student_id);
    $query->execute();
    $result = $query->get_result();

    while($row = $result->fetch_assoc()){
        $subjects[] = $row;
    }

    if(empty($subjects)){
        $error = "No attendance data found!";
    }

} else {
    $error = "Student not found!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>
<link rel="stylesheet" href="Myattendence.css">
</head>
<body>

<div class="navbar">
    <h2>School Management</h2>
    <a href="studenthome.php">⬅ Back</a>
</div>

<div class="container">

<?php if(!empty($error)) { ?>
    <p class="error"><?= $error ?></p>
<?php } ?>

<?php if(!empty($subjects)) { ?>

<h3 style="text-align:center;">
Attendance of <?= htmlspecialchars($student_name) ?> 
(Roll No: <?= htmlspecialchars($roll) ?>)
</h3>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Subject</th>
    <th>Present</th>
    <th>Total</th>
    <th>%</th>
</tr>

<?php 
$total_present = 0;
$total_days = 0;

foreach($subjects as $s){

    $percentage = ($s['total'] > 0) 
        ? ($s['present'] / $s['total']) * 100 
        : 0;

    $total_present += $s['present'];
    $total_days += $s['total'];
?>

<tr>
    <td><?= htmlspecialchars($s['subject_name']) ?></td>
    <td><?= $s['present'] ?></td>
    <td><?= $s['total'] ?></td>
    <td><?= number_format($percentage,2) ?>%</td>
</tr>

<?php } ?>

<?php 
$overall = ($total_days > 0) ? ($total_present / $total_days) * 100 : 0;
$color = ($overall >= 75) ? 'green' : 'red';
?>

<tr style="font-weight:bold; background:#f2f2f2;">
    <td>Total</td>
    <td><?= $total_present ?></td>
    <td><?= $total_days ?></td>
    <td style="color:<?= $color ?>">
        <?= number_format($overall,2) ?>%
    </td>
</tr>

</table>

<div style="text-align:center; margin-top:20px;">
    <h2 style="color: <?= $color ?>;">
        <?= ($overall >= 75) ? 'Good Attendance ✅' : 'Low Attendance ⚠️' ?>
    </h2>
</div>

<?php } ?>

</div>

</body>
</html>