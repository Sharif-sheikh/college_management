<!DOCTYPE html>
<html>
<head>
    <title>Make Payment</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<?php $sid = $_GET['student_id']; ?>

<h2>Payment Page</h2>
<p>Student ID: <b><?php echo $sid; ?></b></p>

<form action="process_payment.php" method="post">
    <input type="hidden" name="student_id" value="<?php echo $sid; ?>">
    Amount: <input type="number" name="amount" value="500" required><br><br>
    <input type="submit" value="Pay Now">
</form>

</body>
</html>
