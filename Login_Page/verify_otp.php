<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];

    // Check if the entered OTP matches the one in the database and is not expired
    $sql = "SELECT * FROM students WHERE reset_token = ? AND token_expiry >= NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // OTP is valid
        $user = $result->fetch_assoc();
        $_SESSION['reset_email'] = $user['email']; // Save email for reset password
        header("Location: reset_password.html");
        exit();
    } else {
        echo "Invalid or expired OTP.";
    }

    $stmt->close();
}
$conn->close();
?>
