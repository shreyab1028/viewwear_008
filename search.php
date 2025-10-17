<?php
session_start();
include("db.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : "";

$results = [];
if ($q != "") {
    // Search in product title, description, category, type, only active products
    $stmt = $conn->prepare("
        SELECT p.*, MIN(v.price) as price
        FROM products p
        LEFT JOIN product_variants v ON v.product_id = p.id
        WHERE p.is_active=1
        AND (p.title LIKE ? OR p.description LIKE ? OR p.category LIKE ? OR p.type LIKE ?)
        GROUP BY p.id
        ORDER BY p.created_at DESC
    ");
    $like = "%$q%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Results | ViewWear</title>
    <style>
        body { font-family: 'Poppins', sans-serif; margin:0; padding:20px; background:#fafafa; }
        h2 { text-align:center; margin-bottom:20px; }
        .products { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; }
        .product { width:200px; background:#fff; border:1px solid #eee; padding:12px; border-radius:10px;
                   box-shadow:0 2px 6px rgba(0,0,0,0.05); text-align:center; cursor:pointer; transition:0.2s; }
        .product:hover { transform:translateY(-5px); box-shadow:0 4px 12px rgba(0,0,0,0.15); }
        .product img { width:100%; height:200px; object-fit:cover; border-radius:6px; }
        .product h4 { margin:10px 0 5px; font-size:15px; font-weight:500; }
        .product p { font-size:14px; font-weight:600; color:#e63946; margin:0; }
        .back { display:block; text-align:center; margin-top:30px; }
    </style>
</head>
<body>
    <h2>🔎 Search Results for: <i><?= htmlspecialchars($q) ?></i></h2>

    <div class="products">
        <?php if ($q == "") { ?>
            <p style="text-align:center;">Please enter a search term.</p>
        <?php } elseif ($results->num_rows > 0) { ?>
            <?php while($row = $results->fetch_assoc()) { 
                $imgArray = explode(",", $row['images']);
                $firstImg = $imgArray[0];
            ?>
                <div class="product" onclick="window.location='user/product.php?id=<?= $row['id'] ?>'">
                    <img src="<?= $firstImg ?>" alt="<?= $row['title'] ?>">
                    <h4><?= $row['title'] ?></h4>
                    <p>₹<?= $row['price'] ?></p>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p style="text-align:center; width:100%;">❌ No products found.</p>
        <?php } ?>
    </div>

    <a href="index.php" class="back">⬅ Back to Home</a>
</body>
</html>
