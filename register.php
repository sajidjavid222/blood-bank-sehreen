<!DOCTYPE html>
<html>
<head>
    <title>Register Donor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Donor Registration Form</h2>
        
        <form action="save_donor.php" method="POST">
            <label>Name:</label>
            <input type="text" name="name" required placeholder="Enter your name">

            <label>Blood Group:</label>
            <select name="blood_group" required>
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

            <label>Phone Number:</label>
            <input type="text" name="phone" required placeholder="Enter phone number">

            <label>City:</label>
            <input type="text" name="city" required placeholder="Enter city name">
<div class="mb-3">
                <label>Availability Status</label>
                <!-- Yeh dropdown donor ki availability pucha raha hai -->
                <select name="availability" class="form-control" required>
                    <option value="Available">Available</option>
                    <option value="Not Available">Not Available</option>
                </select>
            </div>
            <button type="submit" name="submit">Register</button>
        </form>
        <br>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>