<?php
session_start();
include 'db.php';

$foundResults = [];
$error = "";

// Captcha verification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['studentID']);
    $session    = trim($_POST['session']);
    $level      = trim($_POST['level']);
    $department = trim($_POST['department']);
    $captcha_in = trim($_POST['captchaInput']);
    $captcha_gen = $_SESSION['captcha'];

    if ($captcha_in !== $captcha_gen) {
        $error = "Captcha does not match!";
    } else {
        // Latest result CSV
        $query = $conn->query("SELECT file_name FROM result_files ORDER BY uploaded_at DESC LIMIT 1");
        if ($query && $query->num_rows > 0) {
            $row = $query->fetch_assoc();
            $filePath = "results/" . $row['file_name'];

            if (file_exists($filePath)) {
                // Open CSV file
                if (($handle = fopen($filePath, "r")) !== false) {
                    $headers = fgetcsv($handle); // First row as header

                    while (($dataRow = fgetcsv($handle)) !== false) {
                        $data = array_combine($headers, $dataRow);

                        if (
                            strtolower(trim($data['Student_ID'])) == strtolower($student_id) &&
                            strtolower(trim($data['Session'])) == strtolower($session) &&
                            strtolower(trim($data['Level'])) == strtolower($level) &&
                            strtolower(trim($data['Department'])) == strtolower($department)
                        ) {
                            $foundResults[] = $data;
                        }
                    }
                    fclose($handle);
                } else {
                    $error = "Cannot open CSV file.";
                }
            } else {
                $error = "Result file not found.";
            }
        } else {
            $error = "No result file uploaded yet.";
        }
    }
}

// Generate captcha
function generateCaptcha($length = 5) {
    $chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $captcha = "";
    for ($i = 0; $i < $length; $i++) {
        $captcha .= $chars[rand(0, strlen($chars)-1)];
    }
    $_SESSION['captcha'] = $captcha;
    return $captcha;
}
$captchaText = generateCaptcha();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check Student Result</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f7fa; padding-top: 60px; }
    .result-form { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    .captcha { font-weight: bold; font-size: 20px; letter-spacing: 3px; background: #f1f3f5; padding: 8px 14px; border-radius: 5px; display: inline-block; }
    .result-table { margin-top: 30px; }
  </style>
</head>
<body class="container">

<h2 class="text-center mb-4">Check Your Examination Result</h2>
<div class="result-form">
  <form method="POST">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label"><b>Student ID</b></label>
        <input type="text" name="studentID" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label"><b>Education Level</b></label>
        <select name="level" class="form-select" required>
          <option value="">-- Select Level --</option>
          <option value="HSC">HSC</option>
          <option value="Degree">Degree</option>
          <option value="Honours">Honours</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label"><b>Department</b></label>
        <select name="department" class="form-select" required>
          <option value="">-- Select Department --</option>
          <option value="Science">Science</option>
          <option value="Computer Science">Computer Science</option>
          <option value="Arts">Arts</option>
          <option value="Commerce">Commerce</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label"><b>Session</b></label>
        <select name="session" class="form-select" required>
          <option value="">-- Select Session --</option>
          <option>2022-2023</option>
          <option>2023-2024</option>
          <option>2024-2025</option>
          <option>2025-2026</option>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label"><b>Captcha Verification</b></label><br>
        <span class="captcha"><?php echo $captchaText; ?></span>
        <input type="text" name="captchaInput" class="form-control mt-2" placeholder="Enter captcha" required>
      </div>
    </div>
    <div class="text-center mt-4">
      <button type="submit" class="btn btn-primary">Find Result</button>
    </div>
  </form>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-danger mt-4"><?php echo $error; ?></div>
<?php endif; ?>

<?php if(!empty($foundResults)): ?>
  <div class="result-table">
    <h4>Result for <?php echo htmlspecialchars($student_id); ?></h4>
    <table class="table table-bordered">
      <tr>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Marks</th>
        <th>Grade</th>
        <th>GPA</th>
      </tr>
      <?php foreach($foundResults as $res): ?>
        <tr>
          <td><?php echo htmlspecialchars($res['Course_Code']); ?></td>
          <td><?php echo htmlspecialchars($res['Course_Name']); ?></td>
          <td><?php echo htmlspecialchars($res['Marks']); ?></td>
          <td><?php echo htmlspecialchars($res['Grade']); ?></td>
          <td><?php echo htmlspecialchars($res['GPA']); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php elseif($_SERVER["REQUEST_METHOD"] == "POST" && empty($foundResults) && empty($error)): ?>
  <div class="alert alert-warning mt-4">No result found for given details.</div>
<?php endif; ?>

</body>
</html>
