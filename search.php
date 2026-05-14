<!DOCTYPE html>
<html>
<head>
    <title>Search Donor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Search Blood Donor</h2>
        
        <form action="results.php" method="POST">
            <label>Select Blood Group to Search:</label>
            <select name="search_bg" required>
                <option value="">Select</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <button type="submit" name="search">Search</button>
        </form>
        <br>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>