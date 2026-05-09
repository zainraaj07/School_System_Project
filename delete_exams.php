<?php
include 'db_connect.php';

// 🔍 CHECK ID
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // 🔍 Get class before delete (for redirect)
    $query = mysqli_query($conn, "SELECT class FROM exams WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);

    if($row){
        $class = $row['class']; // e.g. "Class 3"

        // 🔴 DELETE QUERY
        $delete = mysqli_query($conn, "DELETE FROM exams WHERE id='$id'");

        if($delete){
            // Extract number (Class 3 → 3)
            $class_num = str_replace("Class ", "", $class);

            // ✅ Redirect back to same class exams page
            header("Location: exam.php?class=" . $class_num);
            exit();
        } else {
            echo "Delete Failed!";
        }
    } else {
        header("Location: exam.php");
        exit();
    }

} else {
    header("Location: exam.php");
    exit();
}
?>