<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Add new worker
if (isset($_POST['submit'])) {
    $name = $_POST['name'];

    $sql = "INSERT INTO workers (name) VALUES ('$name')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Worker added successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Fetch all workers
$workers = $conn->query("SELECT * FROM workers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/forms.css">
    <style>
        table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #ddd; }
        th { background:#333; color:#fff; }
        tr:hover { background:#f5f5f5; }
        h2 { margin-top:20px; }
    </style>
</head>
<body>
    <h2>Add Worker</h2>
    <form method="post">
        Worker Name: <input type="text" name="name" required>
        <button type="submit" name="submit">Add Worker</button>
    </form>
    <hr>
    <h2>All Workers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>
        <?php while($row = $workers->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
