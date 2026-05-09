<?php
include 'db_connect.php';
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT a.*, t.name FROM attendance a
          JOIN teachers t ON a.student_id = t.id
          WHERE a.date = '$date'";

if ($search !== '') $query .= " AND t.name LIKE '%$search%'";
if ($status !== '') $query .= " AND a.status = '$status'";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teacher Attendance</title>
    <link rel="stylesheet" href="attendence.css">
</head>
<body>
<div class="navbar">
    <h2>Teacher Attendance</h2>
    <a href="attendence.php">Back</a>
</div>

<div class="filters">
<form method="GET">
    <label>Date: </label>
    <input type="date" name="date" value="<?= $date ?>">

    <label>Status:</label>
    <select name="status">
        <option value="">All</option>
        <option value="Present" <?= $status=='Present'?'selected':'' ?>>Present</option>
        <option value="Absent" <?= $status=='Absent'?'selected':'' ?>>Absent</option>
        <option value="Leave" <?= $status=='Leave'?'selected':'' ?>>Leave</option>
    </select>

    <label>Search:</label>
    <input type="text" name="search" value="<?= $search ?>">

    <button type="submit">Apply</button>
</form>
</div>

<div class="table-area">
<table>
<tr>
    <th>Name</th>
    <th>Status</th>
    <th>Date</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><span class="badge <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
    <td><?= $row['date'] ?></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
