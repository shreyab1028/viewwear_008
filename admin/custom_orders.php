<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['mark_done'])) {
    $id = $_GET['mark_done'];
    $conn->query("UPDATE custom_orders SET status='Completed' WHERE id='$id'");
    header("Location: custom_orders.php"); 
    exit();
}

$result = $conn->query("SELECT * FROM custom_orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Custom Orders - Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:20px; background:#f9f9f9; }
        h2 { margin:20px 0; }
        table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; text-align:center; border-bottom:1px solid #ddd; vertical-align:middle; }
        th { background:#333; color:#fff; }
        tr:hover { background:#f5f5f5; }
        img { border-radius:6px; border:1px solid #ccc; }
        .status-pending { color:red; font-weight:bold; }
        .status-completed { color:green; font-weight:bold; }
        a { color:#007bff; text-decoration:none; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h2>Custom Orders</h2>
    <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Mobile</th>
          <th>Email</th>
          <th>Fabric</th>
          <th>Description</th>
          <th>Shoulder</th>
          <th>Chest</th>
          <th>Waist</th>
          <th>Hips</th>
          <th>Size</th>
          <th>Image</th>
          <th>Date</th>
          <th>Status</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['mobile'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['fabric'] ?></td>
          <td><?= $row['description'] ?></td>
          <td><?= $row['shoulder'] ?></td>
          <td><?= $row['chest'] ?></td>
          <td><?= $row['waist'] ?></td>
          <td><?= $row['hips'] ?></td>
          <td><?= $row['size'] ?></td>
          <td>
        <?php if (!empty($row['custom_image'])) { ?>
        <a href="../<?= $row['custom_image'] ?>" download>
            <img src="../<?= $row['custom_image'] ?>" width="100">
        </a>
        <?php } else { ?>
        No Image
        <?php } ?>
        </td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <?php if ($row['status'] == 'Pending') { ?>
                <span class="status-pending">Pending</span><br>
                <a href="custom_orders.php?mark_done=<?= $row['id'] ?>">Mark as Completed</a>
            <?php } else { ?>
                <span class="status-completed">✔ Completed</span>
            <?php } ?>
          </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
