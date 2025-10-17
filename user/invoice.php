<?php
session_start();
include("../db.php");

if (!isset($_GET['order_id'])) {
    die("❌ Order not found");
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'] ?? null;
$is_admin = isset($_SESSION['admin']); //  detect admin login

// Fetch order details
$sql = "SELECT oi.*, p.title, p.images, v.size, v.color, v.price, 
               o.payment_method, o.payment_status, o.payment_id, o.user_id,
               o.shipping_name, o.shipping_address, o.shipping_contact, o.created_at,
               u.name AS user_name, u.email, u.mobile
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        JOIN products p ON oi.product_id = p.id
        JOIN product_variants v ON oi.variant_id = v.id
        JOIN users u ON o.user_id = u.id
        WHERE oi.order_id = $order_id";

$result = $conn->query($sql);
if ($result->num_rows == 0) die("❌ No items found for this invoice");

$orders = [];
$grand_total = 0;
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
    $grand_total += $row['subtotal'];
}

$order = $orders[0];

// Access control (allow admin OR the correct user)
if (!$is_admin && $order['user_id'] != $user_id) {
    die("❌ You are not authorized to view this invoice.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice | ViewWear</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #fdfdfd; color:#333; }
        .invoice-box { max-width: 900px; margin: auto; padding: 20px; border: 1px solid #ddd; background: #fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #222; }
        .header { display:flex; justify-content: space-between; margin-bottom: 20px; align-items:center; }
        .header img { height:50px; }
        .details { margin-bottom: 20px; line-height:1.6; }
        table { width:100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; vertical-align: middle; }
        th { background:#f8f8f8; }
        td img { border-radius:4px; }
        .total { text-align:right; font-size:16px; font-weight:bold; }
        .footer { text-align:center; font-size:13px; color:#555; margin-top:20px; }
        .btn { background:#000; color:#fff; padding:10px 15px; border:none; cursor:pointer; border-radius:5px; }
        .btn:hover { background:#444; }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="header">
        <div>
            <h2>ViewWear Invoice</h2>
            <p>Invoice #: <?= $order_id ?><br>
            Date: <?= date("d-m-Y", strtotime($order['created_at'])) ?></p>
        </div>
        <img src="../assets/images/logo.jpg" alt="Logo">
    </div>

    <div class="details">
        <p><b>Billed To:</b><br>
        <?= htmlspecialchars($order['shipping_name'] ?: $order['user_name']) ?><br>
        <?= nl2br(htmlspecialchars($order['shipping_address'])) ?><br>
        <?= htmlspecialchars($order['shipping_contact'] ?: $order['mobile'] ?: 'N/A') ?></p>
    </div>

    <table>
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Size</th>
            <th>Color</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        <?php foreach ($orders as $o) { 
            $imgArray = array_filter(array_map('trim', explode(",", $o['images'])));
            $firstImg = $imgArray[0] ?? 'assets/images/no-image.png';
        ?>
        <tr>
            <td><img src="../<?= htmlspecialchars($firstImg) ?>" width="50"></td>
            <td><?= htmlspecialchars($o['title']) ?></td>
            <td><?= htmlspecialchars($o['size']) ?></td>
            <td><?= htmlspecialchars($o['color']) ?></td>
            <td><?= $o['quantity'] ?></td>
            <td>₹<?= number_format($o['price'], 2) ?></td>
            <td>₹<?= number_format($o['subtotal'], 2) ?></td>
        </tr>
        <?php } ?>
    </table>

    <p class="total">Grand Total: ₹<?= number_format($grand_total, 2) ?></p>
    <p>
        <b>Payment Method:</b> <?= htmlspecialchars($order['payment_method']) ?><br>
        <b>Payment Status:</b> <?= htmlspecialchars($order['payment_status']) ?><br>
        <?php if($order['payment_id']){ ?><b>Payment ID:</b> <?= htmlspecialchars($order['payment_id']) ?><?php } ?>
    </p>

    <button class="btn" onclick="window.print()">🖨 Print / 💾 Save as PDF</button>

    <div class="footer">
        Thank you for shopping with <b>ViewWear</b><br>
        This is a computer-generated invoice.
    </div>
</div>
</body>
</html>
