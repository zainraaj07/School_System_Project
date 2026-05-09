<link rel="stylesheet" href="Teacher_list.css">

<div class="navbar">
    <div class="title">School Management</div>
    <a href="adminhome.php" class="back-btn">← Back</a>
</div>

<div class="container table-box">
    <h2 class="heading">Available Classes</h2>

    <table>
        <tr>
            <th>Class Name</th>
            <th>View Teachers</th>
        </tr>

        <?php for($i = 1; $i <= 10; $i++) { 
            $className = "Class $i";
        ?>
        <tr>
            <td><?= $className ?></td>

            <td>
                <a href="assign_teacher.php?class=<?= urlencode($className) ?>" 
                   class="action-btn view">
                    View Assigned Teachers
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>