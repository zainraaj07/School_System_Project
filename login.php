<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <style>
    body {
      background-image: url('playground.jpg');
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    .login-title {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 20px;
      text-align: center;
    }

    .back-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      background: white;
      color: #333;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
  </style>
</head>

<body>

<a href="index.php" class="back-btn">⬅ Back</a>

<div class="login-box">

  <div class="login-title">Login Form</div>

  <!-- Message -->
  <?php if (!empty($_SESSION['loginMessage'])): ?>
    <div class="alert alert-danger text-center">
      <?php 
        echo $_SESSION['loginMessage']; 
        unset($_SESSION['loginMessage']); 
      ?>
    </div>
  <?php endif; ?>

  <form action="login_check.php" method="POST">

    <div class="mb-3">
      <label class="form-label">Username/Email</label>
      <input type="text" class="form-control" name="login_input" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="Password" required>
    </div>

    <div class="text-center mb-3">
      <a href="forgot_password.php">Forgot Password?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>

  </form>

</div>

</body>
</html>