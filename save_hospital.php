<?php
// db connection file add ki hai
include('db.php');

// check kar rahe hain ki form submit hua ya nahi
if(isset($_POST['submit'])){
    // post variables me data store kar rahe hain
    $name = $_POST['name'];
    $city = $_POST['city'];
    $contact = $_POST['contact_number'];

    // insert query likhi hai hospital data save karne ke liye
    $sql = "INSERT INTO hospitals (name, city, contact_number) VALUES ('$name', '$city', '$contact')";
    
    // query execute kar rahe hain
    $result = mysqli_query($conn, $sql);

    // agar success ho to hospital list pe bhej do
    if($result){
        header("Location: hospital_list.php");
    } else {
        // fail hone pe error dikhayega
        echo "Error: " . mysqli_error($conn);
    }
}
?>