<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN
if(isset($_POST['login'])){
    $code = $_POST['teacher_code'];

    $stmt = $conn->prepare("SELECT DISTINCT assigned_class FROM teachers WHERE teacher_code=?");
    $stmt->bind_param("s",$code);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $_SESSION['teacher_code'] = $code;
    } else {
        $error = "Invalid Teacher Code!";
    }
}

// 🔁 LOGOUT
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}

// 🔁 SESSION CLASSES
$classes = [];
if(isset($_SESSION['teacher_code'])){
    $code = $_SESSION['teacher_code'];

    $stmt = $conn->prepare("SELECT DISTINCT assigned_class FROM teachers WHERE teacher_code=?");
    $stmt->bind_param("s",$code);
    $stmt->execute();
    $res = $stmt->get_result();

    while($row = $res->fetch_assoc()){
        $classes[] = $row['assigned_class'];
    }
}

// 📌 CLASS
$class = isset($_GET['class']) ? $_GET['class'] : null;

// ✅ SAVE ATTENDANCE
if(isset($_POST['submit']) && isset($_SESSION['teacher_code'])){

    $date = date("Y-m-d");

    foreach($_POST['attendance'] as $student_id => $status){

        // check existing record
        $check = $conn->prepare("SELECT id FROM attendance WHERE student_id=? AND date=?");
        $check->bind_param("is", $student_id, $date);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            $update = $conn->prepare("UPDATE attendance SET status=? WHERE student_id=? AND date=?");
            $update->bind_param("sis", $status, $student_id, $date);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?,?,?)");
            $insert->bind_param("iss", $student_id, $date, $status);
            $insert->execute();
        }
    }

    $success = "✅ Attendance Saved Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>

<link rel="stylesheet" href="Attendance.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<!-- 🔷 NAVBAR -->
<nav class="navbar px-3 py-2">
    <div class="d-flex justify-content-between w-100">

        <span class="navbar-brand text-white fw-bold">Attendance Panel</span>

        <div>
            <a href="teacherhome.php" class="btn btn-light btn-sm me-2">⬅ Back</a>
            <?php if(isset($_SESSION['teacher_code'])){ ?>
                <a href="?logout=true" class="btn btn-danger btn-sm">Logout</a>
            <?php } ?>
        </div>

    </div>
</nav>

<div class="container mt-4">

<?php if(!isset($_SESSION['teacher_code'])){ ?>

<!-- 🔐 LOGIN -->
<div class="login-box">
    <h3>Teacher Login</h3>

    <form method="POST">
        <input type="text" name="teacher_code" placeholder="Enter Code" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if(isset($error)){ ?>
        <p class="text-danger"><?= $error ?></p>
    <?php } ?>
</div>

<?php } else { ?>

<?php if(!$class){ ?>

<!-- 📚 CLASS LIST -->
<h3>Select Class</h3>

<div class="class-box">
<?php foreach($classes as $c){ ?>
    <a href="attendance.php?class=<?= urlencode($c) ?>" class="class-btn">
        <?= $c ?>
    </a>
<?php } ?>
</div>

<?php } else { ?>

<?php
$stmt = $conn->prepare("SELECT student_id,name FROM students WHERE class=?");
$stmt->bind_param("s",$class);
$stmt->execute();
$students = $stmt->get_result();
?>

<h3><?= $class ?> Attendance</h3>

<!-- ✅ SUCCESS MESSAGE -->
<?php if(isset($success)){ ?>
    <div class="alert alert-success text-center">
        <?= $success ?>
    </div>
<?php } ?>

<form method="POST">

<table class="table table-bordered">
<tr class="table-info">
<th>Name</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php while($row = $students->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><input type="radio" name="attendance[<?= $row['student_id'] ?>]" value="Present" checked></td>
<td><input type="radio" name="attendance[<?= $row['student_id'] ?>]" value="Absent"></td>
</tr>
<?php } ?>

</table>

<br>
<button type="submit" name="submit" class="btn btn-primary">Save Attendance</button>

</form>

<?php } ?>

<?php } ?>

</div>

</body>
</html>