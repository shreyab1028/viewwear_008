<?php
session_start();
include("../db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin_username = $_SESSION['admin'];

// Fetch current admin details
$result = $conn->query("SELECT * FROM admin WHERE username='$admin_username'");
$admin = $result->fetch_assoc();

// Update Username
if (isset($_POST['update_username'])) {
    $new_username = $conn->real_escape_string($_POST['username']);

    if (!empty($new_username)) {
        $conn->query("UPDATE admin SET username='$new_username' WHERE username='$admin_username'");
        $_SESSION['admin'] = $new_username; // update session with new username
        $success = "✅ Username updated successfully!";
        $admin['username'] = $new_username;
    } else {
        $error = "❌ Username cannot be empty.";
    }
}

// Update Password
if (isset($_POST['update_password'])) {
    $old     = md5($_POST['old_password']);
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $res = $conn->query("SELECT password FROM admin WHERE username='$admin_username'");
    $row = $res->fetch_assoc();

    if ($row['password'] !== $old) {
        $error = "❌ Old password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "❌ New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "❌ New passwords do not match.";
    } else {
        $hashed = md5($new);
        $conn->query("UPDATE admin SET password='$hashed' WHERE username='$admin_username'");
        $success = "✅ Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile | ViewWear</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background:#f4f6f9; margin:0; padding:20px; }
        .container { max-width:650px; margin:40px auto; padding:25px; background:#fff; border-radius:12px; 
                     box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:25px; font-size:26px; color:#333; }
        .profile-view { background:#fafafa; padding:15px; border:1px solid #ddd; border-radius:8px; margin-bottom:25px; }
        .profile-view p { margin:8px 0; font-size:16px; }
        form { display:flex; flex-direction:column; gap:15px; margin-bottom:30px; }
        label { font-weight:600; color:#444; }
        input { padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
        .btn { padding:10px; background:#000; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:500; }
        .btn:hover { background:#333; }
        .msg { text-align:center; margin:10px 0; font-weight:500; }
        .error { color:red; }
        .success { color:green; }
        .section-title { font-size:18px; margin:20px 0 10px; border-bottom:2px solid #f8e9a1; padding-bottom:5px; }
        .logout-btn { display:inline-block; text-decoration:none; background:#000; color:#fff; padding:10px 20px; 
                      border-radius:6px; font-weight:500; }
        .logout-btn:hover { background:#333; }
    </style>
</head>
<body>
    <div class="container">
        <h2>👑 Admin Profile</h2>

        <!-- Profile View -->
        <div class="profile-view">
            <p><b>Username:</b> <?= htmlspecialchars($admin['username']) ?></p>
        </div>

        <?php if (isset($error)) { echo "<p class='msg error'>$error</p>"; } ?>
        <?php if (isset($success)) { echo "<p class='msg success'>$success</p>"; } ?>

        <!-- Edit Username -->
        <div class="section-title">Edit Username</div>
        <form method="post">
            <label>New Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($admin['username'] ?? '') ?>" required>
            <button type="submit" name="update_username" class="btn">💾 Update Username</button>
        </form>

        <!-- Change Password -->
        <div class="section-title">Change Password</div>
        <form method="post">
            <label>Old Password:</label>
            <input type="password" name="old_password" required>

            <label>New Password:</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="update_password" class="btn">🔑 Update Password</button>
        </form>

        <!-- Logout -->
        <div style="text-align:center; margin-top:20px;">
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
