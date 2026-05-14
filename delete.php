<?php
// Pehle db.php include kiya connection ke liye
include('db.php');

// Check kar rahe hain ki URL me 'id' aayi hai ya nahi (ise GET request bolte hain)
if(isset($_GET['id'])) {
    
    // id ko ek naye variable me save kiya
    $donor_id = $_GET['id'];

    // Delete karne ki query chalayi us specific id ke basis pe
    $sql = "DELETE FROM donors WHERE id = $donor_id";
    
    $result = mysqli_query($conn, $sql);

    // Agar query theek chali aur delete successful ho gaya
    if($result) {
        // Javascript ka alert use kiya simple popup dikhane ke liye
        echo "<script>
                alert('Donor deleted successfully!');
                window.location.href='admin.php'; // Delete hone ke baad wapis admin page pe bhej do
              </script>";
    } else {
        // Agar database issue ki wajah se nahi hua toh error print karo
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // Agar kisi ne direct delete.php khol liya bina kisi ID ke toh usko admin panel me redirect kar do
    header("Location: admin.php");
}
?>