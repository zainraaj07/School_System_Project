<?php
session_start();

$conn = mysqli_connect("localhost","root","","schoolproject");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

/* =========================
   STEP 1: EMAIL CHECK
========================= */
if(isset($_POST['check_user'])){
    $email = $_POST['email'];

    $query = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $_SESSION['reset_user'] = $email;

        // 🔥 redirect fix
        header("Location: forgot_password.php");
        exit();
    } else {
        $_SESSION['msg'] = "❌ Invalid Email!";
        header("Location: forgot_password.php");
        exit();
    }
}

/* =========================
   STEP 2: UPDATE PASSWORD
========================= */
if(isset($_POST['update_pass'])){

    if(!isset($_SESSION['reset_user'])){
        header("Location: forgot_password.php");
        exit();
    }

    $email = $_SESSION['reset_user'];
    $new_password = $_POST['new_password'];

    $update = "UPDATE user SET password='$new_password' WHERE email='$email'";

    if(mysqli_query($conn, $update)){
        unset($_SESSION['reset_user']);

        $_SESSION['loginMessage'] = "✅ Password Updated Successfully! Please login.";

        header("Location: login.php");
        exit();
    } else {
        $_SESSION['msg'] = "❌ Error updating password!";
        header("Location: forgot_password.php");
        exit();
    }
}

/* =========================
   FORM CONTROL
========================= */
$showResetForm = isset($_SESSION['reset_user']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>

<body class="bg-primary bg-gradient vh-100 d-flex justify-content-center align-items-center position-relative">

<!-- 🔙 Back -->
<a href="login.php" class="btn btn-light position-absolute top-0 start-0 m-3 shadow">⬅ Back</a>

<div class="card shadow-lg p-4" style="width:100%; max-width:400px;">

<h4 class="text-center mb-4 fw-bold">
  <?php echo $showResetForm ? "Enter New Password" : "Forgot Password"; ?>
</h4>

<!-- Message -->
<?php if(isset($_SESSION['msg'])): ?>
  <div class="alert alert-danger text-center">
    <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
  </div>
<?php endif; ?>

<!-- STEP 1 -->
<?php if(!$showResetForm): ?>
<form method="POST">
  <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>
  <button type="submit" name="check_user" class="btn btn-primary w-100">Next</button>
</form>
<?php endif; ?>

<!-- STEP 2 -->
<?php if($showResetForm): ?>
<form method="POST">
  <input type="password" name="new_password" class="form-control mb-3" placeholder="Enter New Password" required>
  <button type="submit" name="update_pass" class="btn btn-success w-100">Update Password</button>
</form>
<?php endif; ?>

</div>

</body>
</html>