<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for this user
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders | ViewWear</title>
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background:#fafafa; margin:0; padding:0; }
        h2 { text-align:center; margin:20px 0; font-size:26px; color:#222; }
        table { border-collapse: collapse; width:90%; margin:20px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        th, td { border:1px solid #ddd; padding:12px; text-align:center; font-size:14px; vertical-align:top; }
        th { background:#333; color:#fff; font-size:15px; }
        tr:hover { background:#f9f9f9; }
        .status-pending { color:red; font-weight:bold; }
        .status-paid { color:green; font-weight:bold; }
        a.invoice-link { text-decoration:none; color:#007BFF; font-weight:bold; }
        a.invoice-link:hover { text-decoration:underline; }
        ul { list-style: none; padding: 0; margin: 0; }
        ul li { text-align:left; }
    </style>
</head>
<body>
    <h2>📦 My Orders</h2>

    <?php if ($orders->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Products</th>
                <th>Total</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Invoice</th>
            </tr>
            <?php while($order = $orders->fetch_assoc()) { ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td>
                        <ul>
                        <?php
                            // fetch products for this order from order_items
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
                    <td><?= $order['payment_method'] ?></td>
                    <td class="status-paid">Paid</td>
                    <td><?= $order['created_at'] ?></td>
                    <td><a class="invoice-link" href="invoice.php?order_id=<?= $order['id'] ?>" target="_blank">📄 Download</a></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center; font-size:16px; margin-top:40px;">You have not placed any orders yet.</p>
    <?php } ?>
</body>
</html>
