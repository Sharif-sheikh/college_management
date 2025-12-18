<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

include 'db.php';

// Check which section is selected
$section = isset($_GET['section']) ? $_GET['section'] : "";

// ================= NOTICE SECTION =================
if($section == "notice"){
    // Add Notice
    if(isset($_POST['add_notice'])){
        $title = $_POST['title'];
        $date = $_POST['date'];
        $file_name = time() . "_" . basename($_FILES['file']['name']); // unique filename
        $file_tmp  = $_FILES['file']['tmp_name'];
        $target_dir = "uploads/";
        move_uploaded_file($file_tmp, $target_dir.$file_name);

        $stmt = $conn->prepare("INSERT INTO notices (notice_date, notice_title, notice_file) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $date, $title, $file_name);
        $stmt->execute();
        $stmt->close();

        echo "<p style='color:green;'>Notice added successfully!</p>";
    }

    // Delete Notice
    if(isset($_GET['delete'])){
        $id = intval($_GET['delete']);
        $file_query = $conn->query("SELECT notice_file FROM notices WHERE id=$id");
        if($file_query && $file_query->num_rows > 0){
            $file_row = $file_query->fetch_assoc();
            @unlink("uploads/".$file_row['notice_file']);
        }
        $conn->query("DELETE FROM notices WHERE id=$id");
        echo "<p style='color:red;'>Notice deleted successfully!</p>";
    }

    $notices = $conn->query("SELECT * FROM notices ORDER BY notice_date DESC");
}

// ================= RESULT SECTION =================
if($section == "result"){
    // Upload Excel (admin)
    if(isset($_POST['upload_result'])){
        $file_name = time() . "_" . basename($_FILES['result_file']['name']); // unique filename
        $file_tmp  = $_FILES['result_file']['tmp_name'];
        $target_dir = "results/";

        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        move_uploaded_file($file_tmp, $target_dir.$file_name);

        // Save filename to DB
        $stmt = $conn->prepare("INSERT INTO result_files (file_name, uploaded_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $file_name);
        $stmt->execute();
        $stmt->close();

        echo "<p style='color:green;'>Result file uploaded successfully!</p>";
    }

    $results = $conn->query("SELECT * FROM result_files ORDER BY uploaded_at DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; }
        .menu a { margin-right:20px; font-weight:bold; }
        table { border-collapse: collapse; width:100%; margin-top:20px; }
        table, th, td { border:1px solid #000; padding:8px; text-align:center; }
        th { background:#f0f0f0; }
        form { margin-top:20px; }
    </style>
</head>
<body>

<h2>Admin Dashboard</h2>
<a href="logout.php">Logout</a>
<hr>

<!-- Dashboard Menu -->
<div class="menu">
    <a href="admin_panel.php?section=notice">📢 Manage Notices</a> | 
    <a href="admin_panel.php?section=result">📊 Manage Results</a>
</div>
<hr>

<?php if($section == "notice"){ ?>
    <h3>Notice Panel</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Notice Title" required>
        <input type="date" name="date" required>
        <input type="file" name="file" accept=".pdf" required>
        <button type="submit" name="add_notice">Add Notice</button>
    </form>
    <table>
        <tr>
            <th>Date</th>
            <th>Notice Title</th>
            <th>View</th>
            <th>Download</th>
            <th>Action</th>
        </tr>
        <?php while($row = $notices->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['notice_date']; ?></td>
            <td><?php echo $row['notice_title']; ?></td>
            <td><a href="uploads/<?php echo $row['notice_file']; ?>" target="_blank">View</a></td>
            <td><a href="uploads/<?php echo $row['notice_file']; ?>" download>Download</a></td>
            <td><a href="admin_panel.php?section=notice&delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this notice?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>

<?php } elseif($section == "result"){ ?>
    <h3>Result Panel</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="result_file" accept=".xlsx,.xls" required>
        <button type="submit" name="upload_result">Upload Result</button>
    </form>

    <h4>Uploaded Result Files</h4>
    <table>
        <tr>
            <th>File</th>
            <th>Uploaded At</th>
        </tr>
        <?php while($row = $results->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['file_name']; ?></td>
            <td><?php echo $row['uploaded_at']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <p><b>Note for Admin:</b> Students will not download the Excel directly.  
    They will use <code>student_result.php</code> to search their results by ID, Session, Level, Department, and Captcha.</p>

<?php } else { ?>
    <h3>Welcome Admin!</h3>
    <p>Please choose an option above to manage notices or results.</p>
<?php } ?>

</body>
</html>