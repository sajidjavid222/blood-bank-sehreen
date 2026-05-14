<?php
include('db.php');
// ID receive ki
$id = $_GET['id'];

// update query chalai taaki status pending se completed ho jaye
$sql = "UPDATE blood_requests SET status='Completed' WHERE id='$id'";
mysqli_query($conn, $sql);

// update ke baad wapis list par bhej do
header("Location: request_list.php");
?>