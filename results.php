<?php
// Database se connect kiya
include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Search Results</h2>
        <?php
        // Check kar rahe hain agar user ne search button click kiya hai
        if(isset($_POST['search'])) {
            $search_bg = $_POST['search_bg'];

            echo "<p>Showing results for blood group: <b>$search_bg</b></p>";

            // Select query likh rahe hain taaki wahi donors aayein jinka blood group match ho raha hai
            $sql = "SELECT * FROM donors WHERE blood_group = '$search_bg'";
            
            $result = mysqli_query($conn, $sql);

            // mysqli_num_rows check karta hai ki database me koi row mili ya nahi
            if(mysqli_num_rows($result) > 0) {
                // Table create kar rahe hain data show karne ke liye
                echo "<table>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>City</th>
                        </tr>";

                // While loop se ek-ek karke saara data table rows me daal rahe hain
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['city'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>"; 
            } else {
                // Agar loop nahi chala iska matlab us blood group ka koi donor nahi hai
                echo "<p>No donor found for this blood group.</p>";
            }
        }
        ?>
        <br>
        <a href="search.php">Search Again</a> | 
        <a href="index.php">Go Home</a>
    </div>
</body>
</html>