<?php 
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch all orders with user info
$result = $conn->query("SELECT o.*, u.name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Orders - Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:20px; background:#f9f9f9; }
        h2 { margin:20px 0; }
        table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; text-align:center; border-bottom:1px solid #ddd; vertical-align:top; }
        th { background:#333; color:#fff; }
        tr:hover { background:#f5f5f5; }
        .status-paid { color:green; font-weight:bold; }
        a.invoice { text-decoration:none; color:#007BFF; font-weight:bold; }
        ul { list-style:none; padding:0; margin:0; text-align:left; }
        ul li { margin-bottom:3px; }
    </style>
</head>
<body>
    <h2>Customer Orders</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Products</th>
            <th>Total</th>
            <th>Status</th>
            <th>Method</th>
            <th>Date</th>
            <th>Invoice</th>
        </tr>
        <?php while($order = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['name']) ?></td>
            <td>
                <ul>
                <?php
                    $items = $conn->query("SELECT oi.*, p.title 
                                           FROM order_items oi 
                                           JOIN products p ON oi.product_id = p.id 
                                           WHERE oi.order_id = ".$order['id']);
                    while($item = $items->fetch_assoc()) {
                        echo "<li>".htmlspecialchars($item['title'])." (x".$item['quantity'].")</li>";
                    }
                ?>
                </ul>
            </td>
            <td>₹<?= $order['total_amount'] ?></td>
            <td>
                <span class="status-paid">Paid</span>
            </td>
            <td><?= $order['payment_method'] ?></td>
            <td><?= $order['created_at'] ?></td>
            <td><a class="invoice" href="../user/invoice.php?order_id=<?= $order['id'] ?>" target="_blank">📄 View</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
