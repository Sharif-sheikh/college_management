<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['reset_email'])) {
        $email = $_SESSION['reset_email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Check if passwords match
        if ($password != $confirm_password) {
            die("Passwords do not match.");
        }

        // Hash the new password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Update the password in the database
        $sql = "UPDATE students SET password = ?, reset_token = NULL, token_expiry = NULL WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            // Password updated, now log the user in
            unset($_SESSION['reset_email']); // Clear the reset session
            header("Location: index.html"); // Redirect to login
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "No email found for password reset.";
    }
}
$conn->close();
?>

