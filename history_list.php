<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Donation History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Donation History Records</h2>
        <a href="donation_history.php" class="btn btn-info text-white mb-3">Add New Record</a>
        <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Donor Name</th>
                <th>Donation Date</th>
                <th>Units Donated</th>
            </tr>
            <?php
            // saara history record display kar rahe hain
            $sql = "SELECT * FROM donation_history";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['donor_name']."</td>";
                echo "<td>".$row['donation_date']."</td>";
                echo "<td>".$row['units']." units</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>