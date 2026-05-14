<?php
include('db.php');

// form ka data receive kar rahe hain
if(isset($_POST['submit'])){
    $patient = $_POST['patient_name'];
    $bg = $_POST['blood_group'];
    $hospital = $_POST['hospital_name'];
    $contact = $_POST['contact'];
    // default status 'Pending' rakha hai insert time pe
    $status = 'Pending';

    // query banai data insert karne ki
    $sql = "INSERT INTO blood_requests (patient_name, blood_group, hospital_name, contact_number, status) 
            VALUES ('$patient', '$bg', '$hospital', '$contact', '$status')";
    
    // query chalayi ja rahi hai
    mysqli_query($conn, $sql);

    // request_list page par wapis bheja ja raha hai
    header("Location: request_list.php");
}
?>