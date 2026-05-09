<?php
error_reporting(0);
session_start();
session_destroy();

if($_SESSION['message'])
{
  $message=$_SESSION['message'];
  echo "<script>alert('$message');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management System</title>

<link rel="stylesheet" href="style.css">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- 🔥 Smooth Scroll -->
<style>
html {
  scroll-behavior: smooth;
}
</style>

</head>

<body>

<!-- 🔷 NAVBAR -->
<nav>
    <label class="logo">W-School</label>
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#admission">Admission</a></li>
        <li><a href="login.php" class="btn btn-success">Login</a></li>
    </ul>
</nav>

<!-- 🏠 HOME SECTION -->
<div id="home" class="section1">
  <div class="image-container">
    <img class="main_img" src="school.png">
  </div>
</div>

<div class="container">
<div class="row">

<div class="col-md-4">
  <img class="welcome_img" src="playground.jpg">
</div>

<div class="col-md-8">
<h1>Welcome to W-school</h1>
<p>
At Meme School, we are dedicated to providing a nurturing environment where each student is encouraged to reach their fullest potential. Established in [Year], our school has become a cornerstone of academic excellence, innovation, and community spirit. With a team of passionate educators, modern classrooms, and a variety of extracurricular programs, we empower our students to excel not only in academics but also in sports, arts, and leadership. Our mission is to inspire a lifelong love for learning while promoting values such as integrity, creativity, and respect. At Meme School, every child is given the tools to succeed, and we work closely with families to ensure a holistic educational experience. Join us, and together we will create a future filled with endless possibilities
</p>
</div>

</div>
</div>

<!-- 👩‍🏫 TEACHERS -->
<center class="text_t">
<hr>
<h1>Our Teachers</h1>
</center>

<
  <div class="container">
  <div class="row">
    <div class="col-md-4">
      <img class="teacher" src="teacher1.png" width="400" height="200">
      <hr>
      <p> in a vibrant, academically challenging, and encouraging environment
        where manifold viewpoints are prized and celebrated.</p>
    </div>
    <div class="col-md-4">
      <img class="teacher" src="teacher2.png" width="400" height="200">
      <hr>
        <p> in a vibrant, academically challenging, and encouraging environment
        where manifold viewpoints are prized and celebrated.</p>
    </div>
    <div class="col-md-4">
      <img class="teacher" src="teacher3.png" width="400" height="200">
      <hr>
        <p> in a vibrant, academically challenging, and encouraging environment
        where manifold viewpoints are prized and celebrated.</p>
    </div>
  </div>
</div>


<!-- 📚 COURSES -->
<center id="courses">
<hr>
<h1>Our Courses</h1>
</center>

<<div class="container">
  <div class="row">
    <div class="col-md-4">
      <img class="teacher" src="web_development.png" width="400" height="200">
    <h4 class="text_a">Web Development</h4>
    </div>
    <div class="col-md-4">
      <img class="teacher" src="graphic_design.png" width="400" height="200">
       <h4 class="text_a">Graphic Design</h4>
    </div>
    <div class="col-md-4">
      <img class="teacher" src="digital_marketing.png" width="400" height="200">
       <h4 class="text_a">Digital Marketing</h4>
    </div>
  </div>
</div>
<!-- 📝 ADMISSION -->
<center id="admission" class="center_text">
<hr>
<h1>Admission Form</h1>
</center>

<div align = "center" class="Admission_form">
  <form action="data_check.php" method="POST">
    <div class="adm_int">
      <label class="lable_text">Name</label>
     <input class="input_des" type="text" name="name">
    </div>

 <div  class="adm_int">
      <label class="lable_text">Email</label>
     <input class="input_des" type="text" name="email">
    </div>
     <div class="adm_int">
      <label class="lable_textss">Phone</label>
     <input class="input_des" type="text" name="phone">
    </div>
     <div class="adm_int">
      <label class="lable_texts">Message</label>
     <textarea class="input_text" name="message"></textarea>
    </div class="adm_int">
     <input class="btn btn-success" id="submit" type="submit" value="Apply" name="apply">
    </div>



  </form>
</div>
<br>
<footer>
<h5 class="footer_text">All @copyright reserved</h5>
</footer>

</body>
</html>