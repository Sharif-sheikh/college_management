<?php include 'database.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Form Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Check Form Fill-up Status</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" required>
    <input type="submit" name="check" value="Check">
</form>

<?php
if(isset($_POST['check'])) {
    $student_id = $_POST['student_id'];

    $sql = "SELECT * FROM form_fillup WHERE student_id='$student_id'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo "<p><b>You have filled up the form successfully.</b></p>";
        echo "<a href='check_payment_status.php?student_id=$student_id'>Now proceed to payment</a>";
    } else {
        echo "<p><b>You did not fill up the form.</b></p>";
        echo "<a href='form_fillup.html'>Click here to fill-up the form</a>";
    }
}
?>
</body>
</html>
