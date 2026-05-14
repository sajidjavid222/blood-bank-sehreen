<?php
// database connection file include kar rahe hain
include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <!-- Bootstrap ka simple link use kiya hai styling ke liye -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Admin Dashboard</h2>
        <div class="mb-3 text-center">
            <a href="index.php" class="btn btn-secondary">Home</a>
            <a href="admin.php" class="btn btn-dark">All Donors</a>
            <a href="hospital_list.php" class="btn btn-primary">Hospitals</a>
            <a href="request_list.php" class="btn btn-danger">Blood Requests</a>
            <a href="history_list.php" class="btn btn-info">Donation History</a>
        </div>
        
        <div class="row text-center mt-4">
            <!-- Box 1: Total Donors -->
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Donors</h5>
                        <?php
                        // yeh query donors table se total count nikal rahi hai
                        $sql = "SELECT COUNT(*) AS total FROM donors";
                        $result = mysqli_query($conn, $sql);
                        if($result) {
                            $row = mysqli_fetch_assoc($result);
                            echo "<h3>" . $row['total'] . "</h3>";
                        } else { echo "<h3>0</h3>"; }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Box 2: Total Hospitals -->
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Hospitals</h5>
                        <?php
                        // hospitals count karne ke liye simple query
                        $sql = "SELECT COUNT(*) AS total FROM hospitals";
                        $result = mysqli_query($conn, $sql);
                        if($result) {
                            $row = mysqli_fetch_assoc($result);
                            echo "<h3>" . $row['total'] . "</h3>";
                        } else { echo "<h3>0</h3>"; }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Box 3: Total Blood Requests -->
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Blood Requests</h5>
                        <?php
                        // blood requests ka total count kar rahe hain
                        $sql = "SELECT COUNT(*) AS total FROM blood_requests";
                        $result = mysqli_query($conn, $sql);
                        if($result) {
                            $row = mysqli_fetch_assoc($result);
                            echo "<h3>" . $row['total'] . "</h3>";
                        } else { echo "<h3>0</h3>"; }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Box 4: Available Donors -->
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Available Donors</h5>
                        <?php
                        // sirf un donors ko count karega jo 'Available' hain
                        $sql = "SELECT COUNT(*) AS total FROM donors WHERE availability = 'Available'";
                        $result = mysqli_query($conn, $sql);
                        if($result) {
                            $row = mysqli_fetch_assoc($result);
                            echo "<h3>" . $row['total'] . "</h3>";
                        } else { echo "<h3>0</h3>"; }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>