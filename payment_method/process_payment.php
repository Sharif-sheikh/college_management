<?php
include 'database.php';

$student_id = $_POST['student_id'];
$amount = $_POST['amount'];

$sql = "INSERT INTO payment (student_id, amount, status) VALUES ('$student_id', '$amount', 'Successful')";

if($conn->query($sql)){
    echo "Payment Successful!<br>";
    echo "<a href='check_payment_status.php?student_id=$student_id'>Check Payment Status</a>";
} else {
    echo "Payment Failed: " . $conn->error;
}
?>
