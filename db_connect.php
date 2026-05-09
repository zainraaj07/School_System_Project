<?php
$host = "localhost";
$user = "root";       // XAMPP default
$pass = "";           // XAMPP default: blank
$db   = "schoolproject";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
