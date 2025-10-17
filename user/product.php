<?php
ini_set('session.cookie_path', '/');
session_start();
include("../db.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ Product not found");
}

$product_id = intval($_GET['id']);

// Fetch product info
$result = $conn->query("SELECT * FROM products WHERE id=$product_id");
if ($result->num_rows == 0) die("❌ Product not found");
$product = $result->fetch_assoc();

// Fetch all variants
$variantResult = $conn->query("SELECT * FROM product_variants WHERE product_id=$product_id");
$variants = [];
$colors = [];
while ($row = $variantResult->fetch_assoc()) {
    $variants[] = $row;
    if (!in_array($row['color'], $colors)) $colors[] = $row['color'];
}

// Set default variant
$defaultVariant = $variants[0] ?? null;
$defaultColor = $defaultVariant['color'] ?? '';
$defaultSize = $defaultVariant['size'] ?? '';
$defaultPrice = $defaultVariant['price'] ?? 0;

// Mapping color => sizes for JS
$colorSizes = [];
foreach($variants as $v) {
    $colorSizes[$v['color']][] = ['size'=>$v['size'], 'price'=>$v['price']];
}

// Check if user can review
$user_id = $_SESSION['user_id'] ?? 0;
$canReview = false;
if($user_id) {
    $checkOrder = $conn->query("
        SELECT oi.id FROM order_items oi 
        JOIN orders o ON o.id = oi.order_id
        WHERE oi.product_id=$product_id AND o.user_id=$user_id
    ");
    if($checkOrder->num_rows > 0) $canReview = true;
}

// Fetch existing reviews (table name 'reviews', column 'review')
$reviewsResult = $conn->query("SELECT r.*, u.name AS user_name FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=$product_id ORDER BY r.created_at DESC");
$reviews = [];
while($row = $reviewsResult->fetch_assoc()) $reviews[] = $row;
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($product['title']) ?> | ViewWear</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f9f9f9; margin:0; padding:20px; color:#333; }
        .product { max-width:1000px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .images { display:flex; gap:15px; flex-wrap:wrap; margin-bottom:20px; }
        .images img { width:220px; height:280px; object-fit:cover; border-radius:8px; border:1px solid #ddd; transition:transform 0.3s; }
        .images img:hover { transform:scale(1.05); }
        h2 { font-size:26px; color:#222; margin-bottom:15px; }
        .section { margin:15px 0; }
        .price { font-weight:bold; margin:10px 0; font-size:16px; } /* same as other text */
        button { background:#28a745; color:#fff; padding:12px 20px; border:none; border-radius:5px; cursor:pointer; font-size:16px; }
        button:hover { background:#218838; }
        img.size-chart { max-width:400px; border:1px solid #ccc; border-radius:5px; margin-top:10px; }
        .size-options label { margin-right:10px; }
        .review { border-top:1px solid #ddd; padding:10px 0; }
        .review strong { color:#222; }
        .review-form textarea { width:100%; height:80px; margin-bottom:10px; }
        .warning { color:red; font-weight:bold; }
    </style>
</head>
<body>
<div class="product">
    <h2><?= htmlspecialchars($product['title']) ?></h2>

    <!-- Images -->
    <div class="images">
        <?php
        $imgArray = array_filter(array_map('trim', explode(",", $product['images'] ?? '')));
        foreach($imgArray as $img) echo "<img src='../".htmlspecialchars($img)."' alt='Product Image'>";
        ?>
    </div>

    <!-- Description -->
    <div class="section">
        <p><b>Description:</b> <?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
    </div>

    <!-- Product Details (Above Add to Cart) -->
    <div class="section">
        <p><b>Fabric:</b> <?= htmlspecialchars($product['fabric'] ?? '-') ?></p>
        <p><b>Style:</b> <?= htmlspecialchars($product['style'] ?? '-') ?></p>
        <p><b>Sleeve Type:</b> <?= htmlspecialchars($product['sleeve_type'] ?? '-') ?></p>
        <p><b>Neck Style:</b> <?= htmlspecialchars($product['neck_style'] ?? '-') ?></p>
        <p><b>Pattern:</b> <?= htmlspecialchars($product['pattern'] ?? '-') ?></p>
        <p><b>Type:</b> <?= htmlspecialchars($product['type'] ?? '-') ?> | <b>Category:</b> <?= htmlspecialchars($product['category'] ?? '-') ?></p>
    </div>

    <!-- Add to Cart Form -->
    <form method="post" action="../cart.php">
        <input type="hidden" name="product_id" value="<?= $product_id ?>">

        <!-- Color -->
        <?php if(!empty($colors)): ?>
        <div class="section">
            <label><b>Select Color:</b></label><br>
            <select name="color" id="colorSelect" required></select>
        </div>
        <?php endif; ?>

        <!-- Size -->
        <div class="section size-options" id="sizeContainer">
            <p><b>Size:</b></p>
        </div>

        <!-- Quantity -->
        <div class="section">
            <label><b>Quantity:</b></label><br>
            <input type="number" name="qty" id="qtyInput" value="1" min="1" required>
        </div>

        <!-- Price -->
        <div class="price" id="price"></div>

        <!-- Size Chart -->
        <?php if(!empty($product['size_chart'])): ?>
        <div class="section">
            <p><b>Size Chart:</b></p>
            <img src="../<?= htmlspecialchars($product['size_chart']) ?>" class="size-chart" alt="Size Chart">
        </div>
        <?php endif; ?>

        <!-- Add to Cart Button -->
        <div class="section">
            <button type="submit" name="add_to_cart">🛒 Add to Cart</button>
        </div>
    </form>

    <!-- Reviews Section -->
    <div class="section">
        <h3>Reviews</h3>
        <?php if($user_id && $canReview): ?>
        <form method="post" action="submit_review.php" class="review-form">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <label>Rating:</label>
            <select name="rating" required>
                <option value="">--Select--</option>
                <?php for($i=1;$i<=5;$i++) echo "<option value='$i'>$i</option>"; ?>
            </select>
            <br>
            <textarea name="review" placeholder="Write your review..." required></textarea>
            <button type="submit">Submit Review</button>
        </form>
        <?php elseif(!$user_id): ?>
            <p>Please <a href="../user/login.php">login</a> to review this product.</p>
        <?php else: ?>
            <p class="warning">⚠ You can review this product only after purchasing it.</p>
        <?php endif; ?>

        <!-- Existing Reviews -->
        <?php if($reviews): ?>
            <?php foreach($reviews as $r): ?>
                <div class="review">
                    <strong><?= htmlspecialchars($r['user_name']) ?></strong> (<?= $r['rating'] ?>/5)<br>
                    <?= nl2br(htmlspecialchars($r['review'])) ?><br>
                    <small><?= $r['created_at'] ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No reviews yet.</p>
        <?php endif; ?>
    </div>
</div>

<script>
const colorSizes = <?= json_encode($colorSizes) ?>;

function renderSizes(selectedColor) {
    const container = document.getElementById('sizeContainer');
    container.innerHTML = '<p><b>Size:</b></p>';
    const sizes = colorSizes[selectedColor] || [];
    sizes.forEach((v,i) => {
        const id = 'size_'+i;
        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'size';
        radio.value = v.size;
        radio.id = id;
        radio.required = true;
        radio.onchange = updatePrice;

        const label = document.createElement('label');
        label.htmlFor = id;
        label.innerText = v.size;

        container.appendChild(radio);
        container.appendChild(label);
    });

    if(container.querySelector('input')) container.querySelector('input').checked = true;
    updatePrice();
}

function updatePrice() {
    const color = document.getElementById('colorSelect').value;
    const sizeRadios = document.querySelectorAll('input[name="size"]');
    let selectedSize = '';
    sizeRadios.forEach(r => { if(r.checked) selectedSize = r.value; });

    let basePrice = 0;
    (colorSizes[color] || []).forEach(v => {
        if(v.size === selectedSize) basePrice = parseFloat(v.price);
    });

    const qty = parseInt(document.getElementById('qtyInput').value) || 1;
    const totalPrice = basePrice * qty;

    document.getElementById('price').innerText = "Price: ₹" + totalPrice.toFixed(2);
}

// Populate colors dropdown and initialize sizes
const colorSelect = document.getElementById('colorSelect');
for(let c in colorSizes) {
    const option = document.createElement('option');
    option.value = c;
    option.text = c;
    colorSelect.appendChild(option);
}
colorSelect.value = '<?= htmlspecialchars($defaultColor) ?>';
colorSelect.addEventListener('change', function(){ renderSizes(this.value); });

// Update price when quantity changes
document.getElementById('qtyInput').addEventListener('change', updatePrice);
document.getElementById('qtyInput').addEventListener('keyup', updatePrice);

// Initialize sizes and price
renderSizes('<?= htmlspecialchars($defaultColor) ?>');
</script>
</body>
</html>
