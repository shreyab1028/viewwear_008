<?php 
session_start();
include("db.php");

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $color = $_POST['color'] ?? '';
    $size = $_POST['size'] ?? '';
    $qty = intval($_POST['qty']);

    // Fetch variant ID based on color & size
    $vRes = $conn->query("SELECT * FROM product_variants WHERE product_id=$product_id AND color='".$conn->real_escape_string($color)."' AND size='".$conn->real_escape_string($size)."' LIMIT 1");
    if ($vRes->num_rows == 0) {
        die("❌ Invalid product variant");
    }
    $variant = $vRes->fetch_assoc();
    $variant_id = $variant['id'];

    // unique key for same product with different variant
    $key = $product_id . "-" . $variant_id;

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$key] = [
            'product_id' => $product_id,
            'variant_id' => $variant_id,
            'qty' => $qty
        ];
    }

    echo "✅ Product added to cart! <a href='cart.php'>Go to Cart</a>";
    exit();
}

// Remove from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$cart_items = [];
$total = 0;
foreach ($_SESSION['cart'] as $key => $item) {
    $product_id = intval($item['product_id']);
    $variant_id = intval($item['variant_id']);
    $qty = intval($item['qty']);

    $sql = "SELECT p.title, p.images, v.size, v.color, v.price 
            FROM products p
            JOIN product_variants v ON v.product_id=p.id
            WHERE p.id=$product_id AND v.id=$variant_id";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        $row['qty'] = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $cart_items[$key] = $row;
        $total += $row['subtotal'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart | ViewWear</title>
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background:#fafafa; }
        h2 { text-align:center; margin:20px 0; color:#222; }
        table { border-collapse: collapse; width:85%; margin:20px auto; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        th, td { border:1px solid #ddd; padding:12px; text-align:center; }
        th { background:#333; color:#fff; }
        img { border-radius:4px; }
        button { padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:14px; }
        button:hover { background:#218838; }
        a.remove { color:red; text-decoration:none; font-weight:bold; }
        a.remove:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h2>🛒 My Cart</h2>

    <?php if (!empty($cart_items)) { ?>
        <table>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Size</th>
                <th>Color</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Remove</th>
            </tr>
            <?php foreach($cart_items as $key => $item) { ?>
                <tr>
                    <td><img src="<?= htmlspecialchars(explode(",", $item['images'])[0]) ?>" width="60"></td>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><?= htmlspecialchars($item['size']) ?></td>
                    <td><?= htmlspecialchars($item['color']) ?></td>
                    <td>₹<?= $item['price'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>₹<?= $item['subtotal'] ?></td>
                    <td><a class="remove" href="cart.php?remove=<?= urlencode($key) ?>">❌</a></td>
                </tr>
            <?php } ?>
            <tr>
                <td colspan="6"><b>Total</b></td>
                <td colspan="2"><b>₹<?= $total ?></b></td>
            </tr>
        </table>

        <div style="text-align:center; margin-top:20px;">
            <a href="checkout.php"><button>Proceed to Checkout</button></a>
        </div>
    <?php } else { ?>
        <p style="text-align:center; font-size:16px; margin-top:40px;">Your cart is empty.</p>
    <?php } ?>
</body>
</html>
