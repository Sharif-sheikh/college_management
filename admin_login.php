<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']); // must match DB

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if($result->num_rows == 1){
        $_SESSION['admin'] = $username;
        header("Location: admin_panel.php");
        exit;
    } else {
        $error = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | College Notice System</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #003366, #00509e);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-container {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        width: 350px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        text-align: center;
        animation: fadeIn 1s ease;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #003366;
    }

    .input-group {
        position: relative;
        width: 90%;
        margin: 10px auto;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
    }

    .login-container input:focus {
        border-color: #00509e;
        box-shadow: 0 0 5px #00509e;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #555;
    }

    .login-container button {
        width: 95%;
        padding: 12px;
        margin-top: 15px;
        background: #00509e;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-container button:hover {
        background: #003366;
    }

    .error {
        margin-top: 15px;
        color: red;
        font-weight: bold;
        background: #ffe5e5;
        padding: 10px;
        border-radius: 8px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
    <div class="login-container">
        <h2>🔑 Admin Login</h2>
        <form method="post">
            <div class="input-group">
                <input type="text" name="username" placeholder="👤 Username" required>
            </div>
            <div class="input-group">
                <input type="password" id="password" name="password" placeholder="🔒 Password" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
    </div>

<script>
function togglePassword() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.querySelector(".toggle-password");

    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.textContent = "🙈"; // Hide mode
    } else {
        passwordField.type = "password";
        toggleIcon.textContent = "👁️"; // Show mode
    }
}
</script>
</body>
</html>
