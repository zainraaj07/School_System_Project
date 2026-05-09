<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "schoolproject";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';

    if (!empty($name) && !empty($email) && !empty($subject)) {
        // Check duplicate email
        $check = $conn->prepare("SELECT * FROM teacher WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('❌ Teacher already exists!'); window.location.href='add_teacher.php';</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO teacher (name, email, subject) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $subject);

            if ($stmt->execute()) {
                echo "<script>alert('✅ Teacher added successfully!'); window.location.href='view_teacher.php';</script>";
            } else {
                echo "<script>alert('❌ Error: " . $conn->error . "'); window.location.href='add_teacher.php';</script>";
            }
            $stmt->close();
        }
        $check->close();
    } else {
        echo "<script>alert('⚠️ Please fill all fields'); window.location.href='add_teacher.php';</script>";
    }
}

$conn->close();
?>
