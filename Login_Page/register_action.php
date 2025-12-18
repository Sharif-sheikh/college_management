<?php
include "db.php";  // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Personal Info
    $full_name_en = $_POST['full_name_en'];
    $full_name_bn = $_POST['full_name_bn'];
    $dob = $_POST['dob'];
    $student_id = $_POST['student_id'];
    $religion = $_POST['religion'];
    $blood_group = $_POST['blood_group'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];

    // Family Info
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $present_address = $_POST['present_address'];
    $permanent_address = $_POST['permanent_address'];

    // Academic Info
    $education_level = $_POST['education_level'];
    $department = $_POST['department'];
    $session = $_POST['session'];

    // Password check
    if ($password !== $confirm_password) {
        die("<h3 style='color:red;'>Passwords do not match!</h3>");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Profile Picture Upload
    $profile_picture = "";
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $profile_picture = $targetDir . basename($_FILES["profile_picture"]["name"]);
        move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $profile_picture);
    }

    // Insert Query
    $sql = "INSERT INTO students 
    (full_name_en, full_name_bn, dob, student_id, religion, blood_group, gender, email, password, phone, profile_picture, father_name, mother_name, present_address, permanent_address, education_level, department, session) 
    VALUES 
    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssssssssss",
        $full_name_en,
        $full_name_bn,
        $dob,
        $student_id,
        $religion,
        $blood_group,
        $gender,
        $email,
        $hashed_password,
        $phone,
        $profile_picture,
        $father_name,
        $mother_name,
        $present_address,
        $permanent_address,
        $education_level,
        $department,
        $session
    );

    if ($stmt->execute()) {
        echo "<h3 style='color:green;'>Registration Successful!</h3>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
