<?php
$host = "localhost";   // Database server
$user = "root";        // MySQL username (XAMPP/WAMP এ default হলো root)
$pass = "";            // Password (default এ খালি থাকে)
$dbname = "college_db"; // তোমার Database এর নাম

// Connection তৈরি
$conn = new mysqli($host, $user, $pass, $dbname);

// Connection চেক করো
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Database connected successfully!";
?>
