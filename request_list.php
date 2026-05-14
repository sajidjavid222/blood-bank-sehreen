<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Blood Requests</h2>
        <a href="blood_request.php" class="btn btn-danger mb-3">Add Request</a>
        <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <table class="table table-bordered">
            <tr>
                <th>Patient Name</th>
                <th>Blood Group</th>
                <th>Hospital</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            // requests table ka data fetch kar rahe hain
            $sql = "SELECT * FROM blood_requests";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['patient_name']."</td>";
                echo "<td>".$row['blood_group']."</td>";
                echo "<td>".$row['hospital_name']."</td>";
                echo "<td>".$row['contact_number']."</td>";
                // status color dikhane ke liye condition lagai hai
                if($row['status'] == 'Pending'){
                    echo "<td class='text-danger'><b>Pending</b></td>";
                } else {
                    echo "<td class='text-success'><b>Completed</b></td>";
                }
                
                // action buttons (update status aur delete)
                echo "<td>";
                if($row['status'] == 'Pending'){
                    echo "<a href='update_status.php?id=".$row['id']."' class='btn btn-success btn-sm'>Mark Complete</a> ";
                }
                echo "<a href='delete_request.php?id=".$row['id']."' class='btn btn-danger btn-sm'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
