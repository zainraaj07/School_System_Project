<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN
if(isset($_POST['login'])){
    $code = trim($_POST['teacher_code']);

    $stmt = $conn->prepare("SELECT name FROM teachers WHERE teacher_code=? LIMIT 1");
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
    header("Location: login.php"); // ✅ correct redirect
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🔥 CLEAN WHITE UI */
body{
    background:#f5f7fa;
}

/* NAVBAR */
.navbar{
    background:#0dcaf0; /* sky blue */
}

/* SIDEBAR */
.sidebar{
    background:#212529;
    min-height:100vh;
}
.sidebar a{
    display:block;
    color:white;
    padding:12px;
    text-decoration:none;
}
.sidebar a:hover{
    background:#343a40;
}

/* CARD */
.dashboard-card{
    border-radius:12px;
    padding:20px;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    text-align:center;
}

</style>

</head>

<body>

<!-- 🔷 NAVBAR -->
<nav class="navbar px-3">
  <div class="d-flex justify-content-between w-100 align-items-center">
    
    <h4 class="text-white m-0">Teacher Dashboard</h4>

    <?php if(isset($_SESSION['teacher_code'])){ ?>
        <a href="?logout=true" class="btn btn-danger">Logout</a>
    <?php } ?>

  </div>
</nav>

<div class="container-fluid">
<div class="row">

<?php if(!isset($_SESSION['teacher_code'])){ ?>

<!-- 🔐 LOGIN -->
<div class="col-12 d-flex justify-content-center align-items-center" style="height:85vh;">
    
    <form method="POST" class="dashboard-card" style="width:350px;">
        <h3 class="mb-3">Teacher Login</h3>

        <input type="text" name="teacher_code" class="form-control mb-3" placeholder="Enter Code (T101)" required>

        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

        <?php if(isset($error)){ ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php } ?>
    </form>

</div>

<?php } else { ?>

<?php
$code = $_SESSION['teacher_code'];

$t = $conn->prepare("SELECT name FROM teachers WHERE teacher_code=? LIMIT 1");
$t->bind_param("s",$code);
$t->execute();
$teacher = $t->get_result()->fetch_assoc();

$data = $conn->prepare("
    SELECT subject, assigned_class, day, start_time, end_time
    FROM teachers WHERE teacher_code=?
");
$data->bind_param("s",$code);
$data->execute();
$result = $data->get_result();
?>

<!-- 📂 SIDEBAR -->
<div class="col-md-2 sidebar">
    <h5 class="text-white p-3">Menu</h5>
    <a href="attendance.php">📅 Attendance</a>
    <a href="announcement.php">📢 Announcements</a>
</div>

<!-- 📊 MAIN -->
<div class="col-md-10 p-4">

<!-- 👋 WELCOME -->
<div class="mb-4">
    <h2>Welcome, <?= htmlspecialchars($teacher['name']) ?> 👋</h2>
    <p>Your Code: <b><?= htmlspecialchars($code) ?></b></p>
</div>

<!-- 🎯 CARDS -->
<div class="row">

<div class="col-md-4">
    <div class="dashboard-card">
        <h5>Attendance</h5>
        <p>Mark student attendance</p>
        <a href="attendance.php" class="btn btn-primary btn-sm">Open</a>
    </div>
</div>

<div class="col-md-4">
    <div class="dashboard-card">
        <h5>Announcements</h5>
        <p>Send updates</p>
        <a href="announcement.php" class="btn btn-success btn-sm">Open</a>
    </div>
</div>

</div>

<!-- 📊 TIMETABLE -->
<div class="mt-5">

<div class="dashboard-card">

<h4>Your Timetable</h4>

<table class="table table-bordered mt-3">
<tr class="table-info">
<th>Subject</th>
<th>Class</th>
<th>Day</th>
<th>Time</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['subject'] ?></td>
<td><?= $row['assigned_class'] ?></td>
<td><?= $row['day'] ?></td>
<td>
<?= date("h:i A", strtotime($row['start_time'])) ?> -
<?= date("h:i A", strtotime($row['end_time'])) ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</div>

<?php } ?>

</div>
</div>

</body>
</html>