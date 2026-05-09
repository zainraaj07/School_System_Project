<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "schoolproject";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Courses</title>
   <link rel="stylesheet" type="text/css" href="/studentManagement/view_course.css">
</head>
<body>
  <header class="site-header">
    <h1>All Courses</h1>
    <nav>
      <a href="index.php">Dashboard</a> | 
      <a href="add_course.php">Add Course</a>
    </nav>
  </header>

  <main class="container">
    <h2>Course List</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Code</th>
          <th>Title</th>
          <th>Teacher</th>
          <th>Credits</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['code'] ?></td>
              <td><?= $row['title'] ?></td>
              <td><?= $row['teacher_name'] ?></td>
              <td><?= $row['credits'] ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5">No courses found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
