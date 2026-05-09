<?php
include 'db_connect.php';

$class = isset($_GET['class']) ? intval($_GET['class']) : 0;
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Marks Management</title>
<link rel="stylesheet" href="marks.css">

<style>
.btn{
    padding:6px 12px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
.btn:hover{background:#0056b3;}
</style>

</head>
<body>

<div class="navbar">
    <h2>School Management</h2>
    <a href="adminhome.php">⬅ Back</a>
</div>

<div class="container">

<?php if($class == 0) { ?>

    <!-- CLASS SELECT -->
    <h2>Select Class</h2>
    <div class="class-box">
        <?php for($i=1; $i<=10; $i++) { ?>
            <a href="Mark.php?class=<?= $i ?>" class="class-btn">
                Class <?= $i ?>
            </a>
        <?php } ?>
    </div>

<?php } else { ?>

    <?php $className = "Class " . $class; ?>

    <!-- STUDENT LIST -->
    <h2>Students of <?= $className ?></h2>
    <a href="Mark.php" class="back-btn">⬅ Back</a>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead style="background:#333;color:white;">
            <tr>
                <th>Student Name</th>
                <th>Class</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $stmt = $conn->prepare("SELECT student_id, name, class FROM students WHERE class = ?");
        $stmt->bind_param("s", $className);
        $stmt->execute();
        $students = $stmt->get_result();

        while($row = $students->fetch_assoc()) {
        ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['class'] ?></td>
                <td>
                    <a href="Mark.php?class=<?= $class ?>&student_id=<?= $row['student_id'] ?>" 
                       class="btn">Check Marks</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- MARKS SECTION -->
    <?php if($student_id > 0) { ?>

        <h3 style="margin-top:30px;">Marks Detail</h3>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead style="background:#444;color:white;">
                <tr>
                    <th>Subject</th>
                    <th>Total</th>
                    <th>Obtained</th>
                    <th>%</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $stmt = $conn->prepare("
                SELECT 
                    sub.subject_name,
                    MAX(m.total_marks) AS total_marks,
                    MAX(m.obtained_marks) AS obtained_marks

                FROM student_subjects ss
                JOIN subjects sub ON ss.subject_id = sub.id

                LEFT JOIN marks m 
                    ON m.student_id = ss.student_id 
                    AND m.subject_id = sub.id

                WHERE ss.student_id = ?

                GROUP BY ss.subject_id
            ");

            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $marks = $stmt->get_result();

            while($m = $marks->fetch_assoc()) {

                $total = $m['total_marks'] ?? 0;
                $obt = $m['obtained_marks'] ?? 0;
                $per = ($total > 0) ? ($obt/$total)*100 : 0;
            ?>
                <tr>
                    <td><?= htmlspecialchars($m['subject_name']) ?></td>
                    <td><?= $total ?: '-' ?></td>
                    <td><?= $obt ?: '-' ?></td>
                    <td><?= $total ? number_format($per,2).'%' : '-' ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    <?php } ?>

<?php } ?>

</div>

</body>
</html>