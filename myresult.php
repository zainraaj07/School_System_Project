<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN CHECK
if(!isset($_SESSION['roll_no'])){
    header("Location: studenthome.php");
    exit();
}

$roll = $_SESSION['roll_no'];

$results = [];
$student_name = "";

// 🔍 STEP 1: Get student info
$stmt1 = $conn->prepare("SELECT student_id, name FROM students WHERE roll = ?");
$stmt1->bind_param("s", $roll);
$stmt1->execute();
$res1 = $stmt1->get_result();

if($res1->num_rows > 0){

    $student = $res1->fetch_assoc();
    $student_id = $student['student_id'];
    $student_name = $student['name'];

    // 📊 STEP 2: Get marks + subject name
    $stmt2 = $conn->prepare("
        SELECT 
            subjects.subject_name,
            marks.total_marks,
            marks.obtained_marks

        FROM marks
        JOIN subjects ON marks.subject_id = subjects.id

        WHERE marks.student_id = ?
    ");
    $stmt2->bind_param("i", $student_id);
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    while ($row = $res2->fetch_assoc()) {
        $results[] = $row;
    }

    if (empty($results)) {
        $error = "No Result Found!";
    }

} else {
    $error = "Student not found!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Result</title>
<link rel="stylesheet" href="Myresult.css">
</head>
<body>

<div class="navbar">
    <h2>School Management</h2>
    <a href="studenthome.php">⬅ Back</a>
</div>

<div class="container">

<?php if(isset($error)) { ?>
<p class="error"><?= $error ?></p>
<?php } ?>

<?php if(!empty($results)) { ?>

<h3>Result of <?= htmlspecialchars($student_name) ?> (Roll No: <?= htmlspecialchars($roll) ?>)</h3>

<table>
<tr>
    <th>Subject</th>
    <th>Total</th>
    <th>Obtained</th>
    <th>Percentage</th>
    <th>Grade</th>
</tr>

<?php 
$total = 0;
$obtained = 0;

foreach($results as $r) { 

    $percentage = ($r['total_marks'] > 0) 
        ? ($r['obtained_marks'] / $r['total_marks']) * 100 
        : 0;

    // 🎯 GRADE LOGIC
    if($percentage >= 80) $grade = "A";
    elseif($percentage >= 60) $grade = "B";
    elseif($percentage >= 40) $grade = "C";
    else $grade = "F";

    $total += $r['total_marks'];
    $obtained += $r['obtained_marks'];
?>

<tr>
    <td><?= htmlspecialchars($r['subject_name']) ?></td>
    <td><?= $r['total_marks'] ?></td>
    <td><?= $r['obtained_marks'] ?></td>
    <td><?= number_format($percentage, 2) ?>%</td>
    <td><?= $grade ?></td>
</tr>

<?php } ?>

<?php 
$final_percentage = ($total > 0) ? ($obtained / $total) * 100 : 0;

if($final_percentage >= 80) $final_grade = "A";
elseif($final_percentage >= 60) $final_grade = "B";
elseif($final_percentage >= 40) $final_grade = "C";
else $final_grade = "F";
?>

<tr style="font-weight:bold; background:#f2f2f2;">
    <td>Total</td>
    <td><?= $total ?></td>
    <td><?= $obtained ?></td>
    <td><?= number_format($final_percentage, 2) ?>%</td>
    <td><?= $final_grade ?></td>
</tr>

</table>

<?php } ?>

</div>

</body>
</html>