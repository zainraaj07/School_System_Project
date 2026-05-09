<?php
session_start();

$conn = mysqli_connect("localhost","root","","schoolproject");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$login = $_POST['login_input']; // username OR email
$password = $_POST['Password'];

// 🔥 MAIN QUERY
$sql = "SELECT * FROM user 
        WHERE (username='$login' OR email='$login') 
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    if($row['usertype'] == "student"){
        header("Location: studenthome.php");
    } 
    elseif($row['usertype'] == "admin"){
        header("Location: adminhome.php");
    } 
    elseif($row['usertype'] == "teacher"){
        header("Location: teacherhome.php");
    }

}else{
    $_SESSION['loginMessage'] = "❌ Invalid Username/Email or Password!";
    header("Location: login.php");
}

exit();
?>