<?php include 'database.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Status</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<h2>Check Payment Status</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" value="<?php echo $_GET['student_id'] ?? ''; ?>" required>
    <input type="submit" name="check_pay" value="Check">
</form>

<?php
if(isset($_POST['check_pay'])) {
    $student_id = $_POST['student_id'];

    $sql = "SELECT * FROM payment WHERE student_id='$student_id'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo "<p><b>Your payment is successful!</b></p>";
    } else {
        echo "<p><b>Payment is not done yet.</b></p>";
        echo "<a href='payment.php?student_id=$student_id'>Proceed to Payment</a>";
    }
}
?>
</body>
</html>
