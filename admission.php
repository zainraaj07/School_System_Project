<?php
session_start();
include 'db_connect.php';

// 🔴 DELETE FUNCTION
if(isset($_GET['delete_id']))
{
    $id = $_GET['delete_id'];

    $delete = "DELETE FROM admission WHERE id='$id'";
    $result = mysqli_query($conn, $delete);

    if($result)
    {
        // ✅ Redirect to same page (BEST METHOD)
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
    else
    {
        echo "<script>alert('Delete Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admission Requests</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="Admissions.css">
</head>

<body>

<!-- 🔷 Navbar -->
<nav class="navbar custom-navbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h2>School Management</h2>
        <a href="adminhome.php" class="btn btn-light">⬅ Back</a>
    </div>
</nav>

<!-- 🔷 Main Content -->
<div class="container mt-5">

    <h2 class="text-center mb-4">Admission Requests</h2>

    <table class="table table-bordered table-striped shadow">
        <tr class="table-dark text-center">
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT * FROM admission ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0)
        {
            while($row = mysqli_fetch_assoc($result))
            {
                echo "
                <tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['message']}</td>
                    <td>{$row['created_at']}</td>
                    <td class='text-center'>
                        <a href='?delete_id={$row['id']}' 
                           class='btn btn-danger btn-sm'
                           onclick=\"return confirm('Are you sure you want to delete this record?');\">
                           Delete
                        </a>
                    </td>
                </tr>";
            }
        }
        else
        {
            echo "<tr><td colspan='7' class='text-center'>No Data Found</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>