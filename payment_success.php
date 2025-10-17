<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    die("❌ Your cart is empty. <a href='index.php'>Shop Now</a>");
}

$user_id    = intval($_SESSION['user_id']);
$method     = $_POST['method'] ?? $_GET['method'] ?? 'Unknown';
$payment_id = $_POST['payment_id'] ?? $_GET['payment_id'] ?? null;

// Always mark as Paid for UPI/PayPal/COD
$status = "Paid";

// Get shipping info
$name    = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$contact = trim($_POST['contact'] ?? '');

// Step 0: Calculate total from cart
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $variant_id = intval($item['variant_id']);
    $qty        = max(1, intval($item['qty']));
    $variant    = $conn->query("SELECT price FROM product_variants WHERE id=$variant_id")->fetch_assoc();
    $total_amount += $qty * $variant['price'];
}

// Override amount if provided via form
$amount = $_POST['amount'] ?? $_GET['amount'] ?? $total_amount;

// Step 1: Insert main order
$stmt = $conn->prepare("
    INSERT INTO orders (
        user_id, total_amount, payment_status, payment_method, payment_id,
        shipping_name, shipping_address, shipping_contact, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param(
    "idssssss",
    $user_id,
    $amount,
    $status,
    $method,
    $payment_id,
    $name,
    $address,
    $contact
);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Step 2: Insert each cart item and update stock
foreach ($_SESSION['cart'] as $item) {
    $product_id = intval($item['product_id']);
    $variant_id = intval($item['variant_id']);
    $qty        = max(1, intval($item['qty']));

    $variant = $conn->query("SELECT price, stock FROM product_variants WHERE id=$variant_id")->fetch_assoc();
    $subtotal = $qty * $variant['price'];

    $stmt_item = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, variant_id, quantity, price, subtotal)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt_item->bind_param(
        "iiiiid",
        $order_id,
        $product_id,
        $variant_id,
        $qty,
        $variant['price'],
        $subtotal
    );
    $stmt_item->execute();
    $stmt_item->close();

    // Update stock safely
    $new_stock = max(0, $variant['stock'] - $qty);
    $conn->query("UPDATE product_variants SET stock=$new_stock WHERE id=$variant_id");
}

// Step 3: Clear cart
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success | ViewWear</title>
    <style>
        body { 
            font-family: 'Poppins', Arial, sans-serif; 
            background: #f8f9fa; 
            text-align: center; 
            padding: 40px; 
            color: #333; 
        }
        h2 { color: #28a745; margin-bottom: 10px; }
        p { margin: 5px 0; }
        a {
            display: inline-block;
            margin: 12px 10px;
            padding: 10px 20px;
            background: #000;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover { background: #444; }
        .box {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            display: inline-block;
            text-align: left;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>🎉 Order Placed Successfully!</h2>
        <p>Payment Method: <b><?= htmlspecialchars($method) ?></b></p>
        <p>Total Amount: <b>₹<?= htmlspecialchars($amount) ?></b></p>
        <?php if($payment_id){ ?>
            <p>Payment ID: <?= htmlspecialchars($payment_id) ?></p>
        <?php } ?>

        <h3>Shipping Details:</h3>
        <p>
            <b>Name:</b> <?= htmlspecialchars($name) ?><br>
            <b>Address:</b> <?= nl2br(htmlspecialchars($address)) ?><br>
            <b>Contact:</b> <?= htmlspecialchars($contact) ?>
        </p>

        <div style="text-align:center; margin-top:20px;">
            <a href="user/invoice.php?order_id=<?= $order_id ?>" target="_blank">📄 Download Invoice</a>
            <a href="index.php">🏠 Back to Home</a>
        </div>
    </div>
</body>
</html>
