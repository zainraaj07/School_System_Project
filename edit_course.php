<?php
include 'db_connect.php';

// ID check
if(!isset($_GET['id'])){
    echo "Invalid Request!";
    exit;
}

$id = intval($_GET['id']);

// Fetch subject
$query = "SELECT * FROM subjects WHERE id='$id'";
$result = mysqli_query($conn, $query);
$subject = mysqli_fetch_assoc($result);

if(!$subject){
    echo "Subject not found!";
    exit;
}

// UPDATE LOGIC
if(isset($_POST['update'])){
    $name = trim($_POST['subject_name']);

    if($name == ""){
        $error = "Subject name cannot be empty!";
    } else {

        $update = "UPDATE subjects 
                   SET subject_name='$name' 
                   WHERE id='$id'";

        if(mysqli_query($conn, $update)){

            // 🔥 updated data dobara fetch karo
            $query = "SELECT * FROM subjects WHERE id='$id'";
            $result = mysqli_query($conn, $query);
            $subject = mysqli_fetch_assoc($result);

            $success = "Subject Updated Successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Subject</title>
<link rel="stylesheet" href="Edit_course.css">
</head>

<body>

<!-- 🔷 NAVBAR -->
<div class="navbar">
    <h2>School Management</h2>
    <a href="adminhome.php" class="back-btn">⬅ Back</a>
</div>

<!-- 📦 FORM -->
<div class="form-box">
    <h2>Edit Subject</h2>

    <!-- ✅ Success / Error Messages -->
    <?php if(isset($success)) { ?>
        <p style="color:green;"><?= $success ?></p>
    <?php } ?>

    <?php if(isset($error)) { ?>
        <p style="color:red;"><?= $error ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="subject_name" 
               value="<?= htmlspecialchars($subject['subject_name']) ?>" required>

        <button type="submit" name="update">Update</button>
    </form>
</div>

</body>
</html>