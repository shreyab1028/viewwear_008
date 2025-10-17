<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle delete action (Soft Delete)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE products SET is_active=0 WHERE id='$id'");
    header("Location: manage_products.php");
    exit();
}

// Fetch all active products
$products = $conn->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products | Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/forms.css"> 
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; vertical-align: top; }
        th { background: #007bff; color: #fff; }
        img { height: 60px; border-radius: 4px; }
        .delete-btn { background: red; color: #fff; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 14px; }
        .delete-btn:hover { background: darkred; }
        .variant-box { background:#f9f9f9; padding:5px; margin:5px 0; border:1px solid #ddd; border-radius:5px; }
        .stock-remaining { font-weight:bold; color:green; }
        .stock-low { font-weight:bold; color:red; }
    </style>
</head>
<body>
    <h2>Manage Products</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Images</th>
            <th>Variants (Size / Color / Price / Stock)</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        <?php while($row = $products->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td>
                <?php 
                $images = explode(",", $row['images']);
                if (!empty($images[0])) {
                    echo "<img src='../".htmlspecialchars($images[0])."' alt='Product'>";
                }
                ?>
            </td>
            <td>
                <?php
                $variants = $conn->query("SELECT * FROM product_variants WHERE product_id=".$row['id']);
                while($v = $variants->fetch_assoc()) {

                    // Calculate total sold quantity for this variant
                    $sold_sql = $conn->query("
                        SELECT SUM(quantity) as sold_qty
                        FROM order_items
                        WHERE variant_id = ".$v['id']."
                    ");
                    $sold = $sold_sql->fetch_assoc()['sold_qty'] ?? 0;

                    // Total stock = original stock (stock + sold)
                    $total_stock = $v['stock'] + $sold;

                    // Remaining = current stock
                    $remaining = $v['stock'];
                    $stock_class = ($remaining <= 5) ? "stock-low" : "stock-remaining";

                    echo "<div class='variant-box'>
                        Size: ".htmlspecialchars($v['size'])." | Color: ".htmlspecialchars($v['color'])."<br>
                        Price: ₹".htmlspecialchars($v['price'])."<br>
                        Total Stock: ".htmlspecialchars($total_stock)."<br>
                        Sold: ".$sold."<br>
                        Remaining: <span class='".$stock_class."'>".$remaining."</span>
                    </div>";
                }
                ?>
            </td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td>
                <a class="delete-btn" href="manage_products.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
