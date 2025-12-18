<?php
include 'db.php'; // Your database connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Set timezone
date_default_timezone_set('Asia/Dhaka');

// Function to send OTP email
function sendEmailOTP($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        // Enable SMTP debug for troubleshooting
        $mail->SMTPDebug = 0; // 2 = verbose, 0 = off
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cse110002brur@gmail.com'; // Gmail
        $mail->Password = 'ufbf tzfc mqgs ivvi'; // Google App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('cse110002brur@gmail.com', 'College App');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = "Your OTP code is <b>$otp</b>. It is valid for 10 minutes.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Failed to send OTP. Mailer Error: {$mail->ErrorInfo}";
        return false;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email_or_phone']) && !empty($_POST['email_or_phone'])) {
        $email = trim($_POST['email_or_phone']);

        // Check if email exists in the database
        $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Generate OTP
            $otp = rand(100000, 999999);
            $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Update database with OTP and expiry
            $update = $conn->prepare("UPDATE students SET reset_token=?, token_expiry=? WHERE email=?");
            $update->bind_param("sss", $otp, $expiry, $email);

            if ($update->execute()) {
                if (sendEmailOTP($email, $otp)) {
                    header("Location: verify_otp.html");
                } else {
                    echo "Failed to send OTP email. Check SMTP settings.";
                }
            } else {
                echo "Failed to update OTP in database: " . $conn->error;
            }

            $update->close();
        } else {
            echo "No account found with this email.";
        }

        $stmt->close();
    } else {
        echo "Email is required.";
    }
}

$conn->close();
?>
