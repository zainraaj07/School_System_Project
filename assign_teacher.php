<?php
include 'db_connect.php';

$class = isset($_GET['class']) ? $_GET['class'] : '';
$success = "";

// 👉 ADD TEACHER
if(isset($_POST['add_teacher'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];

    $stmt = $conn->prepare("INSERT INTO teachers (name, email, subject, assigned_class) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $class);

    if($stmt->execute()){
        $success = "Teacher added successfully!";
    }
}

// 👉 FETCH TEACHERS
$stmt = $conn->prepare("SELECT * FROM teachers WHERE assigned_class = ?");
$stmt->bind_param("s", $class);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assigned Teachers</title>

<!-- ✅ Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.container-box{
    width: 90%;
    margin: auto;
    margin-top: 30px;
}
</style>

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Teachers Assigned to: <?= htmlspecialchars($class) ?></span>
    <a href="teacher_list.php" class="btn btn-light">← Back</a>
</nav>

<div class="container-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Assigned Teachers</h3>

        <!-- ✅ ADD BUTTON -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
            + Add Teacher
        </button>
    </div>

    <!-- ✅ SUCCESS MESSAGE -->
    <?php if($success != ""): ?>
        <div class="alert alert-success text-center">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- TABLE -->
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        if ($result->num_rows > 0) { 
            while($row = $result->fetch_assoc()) { 
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['subject'] ?></td>
                <td>
                    <a href="edit_teacher.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_teacher.php?id=<?= $row['id'] ?>" 
                       onclick="return confirm('Are you sure?')" 
                       class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php 
            } 
        } else { 
        ?>
            <tr>
                <td colspan="5" class="text-center text-danger">
                    No teachers assigned to this class.
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

<!-- ✅ MODAL (ADD TEACHER FORM CENTER) -->
<div class="modal fade" id="addTeacherModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Teacher</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post">
      <div class="modal-body">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" required>
            </div>

      </div>

      <div class="modal-footer">
        <button type="submit" name="add_teacher" class="btn btn-success">
            Add Teacher
        </button>
      </div>
      </form>

    </div>
  </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>