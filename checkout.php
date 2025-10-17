<?php
session_start();
include("db.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    die("❌ Your cart is empty. <a href='index.php'>Shop Now</a>");
}

// Fetch cart items and calculate total
$cart_items = [];
$total = 0;
foreach ($_SESSION['cart'] as $key => $itemData) {
    $product_id = intval($itemData['product_id']);
    $variant_id = intval($itemData['variant_id']);
    $qty = max(1, intval($itemData['qty'])); // minimum 1

    $sql = "SELECT p.id AS product_id, p.title, p.images, 
                   v.id AS variant_id, v.size, v.color, v.price
            FROM products p
            JOIN product_variants v ON v.product_id = p.id
            WHERE p.id=$product_id AND v.id=$variant_id";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        $row['qty'] = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $cart_items[] = $row;
        $total += $row['subtotal'];
    }
}

// USD conversion for PayPal
$conversion_rate = 82; // 1 USD = 82 INR
$usd_total = number_format($total / $conversion_rate, 2, '.', '');

// Fetch user info
$user_id = intval($_SESSION['user_id']);
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// PayPal Sandbox Client ID
$paypalClientId = "AVpsQMdoFhXiM1cWK4qFpwJ5jl9fWpwge6D7xXIlBF9GkxE5xsFKBFThVmvW5e9dgPEeM91qy9XLpuIR";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout | ViewWear</title>
    <script src="https://www.paypal.com/sdk/js?client-id=<?= $paypalClientId ?>&currency=USD"></script>
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; margin: 20px; background:#fafafa; }
        .checkout-box { max-width: 750px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background: #fff; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width:100%; border-collapse: collapse; margin-bottom: 20px; background:#fff; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#333; color:#fff; }
        .btn { display:block; width: 100%; padding: 12px; margin: 10px 0; font-size: 16px; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; }
        .btn-cod { background: #444; color: white; }
        .btn-cod:hover { background:#222; }
        .btn-paypal { background: #0070ba; color: white; border-radius:6px; padding:10px; text-align:center; cursor:pointer; }
        .section-title { margin-top: 30px; font-weight: bold; font-size: 18px; }
        .qr-container { text-align: center; margin: 20px 0; }
        #upi-qr { max-width: 250px; display: block; margin: auto; }
        .cod { text-align:center; margin: 20px 0; }
        .cod p { font-weight:bold; margin:10px 0; }
    </style>
</head>
<body>
<div class="checkout-box">
    <h2>Checkout</h2>

    <!-- Cart Summary -->
    <table>
        <tr>
            <th>Product</th><th>Size</th><th>Color</th><th>Qty</th><th>Price</th><th>Subtotal</th>
        </tr>
        <?php foreach($cart_items as $item) { ?>
        <tr>
            <td><?= htmlspecialchars($item['title'], ENT_QUOTES) ?></td>
            <td><?= htmlspecialchars($item['size'], ENT_QUOTES) ?></td>
            <td><?= htmlspecialchars($item['color'], ENT_QUOTES) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>₹<?= $item['price'] ?></td>
            <td>₹<?= $item['subtotal'] ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="5"><b>Total</b></td>
            <td><b>₹<?= $total ?></b></td>
        </tr>
    </table>

    <!-- Shipping Info Form -->
    <h3>Shipping Information</h3>
    <form id="shipping-form" action="payment_success.php" method="post">
        <input type="hidden" name="amount" value="<?= $total ?>">
        <input type="hidden" name="method" value="UPI" id="method-input">

        <!-- Send product details -->
        <?php foreach($cart_items as $i => $item) { ?>
            <input type="hidden" name="products[<?= $i ?>][product_id]" value="<?= $item['product_id'] ?>">
            <input type="hidden" name="products[<?= $i ?>][variant_id]" value="<?= $item['variant_id'] ?>">
            <input type="hidden" name="products[<?= $i ?>][title]" value="<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>">
            <input type="hidden" name="products[<?= $i ?>][size]" value="<?= htmlspecialchars($item['size'], ENT_QUOTES) ?>">
            <input type="hidden" name="products[<?= $i ?>][color]" value="<?= htmlspecialchars($item['color'], ENT_QUOTES) ?>">
            <input type="hidden" name="products[<?= $i ?>][price]" value="<?= $item['price'] ?>">
            <input type="hidden" name="products[<?= $i ?>][qty]" value="<?= $item['qty'] ?>">
        <?php } ?>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>
        <label>Address:</label><br>
        <textarea name="address" required></textarea><br><br>
        <label>Contact Number:</label><br>
        <input type="text" name="contact" required><br><br>

        <!-- UPI Option -->
        <div class="qr-container">
            <p><b>Scan QR to Pay via UPI:</b></p>
            <img id="upi-qr" src="assets/images/upi_qr.jpg" alt="UPI QR Code">
            <button type="submit" class="btn btn-cod" onclick="document.getElementById('method-input').value='UPI'">I have Paid via UPI</button>
        </div>

        <!-- COD Option -->
        <div class="cod">
            <p>OR</p>
            <button type="submit" class="btn btn-cod" onclick="document.getElementById('method-input').value='Cash on Delivery'">Cash on Delivery</button>
        </div>

        <!-- PayPal Option -->
        <div class="paypal" style="text-align:center;">
            <p><b>OR</b></p>
            <div id="paypal-button-container" class="btn-paypal"></div>
        </div>
    </form>
</div>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{ amount: { value: '<?= $usd_total ?>' } }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            const form = document.getElementById('shipping-form');

            // Set method as PayPal
            document.getElementById('method-input').value = 'PayPal';

            // Add PayPal Order ID
            const inputPaymentId = document.createElement('input');
            inputPaymentId.type = 'hidden';
            inputPaymentId.name = 'payment_id';
            inputPaymentId.value = data.orderID;
            form.appendChild(inputPaymentId);

            form.submit();
        });
    },
    onError: function(err) {
        console.error(err);
        alert('Payment could not be processed.');
    }
}).render('#paypal-button-container');
</script>
</body>
</html>
