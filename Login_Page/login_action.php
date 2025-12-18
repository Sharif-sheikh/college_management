<?php 
include 'db.php'; // Include your database connection
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email']; // Assuming login is via email
    $password = $_POST['password'];

    // Check if the user exists
    $sql = "SELECT * FROM students WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password using password_verify
        if (password_verify($password, $user['password'])) {
            // Password is correct, log the user in

            // Optional: Send a login notification email
            sendLoginNotification($email);

            // Redirect to user dashboard or another page
            header("Location: success.html");
            exit();
        } else {
            // Password is incorrect
            echo "Invalid password.";
        }
    } else {
        // No user found with this email
        echo "No user found with this email.";
    }

    $stmt->close();
    $conn->close();
}

// Function to send login notification
function sendLoginNotification($email) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cse110002brur@gmail.com'; // Your Gmail address
        $mail->Password = 'ufbf tzfc mqgs ivvi'; // App password from Google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('cse110002brur@gmail.com', 'YourAppName'); // Your app or site name
        $mail->addAddress($email); // The user's email

        $mail->isHTML(true);
        $mail->Subject = 'Login Notification';
        $mail->Body    = "You have logged in successfully.";

        $mail->send();
    } catch (Exception $e) {
        // Handle email sending failure, if needed
    }
}
?>
