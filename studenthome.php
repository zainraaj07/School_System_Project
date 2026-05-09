<?php
session_start();
include 'db_connect.php';

// 🔐 LOGIN CHECK
if(!isset($_SESSION['roll_no'])){

    if(isset($_POST['login'])){
        $roll = $_POST['roll_no'];

        $query = "SELECT * FROM students WHERE roll='$roll'";
        $res = mysqli_query($conn, $query);

        if(mysqli_num_rows($res) > 0){
            $_SESSION['roll_no'] = $roll;
            header("Location: studenthome.php");
            exit();
        } else {
            $error = "Invalid Roll Number!";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: Arial;
        }

        .login-card{
            width:350px;
            padding:30px;
            border-radius:15px;
            background:white;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            text-align:center;
        }

        .btn-custom{
            width:100%;
            border-radius:10px;
            padding:10px;
            background:#007bff;
            color:white;
            font-weight:bold;
        }

        .btn-custom:hover{
            background:#0056b3;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h2>🎓 Student Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="roll_no" class="form-control" placeholder="Enter Roll Number" required>
        <br>
        <button type="submit" name="login" class="btn btn-custom">Login</button>
    </form>

</div>

</body>
</html>
<?php
exit();
}

// 🔐 LOAD STUDENT DATA
$roll_no = $_SESSION['roll_no'];

$query = "SELECT name FROM students WHERE roll='$roll_no'";
$res = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($res);
$name = $data['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="adminstyle.css" />
</head>

<body>

<!-- 🔷 NAVBAR -->
<nav class="navbar bg-dark px-3">
  <div class="d-flex justify-content-between w-100 align-items-center">
    
    <!-- LEFT -->
    <h4 class="text-white m-0">School Management</h4>

    <!-- RIGHT -->
    <div class="d-flex align-items-center gap-3">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar-box">
      <a href="mycourse.php">📚 My Courses</a>
      <a href="Myresult.php">📊 My Result</a>
      <a href="Myattendence.php">📅 My Attendance</a>
      <a href="Myfee.php">💰 My Fee</a>
    </div>

    <!-- MAIN -->
    <div class="col-md-10 main-content">

      <!-- WELCOME -->
      <div class="mb-4">
        <h2>Welcome, <?php echo $name; ?> 👋</h2>
        <p>Your Roll No: <b><?php echo $roll_no; ?></b></p>
      </div>

      <!-- CARDS -->
      <div class="row">

        <div class="col-md-3">
          <div class="card text-center shadow p-3">
            <h5>Courses</h5>
            <p>View your subjects</p>
            <a href="mycourse.php" class="btn btn-primary btn-sm">Open</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center shadow p-3">
            <h5>Result</h5>
            <p>Check your marks</p>
            <a href="Myresult.php" class="btn btn-success btn-sm">Open</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center shadow p-3">
            <h5>Attendance</h5>
            <p>View attendance %</p>
            <a href="Myattendence.php" class="btn btn-warning btn-sm">Open</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center shadow p-3">
            <h5>Fee</h5>
            <p>Check fee status</p>
            <a href="Myfee.php" class="btn btn-danger btn-sm">Open</a>
          </div>
        </div>

      </div>

    </div>

  </div>
</div>

</body>
</html>