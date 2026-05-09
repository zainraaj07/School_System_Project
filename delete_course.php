<?php
include 'db_connect.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM subjects WHERE id=$id");

header("Location: course.php");
?>
