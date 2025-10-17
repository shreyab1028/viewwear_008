<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle profile update
if (isset($_POST['update'])) {
    $name   = $conn->real_escape_string($_POST['name']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $email  = $conn->real_escape_string($_POST['email']);

    $check = $conn->query("SELECT id FROM users WHERE (email='$email' OR mobile='$mobile') AND id!='$user_id'");
    if ($check->num_rows > 0) {
        $error = "❌ Email or Mobile already in use by another account.";
    } else {
        $conn->query("UPDATE users SET name='$name', mobile='$mobile', email='$email' WHERE id='$user_id'");
        $success = "✅ Profile updated successfully!";
    }
}

// Handle password update
if (isset($_POST['change_password'])) {
    $old     = md5($_POST['old_password']);
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $res = $conn->query("SELECT password FROM users WHERE id='$user_id'");
    $row = $res->fetch_assoc();

    if ($row['password'] !== $old) {
        $error = "❌ Old password is incorrect.";
    } elseif (strlen($new) < 6 || !preg_match('/[0-9]/', $new)) {
        $error = "❌ New password must be at least 6 characters long and contain a number.";
    } elseif ($new !== $confirm) {
        $error = "❌ New passwords do not match.";
    } else {
        $hashed = md5($new);
        $conn->query("UPDATE users SET password='$hashed' WHERE id='$user_id'");
        $success = "✅ Password changed successfully!";
    }
}

// Fetch user data
$result = $conn->query("SELECT name, username, mobile, email FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile | ViewWear</title>
    <style>
        body { font-family: 'Poppins', sans-serif; margin:0; padding:0; background:#fafafa; }
        .container { max-width:700px; margin:40px auto; padding:20px; background:#fff;
                     border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:25px; color:#222; font-size:28px; }
        .profile-box { display:flex; align-items:center; gap:20px; margin-bottom:25px; }
        .avatar { width:100px; height:100px; border-radius:50%; background:#f8e9a1; 
                  display:flex; align-items:center; justify-content:center;
                  font-size:36px; font-weight:bold; color:#333; }
        form { display:flex; flex-direction:column; gap:15px; margin-bottom:30px; }
        label { font-weight:600; color:#555; margin-bottom:5px; }
        input { padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
        .btn { padding:10px 18px; background:#000; color:#fff; border:none; border-radius:6px; cursor:pointer; text-decoration: none; display: inline-block;  text-align: center;}
        .btn:hover { background:#333; }
        .msg { text-align:center; margin:10px 0; font-weight:500; }
        .error { color:red; }
        .success { color:green; }
        .section-title { font-size:20px; margin:20px 0 10px; border-bottom:2px solid #f8e9a1; padding-bottom:5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>👤 My Profile</h2>

        <div class="profile-box">
            <div class="avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
            <div>
                <p><b>Username:</b> <?= htmlspecialchars($user['username']) ?></p>
            </div>
        </div>

        <?php if (isset($error)) { echo "<p class='msg error'>$error</p>"; } ?>
        <?php if (isset($success)) { echo "<p class='msg success'>$success</p>"; } ?>

        <!-- Profile Update -->
        <div class="section-title">Edit Profile</div>
        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label>Mobile:</label>
            <input type="text" name="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <button type="submit" name="update" class="btn">💾 Update Profile</button>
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

            <button type="submit" name="change_password" class="btn">🔑 Update Password</button>
        </form>

        <div style="text-align:center; margin-top:20px;">
            <a href="logout.php" class="btn">🚪Logout</a>
        </div>
    </div>
</body>
</html>
