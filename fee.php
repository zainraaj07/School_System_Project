<?php
include 'db_connect.php';

// GET VALUES FIRST (important for redirect)
$class = isset($_GET['class']) ? intval($_GET['class']) : null;
$edit_id = isset($_GET['edit_id']) ? intval($_GET['edit_id']) : 0;

// 🔥 UPDATE LOGIC
if(isset($_POST['update_fee'])){
    $student_id = intval($_POST['student_id']);
    $amount = intval($_POST['amount']);
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $check = $conn->prepare("SELECT id FROM fees WHERE id = ?");
    $check->bind_param("i", $student_id);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        // UPDATE
        $stmt = $conn->prepare("
            UPDATE fees 
            SET amount=?, status=?, due_date=? 
            WHERE id=?
        ");
        $stmt->bind_param("issi", $amount, $status, $due_date, $student_id);
    } else {
        // INSERT
        $stmt = $conn->prepare("
            INSERT INTO fees (id, amount, status, due_date)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $student_id, $amount, $status, $due_date);
    }

    $stmt->execute();

    // 🔥 AUTO REFRESH (VERY IMPORTANT)
    header("Location: fee.php?class=" . $class);
    exit();
}

if($class){
    $className = "Class $class";

    $stmt = $conn->prepare("
        SELECT 
            students.student_id,
            students.name AS student_name,
            students.class,
            IFNULL(fees.amount, 0) AS amount,
            IFNULL(fees.status, 'Unpaid') AS status,
            fees.due_date
        FROM students
        LEFT JOIN fees ON students.student_id = fees.id
        WHERE students.class = ?
        ORDER BY students.student_id
    ");

    $stmt->bind_param("s", $className);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = null;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Fee Management</title>
<link rel="stylesheet" href="Fee.css">

<style>
.btn{
    padding:6px 10px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
.btn:hover{background:#0056b3;}

input, select{
    padding:5px;
}
</style>

</head>
<body>

<div class="navbar">
    <h2>School Management</h2>
    <a href="adminhome.php">⬅ Back</a>
</div>

<div class="container">

<?php if(!$class) { ?>

    <h2>Select Class</h2>
    <div class="class-box">
        <?php for($i=1; $i<=10; $i++) { ?>
            <a href="fee.php?class=<?= $i ?>" class="class-btn">
                Class <?= $i ?>
            </a>
        <?php } ?>
    </div>

<?php } else { ?>

    <h2>Fee Details of Class <?= $class ?></h2>
    <a href="fee.php" class="back-btn">⬅ Back</a>

    <table border="1" width="100%" cellpadding="10">
        <thead style="background:#333;color:white;">
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Class</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

            <?php if($edit_id == $row['student_id']) { ?>
                <!-- 🔥 EDIT MODE -->
                <form method="POST">
                    <td><?= $row['student_id'] ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= $row['class'] ?></td>

                    <td>
                        <input type="number" name="amount" value="<?= $row['amount'] ?>" required>
                    </td>

                    <td>
                        <select name="status">
                            <option value="Paid" <?= ($row['status']=='Paid')?'selected':'' ?>>Paid</option>
                            <option value="Unpaid" <?= ($row['status']=='Unpaid')?'selected':'' ?>>Unpaid</option>
                        </select>
                    </td>

                    <td>
                        <input type="date" name="due_date" value="<?= $row['due_date'] ?>">
                    </td>

                    <td>
                        <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                        <button type="submit" name="update_fee">Save</button>
                        <a href="fee.php?class=<?= $class ?>">Cancel</a>
                    </td>
                </form>

            <?php } else { ?>

                <!-- NORMAL VIEW -->
                <td><?= $row['student_id'] ?></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= $row['class'] ?></td>
                <td><?= $row['amount'] ?></td>

                <td style="color: <?= ($row['status']=='Paid')?'green':'red' ?>">
                    <?= $row['status'] ?>
                </td>

                <td><?= $row['due_date'] ?: 'N/A' ?></td>

                <td>
                    <a href="fee.php?class=<?= $class ?>&edit_id=<?= $row['student_id'] ?>" class="btn">
                        Edit
                    </a>
                </td>

            <?php } ?>

            </tr>

        <?php } ?>
        </tbody>
    </table>

<?php } ?>

</div>

</body>
</html>