<?php
session_start();
include("../db.php");

$type = $_GET['type'] ?? '';
$category = $_GET['category'] ?? '';

// Escape inputs for safe query
$type_safe = $conn->real_escape_string($type);
$category_safe = $conn->real_escape_string($category);

// Only show active products
$sql = "SELECT * FROM products 
        WHERE LOWER(type)=LOWER('$type_safe') 
        AND LOWER(category)=LOWER('$category_safe') 
        AND is_active=1
        ORDER BY created_at DESC";

$products = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($type) ?> - <?= htmlspecialchars($category) ?> | ViewWear</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:0; }
        .header { background:#333; color:#fff; padding:15px; }
        .header a { color:white; text-decoration:none; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin:20px; }
        .product { max-width:220px; margin:auto; border:1px solid #ddd; padding:10px; border-radius:8px; text-align:center; cursor:pointer; transition:0.2s; background:#fff; }
        .product:hover { box-shadow:0 4px 10px rgba(0,0,0,0.2); }
        .product img { width: 100%; height: 250px; object-fit: contain; border-radius: 5px; background: #fff; /* optional clean background */}
        h2 { margin:20px; }
        h4 { margin:10px 0 5px; }
        p.price { font-weight:bold; margin:5px 0; color: #e63946; }
    </style>
</head>
<body>
    <div class="header">
        <a href="../index.php">⬅ Back to Home</a>
    </div>

    <h2 style="margin-left:20px;"><?= htmlspecialchars($type) ?> - <?= htmlspecialchars($category) ?></h2>
    
    <?php if ($products->num_rows > 0) { ?>
        <div class="product-grid">
        <?php while($row = $products->fetch_assoc()) { 
            // Get first image
            $imgArray = array_filter(array_map('trim', explode(",", $row['images'])));
            $firstImg = $imgArray[0] ?? '';

            // Get default price from first variant
            $variantResult = $conn->query("SELECT price FROM product_variants WHERE product_id=".$row['id']." ORDER BY id ASC LIMIT 1");
            $defaultPrice = ($variantResult->num_rows > 0) ? $variantResult->fetch_assoc()['price'] : 0;
        ?>
            <div class="product" onclick="window.location='product.php?id=<?= $row['id'] ?>'">
                <img src="../<?= htmlspecialchars($firstImg) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                <h4><?= htmlspecialchars($row['title']) ?></h4>
                <p class="price">₹<?= htmlspecialchars($defaultPrice) ?></p>
            </div>
        <?php } ?>
        </div>
    <?php } else { ?>
        <p style="margin:20px;">❌ No products available in this category.</p>
    <?php } ?>
</body>
</html>
