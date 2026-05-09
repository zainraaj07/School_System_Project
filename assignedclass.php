<?php
include 'db_connect.php';

$result = null;
$teacher_name = "";

// 🔍 LOGIN
if(isset($_POST['login'])){

    $code = $_POST['teacher_code'];

    // 🔐 CHECK TEACHER
    $stmt = $conn->prepare("
        SELECT name FROM teachers 
        WHERE teacher_code = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){

        $teacher = $res->fetch_assoc();
        $teacher_name = $teacher['name'];

        // 📊 GET TIMETABLE DATA
        $stmt2 = $conn->prepare("
            SELECT subject, assigned_class, day, start_time, end_time
            FROM teachers 
            WHERE teacher_code = ?
            ORDER BY 
                FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),
                start_time
        ");
        $stmt2->bind_param("s", $code);
        $stmt2->execute();
        $result = $stmt2->get_result();

    } else {
        $error = "Invalid Teacher Code!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Timetable</title>
<link rel="stylesheet" href="Assignedclass.css">
</head>
<body>

<!-- 🔷 NAVBAR -->
<div class="navbar">
    <h2>Teacher Panel</h2>
    <a href="teacherhome.php">⬅ Back</a>
</div>

<div class="container">

<?php if(!$result) { ?>

    <!-- 🔐 LOGIN FORM -->
    <h2>Teacher Login</h2>

    <form method="POST" class="login-form">
        <input type="text" name="teacher_code" placeholder="Enter Teacher Code (T101)" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if(isset($error)) { ?>
        <p class="error"><?= $error ?></p>
    <?php } ?>

<?php } else { ?>

    <!-- 📊 DATA -->
    <h2>Welcome <?= htmlspecialchars($teacher_name) ?></h2>

    <!-- 🔄 RESET -->
    <div class="top-bar">
        <a href="Assignedclass.php" class="reset-btn">🔄 Reset</a>
    </div>

    <table>
        <tr>
            <th>Subject</th>
            <th>Class</th>
            <th>Day</th>
            <th>Time</th>
        </tr>

        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
        ?>
        <tr>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['assigned_class']) ?></td>

            <!-- 🔥 WEEKEND HIGHLIGHT -->
            <td style="<?= ($row['day']=='Saturday' || $row['day']=='Sunday') ? 'color:red;font-weight:bold;' : '' ?>">
                <?= $row['day'] ?>
            </td>

            <td>
                <?= date("h:i A", strtotime($row['start_time'])) ?> -
                <?= date("h:i A", strtotime($row['end_time'])) ?>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="4">No Timetable Found</td>
        </tr>
        <?php } ?>
    </table>

<?php } ?>

</div>

</body>
</html>