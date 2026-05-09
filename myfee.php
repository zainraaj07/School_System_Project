<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN CHECK
if(!isset($_SESSION['roll_no'])){
    header("Location: studenthome.php");
    exit();
}

$roll = $_SESSION['roll_no'];

$fees = [];
$total = 0;
$paid = 0;
$remaining = 0;
$student_name = "";
$error = "";

// 🔍 STEP 1: Get student (id + name)
$stmt = $conn->prepare("SELECT student_id, name FROM students WHERE roll = ?");
$stmt->bind_param("s", $roll);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {

    $student = $res->fetch_assoc();
    $student_id = $student['student_id'];
    $student_name = $student['name'];

    // 📊 STEP 2: Get fee records using student_id (BEST PRACTICE)
    $stmt2 = $conn->prepare("
        SELECT amount, status 
        FROM fees 
        WHERE id = ?
    ");
    $stmt2->bind_param("i", $student_id);
    $stmt2->execute();
    $result = $stmt2->get_result();

    while ($row = $result->fetch_assoc()) {
        $fees[] = $row;
        $total += $row['amount'];

        if ($row['status'] == 'Paid') {
            $paid += $row['amount'];
        }
    }

    $remaining = $total - $paid;

    if(empty($fees)){
        $error = "No Fee Record Found!";
    }

} else {
    $error = "Student not found!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Fee</title>
    <link rel="stylesheet" href="myfees.css">
</head>
<body>

<!-- 🔷 NAVBAR -->
<div class="navbar">
    <h2>School Management</h2>
    <a href="studenthome.php">⬅ Back</a>
</div>

<div class="container">

<!-- ❌ ERROR -->
<?php if(!empty($error)) { ?>
    <p class="error"><?= $error ?></p>
<?php } ?>

<!-- 💰 FEE DATA -->
<?php if(!empty($fees)) { ?>

<h3>
    Fee Details of <?= htmlspecialchars($student_name) ?> 
    (Roll No: <?= htmlspecialchars($roll) ?>)
</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Amount</th>
    <th>Status</th>
</tr>

<?php foreach($fees as $f) { ?>
<tr>
    <td><?= $f['amount'] ?></td>
    <td><?= $f['status'] ?></td>
</tr>
<?php } ?>

</table>

<!-- 📊 SUMMARY -->
<div class="summary" style="margin-top:20px; font-size:18px;">
    <p><b>Total Fee:</b> <?= $total ?></p>
    <p style="color:green;"><b>Paid:</b> <?= $paid ?></p>
    <p style="color:red;"><b>Remaining:</b> <?= $remaining ?></p>
</div>

<?php } ?>

</div>

</body>
</html>