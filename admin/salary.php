<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle salary calculation
if (isset($_POST['submit'])) {
    $worker_id = $_POST['worker_id'];

    // Pieces per day
    $day1 = $_POST['day1'];
    $day2 = $_POST['day2'];
    $day3 = $_POST['day3'];
    $day4 = $_POST['day4'];
    $day5 = $_POST['day5'];
    $day6 = $_POST['day6'];
    $day7 = $_POST['day7'];

    // Calculate salary (40 Rs per piece)
    $total = ($day1*40) + ($day2*40) + ($day3*40) + ($day4*40) + ($day5*40) + ($day6*40) + ($day7*40);

    // Insert into DB
    $sql = "INSERT INTO worker_salary (worker_id, day1, day2, day3, day4, day5, day6, day7, total_salary, status) 
        VALUES ('$worker_id','$day1','$day2','$day3','$day4','$day5','$day6','$day7','$total','Pending')";
    $conn->query($sql);

    echo "<p style='color:green;'>✅ Salary calculated and saved for worker!</p>";
}

// Get worker list for dropdown
$workers = $conn->query("SELECT * FROM workers");

// Mark salary as Paid
if (isset($_GET['mark_paid'])) {
    $id = $_GET['mark_paid'];
    $conn->query("UPDATE worker_salary SET status='Paid' WHERE id='$id'");
    header("Location: salary.php"); // refresh to avoid repeat action
    exit();
}

// Get salary history with worker names
$salary_history = $conn->query("
    SELECT ws.*, w.name 
    FROM worker_salary ws
    JOIN workers w ON ws.worker_id = w.id
    ORDER BY ws.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/forms.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:20px; background:#f9f9f9; }
        h2 { margin-top:20px; }
        form { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); max-width:500px; }
        form input, form select, form button { margin:8px 0; padding:8px; width:100%; border:1px solid #ccc; border-radius:5px; }
        form button { background:#28a745; color:#fff; font-weight:bold; cursor:pointer; border:none; }
        form button:hover { background:#218838; }
        table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; text-align:center; border-bottom:1px solid #ddd; }
        th { background:#333; color:#fff; }
        tr:hover { background:#f5f5f5; }
        .status-pending { color:red; font-weight:bold; }
        .status-paid { color:green; font-weight:bold; }
        a { color:#007bff; text-decoration:none; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h2>Worker Salary Calculator</h2>
    <form method="post">
        <label>Worker:</label>
        <select name="worker_id" required>
            <?php while($w = $workers->fetch_assoc()) { ?>
                <option value="<?= $w['id'] ?>"><?= $w['name'] ?></option>
            <?php } ?>
        </select>

        <label>Day1 (pieces):</label> <input type="number" name="day1" required>
        <label>Day2 (pieces):</label> <input type="number" name="day2" required>
        <label>Day3 (pieces):</label> <input type="number" name="day3" required>
        <label>Day4 (pieces):</label> <input type="number" name="day4" required>
        <label>Day5 (pieces):</label> <input type="number" name="day5" required>
        <label>Day6 (pieces):</label> <input type="number" name="day6" required>
        <label>Day7 (pieces):</label> <input type="number" name="day7" required>

        <button type="submit" name="submit">💰 Calculate Salary</button>
    </form>

    <hr>
    <h2>Salary History</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Worker Name</th>
            <th>Day1</th><th>Day2</th><th>Day3</th><th>Day4</th><th>Day5</th><th>Day6</th><th>Day7</th>
            <th>Total Salary (₹)</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = $salary_history->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['day1'] ?></td>
            <td><?= $row['day2'] ?></td>
            <td><?= $row['day3'] ?></td>
            <td><?= $row['day4'] ?></td>
            <td><?= $row['day5'] ?></td>
            <td><?= $row['day6'] ?></td>
            <td><?= $row['day7'] ?></td>
            <td><b>₹<?= $row['total_salary'] ?></b></td>
            <td><?= $row['entry_date'] ?></td>
            <td class="<?= ($row['status']=='Pending') ? 'status-pending' : 'status-paid'; ?>">
                <?= $row['status'] ?>
            </td>
            <td>
                <?php if ($row['status'] == 'Pending') { ?>
                    <a href="salary.php?mark_paid=<?= $row['id'] ?>">Mark as Paid</a>
                <?php } else { ?>
                    ✔ Paid
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
