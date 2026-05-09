<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN CHECK
if(!isset($_SESSION['teacher_code'])){
    header("Location: teacherhome.php");
    exit();
}

$code = $_SESSION['teacher_code'];
$classes = [];

// 🎯 GET TEACHER CLASSES
$stmt = $conn->prepare("SELECT DISTINCT assigned_class FROM teachers WHERE teacher_code=?");
$stmt->bind_param("s",$code);
$stmt->execute();
$res = $stmt->get_result();

while($row = $res->fetch_assoc()){
    $classes[] = $row['assigned_class'];
}

// ✅ ADD ANNOUNCEMENT
if(isset($_POST['add'])){
    $class = $_POST['class'];
    $message = $_POST['message'];

    $insert = $conn->prepare("INSERT INTO announcements (teacher_code,class,message) VALUES (?,?,?)");
    $insert->bind_param("sss",$code,$class,$message);
    $insert->execute();

    $success = "Announcement Added!";
}

// 📢 FETCH ANNOUNCEMENTS
$data = $conn->prepare("SELECT * FROM announcements WHERE teacher_code=? ORDER BY id DESC");
$data->bind_param("s",$code);
$data->execute();
$result = $data->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Announcements</title>
<link rel="stylesheet" href="announcement.css">
</head>
<body>

<div class="navbar">
    <a href="teacherhome.php">⬅ Back</a>
</div>

<div class="container">

<h2>📢 Announcements</h2>

<?php if(isset($success)){ ?>
<p class="success"><?= $success ?></p>
<?php } ?>

<!-- 📝 ADD FORM -->
<form method="POST" class="announce-form">

<select name="class" required>
<option value="">Select Class</option>
<?php foreach($classes as $c){ ?>
<option value="<?= $c ?>"><?= $c ?></option>
<?php } ?>
</select>

<textarea name="message" placeholder="Write announcement..." required></textarea>

<button type="submit" name="add">Post Announcement</button>

</form>

<!-- 📋 SHOW ANNOUNCEMENTS -->
<div class="announcement-list">

<?php while($row = $result->fetch_assoc()){ ?>
<div class="card">

<h4><?= $row['class'] ?></h4>
<p><?= $row['message'] ?></p>
<small><?= $row['created_at'] ?></small>

</div>
<?php } ?>

</div>

</div>

</body>
</html>