<?php
// Yeh database connection ke liye banaya gaya hai.
// Code automatically detect karta hai Docker setup hai ya XAMPP/normal local.
//
// XAMPP default values:   host=localhost, user=root, pass='', db=blood_bank
// Docker (compose) values: env variables se aati hain (docker-compose.yml me set hain).

// Production: DB_HOST / DB_USER / DB_PASS / DB_NAME env vars Render dashboard me set karein.
// Local (XAMPP):  defaults below kaam karenge.
// Local (Docker): docker-compose.yml me env vars set hain.
$server = getenv('DB_HOST') ?: "localhost";
$user   = getenv('DB_USER') ?: "root";
$pass   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$db     = getenv('DB_NAME') ?: "blood_bank";
$port   = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : 3306;  // filess.io non-standard port

// mysqli_connect function use kiya hai connection create karne ke liye
$conn = mysqli_connect($server, $user, $pass, $db, $port);

// Agar connection fail ho gaya toh code wahi ruk jayega aur error dikhayega
if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
