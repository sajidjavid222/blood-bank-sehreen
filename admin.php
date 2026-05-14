<?php
// Database file connect ki taaki table se sabhi donors fetch kar sakein
include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="width: 80%;">
        <h2>Admin - All Donors List</h2>
        <?php
        // Saara data nikalne ki simple query
        $sql = "SELECT * FROM donors";
        $result = mysqli_query($conn, $sql);

        // Check kar rahe hain data mojood hai ya nahi
        if(mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Blood Group</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Availability</th>
                        <th>Action</th>
                    </tr>";

            // Loop chala kar saare records table me print karwa diye
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['blood_group'] . "</td>";
                echo "<td>" . $row['phone'] . "</td>";
                echo "<td>" . $row['city'] . "</td>";
                
                // yeh availability wala code ab loop ke andar hai
                if(isset($row['availability'])) {
                    if($row['availability'] == 'Available') {
                        echo "<td style='color: green; font-weight: bold;'>" . $row['availability'] . "</td>";
                    } else {
                        echo "<td style='color: red; font-weight: bold;'>" . $row['availability'] . "</td>";
                    }
                } else {
                    echo "<td>-</td>"; // Agar purane records me availability nahi hai
                }
                
                // Delete ka link 
                echo "<td><a href='delete.php?id=" . $row['id'] . "' style='color:red;'>Delete</a></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            // Database me table khali hoga toh ye message aayega
            echo "<p>No donors registered yet.</p>";
        }
        ?>
        <br>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>