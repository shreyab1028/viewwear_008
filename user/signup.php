<?php
include("../db.php");

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    // Validations
    if (strlen($username) < 6) {
        echo "❌ Username must be at least 6 characters.";
    } elseif (strlen($password) < 6 || !preg_match('/[0-9]/', $password)) {
        echo "❌ Password must be at least 6 characters and contain a number.";
    } elseif ($password !== $confirm) {
        echo "❌ Passwords do not match.";
    } else {
        // Check if mobile OR email already exists
        $check = $conn->query("SELECT * FROM users WHERE mobile='$mobile' OR email='$email'");
        if ($check->num_rows > 0) {
            echo "❌ Mobile number or Email already registered. Please login instead.";
        } else {
            $hashed = md5($password);
            $sql = "INSERT INTO users (name, username, password, mobile, email) 
                    VALUES ('$name','$username','$hashed','$mobile','$email')";
            if ($conn->query($sql)) {
                echo "✅ Signup successful. <a href='login.php'>Login here</a>";
            } else {
                echo "❌ Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../assets/css/forms.css"></head>
<body>
<h2>Signup</h2>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    Confirm Password: <input type="password" name="confirm_password" required><br>
    Mobile: <input type="number" name="mobile" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit" name="signup">Sign Up</button>
</form>
</body>
</html>
