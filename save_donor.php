<?php
include('db.php');

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $bg = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    // naya variable availability ke liye
    $availability = $_POST['availability'];

    if($name == "" || $bg == "" || $phone == "" || $city == "") {
        echo "Please fill all details.";
    } else {
        // query me availability column add kiya gaya hai
        $sql = "INSERT INTO donors (name, blood_group, phone, city, availability) 
                VALUES ('$name', '$bg', '$phone', '$city', '$availability')";

        if(mysqli_query($conn, $sql)) {
            echo "<h3>Donor registered successfully!</h3> <a href='index.php'>Go Home</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>