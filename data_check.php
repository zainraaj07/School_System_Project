<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

// Connect to DB
$data = mysqli_connect($host, $user, $password, $db);

if ($data === false) {
    die("Connection error: " . mysqli_connect_error());
}

// Check form submit
if (isset($_POST['apply'])) {

    $data_name = $_POST['name'];
    $data_email = $_POST['email'];
    $data_phone = $_POST['phone'];
    $data_message = $_POST['message'];

    if (empty($data_name) || empty($data_email) || empty($data_phone)) {
        echo "Please fill all required fields.";
    } else {

        // ✅ Prepared Statement
        $stmt = $data->prepare("INSERT INTO admission (name, email, phone, message) VALUES (?, ?, ?, ?)");

        $stmt->bind_param("ssss", $data_name, $data_email, $data_phone, $data_message);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Your application sent successfully";
            header("location:index.php");
            exit();
        } else {
            echo "Apply failed: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>