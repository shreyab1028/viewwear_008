<?php
ini_set('session.cookie_path', '/');
session_start();
include("../db.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: ../index.php");
    } else {
        echo "❌ Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0; display:flex; justify-content:center; align-items:center; height:100vh; flex-direction:column; }
        h2 { margin-bottom:20px; color:#222; }
        form { background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); width:300px; text-align:center; }
        form input { width:90%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px; font-size:14px; }
        form button { width:95%; padding:12px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; font-size:16px; font-weight:600; transition:0.3s; }
        form button:hover { background:#0056b3; }
        .signup-text { margin-top:15px; font-size:14px; color:#333; text-align:center; }
        .signup-text a { color:#007bff; text-decoration:none; font-weight:600; }
        .signup-text a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h2>User Login</h2>
    <form method="post">
        Enter Username: <input type="text" name="username" required><br>
        Enter Password: <input type="password" name="password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p class="signup-text">Don’t have an account? <a href="signup.php">Signup</a></p>
</body>
</html>

