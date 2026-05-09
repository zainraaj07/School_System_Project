<?php
session_start();

$conn = mysqli_connect("localhost","root","","schoolproject");

$username = $_POST['username'];

$query = "SELECT * FROM user WHERE email='$email'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){
    $_SESSION['reset_user']=$username;
    header("Location: forgot_password.php");
}else{
    $_SESSION['msg']="User not found!";
    header("Location: forgot_password.php");
}
exit();