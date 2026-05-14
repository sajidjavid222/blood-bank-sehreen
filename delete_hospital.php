<?php
include('db.php');
// GET se URL wali ID catch kar rahe hain
$id = $_GET['id'];

// delete query lagai hai ID ke base pe
$sql = "DELETE FROM hospitals WHERE id='$id'";
mysqli_query($conn, $sql);

// delete hone ke baad wapis hospital list par bhej diya
header("Location: hospital_list.php");
?>