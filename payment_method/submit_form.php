<?php
// submit_form.php (Updated Version)

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Collect inputs from form
$student_id      = trim($_POST['student_id']);
$registration_no  = trim($_POST['registration_no']);
$full_name        = trim($_POST['full_name']);
$department       = trim($_POST['department']);
$session          = trim($_POST['session']);
$year             = trim($_POST['year']);
$exam_type        = trim($_POST['exam_type']);
$subject_list     = trim($_POST['subject_list']);
$exam_year        = isset($_POST['exam_year']) ? intval($_POST['exam_year']) : NULL;

// --- Photo upload section ---
$targetDir = "uploads/photos/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Check if photo uploaded
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    echo "<div class='container'><h2> Photo upload required.</h2></div>";
    exit;
}

$photoName = time() . "_" . basename($_FILES['photo']['name']);
$photoPath = $targetDir . $photoName;

if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath)) {
    echo "<div class='container'><h2> Photo upload failed.</h2></div>";
    exit;
}

// --- Check if student exists ---
$stmt = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<div class='container'>
            <h2> You are not registered yet</h2>
            <p>Student ID <strong>" . htmlspecialchars($student_id) . "</strong> not found.</p>
            <a href='../Login_Page/reg.html' class='btn'>Go to Registration</a>
          </div>";
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// --- Check if form already submitted by this student ---
$check = $conn->prepare("SELECT student_id FROM form_fillup WHERE student_id = ?");
$check->bind_param("s", $student_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<div class='container'>
            <h2 style='color:red;'>This person has already filled up the form</h2>
            <p>You cannot submit again.</p>
            <a href='form_fillup.html' class='btn'>Go Back</a>
          </div>";
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// ---- Now insert data because student has not submitted earlier ----
$ins = $conn->prepare("INSERT INTO form_fillup
 (student_id, registration_no, full_name, department, session, year, exam_type, subject_list, exam_year, photo)
 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$ins->bind_param("ssssssssis",
    $student_id,
    $registration_no,
    $full_name,
    $department,
    $session,
    $year,
    $exam_type,
    $subject_list,
    $exam_year,
    $photoPath
);

if ($ins->execute()) {
    $submission_id = $ins->insert_id;
    echo "<div class='container'>
            <h2>Form Submitted Successfully</h2>
            <p>Thank you, <strong>" . htmlspecialchars($full_name) . "</strong>.</p>

            <form method='POST' action='process_payment.php'>
              <input type='hidden' name='submission_id' value='" . $submission_id . "'>
              <button type='button' id='showPayment' class='btn'>Proceed to Payment</button>
            </form>

            <div id='paymentUI' style='display:none;margin-top:20px;'>
              <h3>Select Payment Method</h3>
              <form method='POST' action='process_payment.php'>
                <input type='hidden' name='submission_id' value='" . $submission_id . "'>
                <label><input type='radio' name='payment_method' value='Bkash' required> bKash</label><br>
                <label><input type='radio' name='payment_method' value='Nagad' required> Nagad</label><br>
                <label><input type='radio' name='payment_method' value='Rocket' required> Rocket</label><br>
                <button type='submit' class='btn' style='margin-top:10px;'>Pay Now</button>
              </form>
            </div>

            <script>
              document.getElementById('showPayment').addEventListener('click', function(){
                document.getElementById('paymentUI').style.display = 'block';
                this.style.display = 'none';
              });
            </script>
          </div>";
} else {
    echo "<div class='container'><h2>Submission Failed</h2><p>" . $ins->error . "</p></div>";
}

$ins->close();
$conn->close();
?>
