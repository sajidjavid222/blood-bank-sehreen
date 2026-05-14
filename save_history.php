<?php
include('db.php');

if(isset($_POST['submit'])){
    $name = $_POST['donor_name'];
    $date = $_POST['donation_date'];
    $units = $_POST['units'];

    // history table me data insert ho raha hai
    $sql = "INSERT INTO donation_history (donor_name, donation_date, units) VALUES ('$name', '$date', '$units')";
    mysqli_query($conn, $sql);

    header("Location: history_list.php");
}
?>
