<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college_website";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$payment_method = $_POST['payment_method'];
$student_id = $_POST['student_id'];

if (!empty($payment_method)) {
    // Simulate payment success
    echo "
    <html>
    <head>
        <title>Payment Success</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
    <div class='container'>
        <h2>Payment Successful ✅</h2>
        <p>Thank you! Your payment through <strong>$payment_method</strong> has been successfully received.</p>
        <p>Your form fill-up is now complete.</p>
        <a href='form_fillup.html' class='btn'>Return Home</a>
    </div>
    </body>
    </html>
    ";
} else {
    echo "<script>alert('Please select a payment method!'); window.history.back();</script>";
}
?>
