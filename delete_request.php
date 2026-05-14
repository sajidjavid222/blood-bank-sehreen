<?php
include('db.php');
// ID ke according record delete karne ka simple code
$id = $_GET['id'];
$sql = "DELETE FROM blood_requests WHERE id='$id'";
mysqli_query($conn, $sql);
header("Location: request_list.php");
?>