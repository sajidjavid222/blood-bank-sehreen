<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Hospital List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Hospital List</h2>
        <a href="add_hospital.php" class="btn btn-success mb-3">Add Hospital</a>
        <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>City</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
            <?php
            // hospitals table se saara data nikal rahe hain
            $sql = "SELECT * FROM hospitals";
            $result = mysqli_query($conn, $sql);

            // loop chala ke table ke rows bana rahe hain
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['city']."</td>";
                echo "<td>".$row['contact_number']."</td>";
                // delete karne ke liye URL me id pass kar rahe hain
                echo "<td><a href='delete_hospital.php?id=".$row['id']."' class='btn btn-danger btn-sm'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>