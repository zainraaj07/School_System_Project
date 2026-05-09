<?php
session_start();
include 'db_connect.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="adminstyle.css" />
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar custom-navbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- Left: Admin Dashboard -->
      <span class="navbar-brand mb-0 h1">Admin Dashboard</span>

      <!-- Right: Logout button -->
      <a href="logout.php" class="btn btn-success">Logout</a>
    </div>
  </nav>

  <!-- Layout -->
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
   <div class="col-md-2 sidebar-box">
    <a href="Admission.php">Admissions</a>
    <a href="student.php">Student Management</a>
    <a href="teacher_list.php">Teacher Managemet</a>
    <a href="course.php">Course Management</a>
    <a href="exam.php">Exams</a>
    <a href="mark.php">Marks</a>
    <a href="fee.php">Fees</a>
</div>
      <!-- Main Content -->
      <div class="col-md-10 main-content">
        <h2>Welcome to the Admin Panel</h2>
        <p>
          This is your central dashboard where you can manage all school activities.
          You can add new students, assign teachers, create and manage courses,
          view detailed reports, and much more. Use the menu on the left to navigate
          to different sections of the admin panel. Keep the data up-to-date and ensure
          smooth operation of the system.
        </p>
      </div>
    </div>
  </div>

</body>
</html>
