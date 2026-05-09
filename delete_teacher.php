<?php
include 'db_connect.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM teachers WHERE id='$id'");
header("Location: teacher_list.php");
exit;
?>
