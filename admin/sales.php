<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Default filters
$filter_size = $_GET['size'] ?? '';
$filter_type = $_GET['type'] ?? '';
$filter_category = $_GET['category'] ?? '';
$filter_period = $_GET['period'] ?? 'all';

// Build WHERE conditions
$where = "o.payment_status='Paid'";
if ($filter_size) $where .= " AND v.size='$filter_size'";
if ($filter_type) $where .= " AND p.type='$filter_type'";
if ($filter_category) $where .= " AND p.category='$filter_category'";

switch ($filter_period) {
    case "day":   $where .= " AND DATE(o.created_at)=CURDATE()"; break;
    case "week":  $where .= " AND YEARWEEK(o.created_at,1)=YEARWEEK(CURDATE(),1)"; break;
    case "month": $where .= " AND YEAR(o.created_at)=YEAR(CURDATE()) AND MONTH(o.created_at)=MONTH(CURDATE())"; break;
    case "year":  $where .= " AND YEAR(o.created_at)=YEAR(CURDATE())"; break;
}

// Query sales data
$sql = "SELECT oi.*, p.title, p.type, p.category, v.size, v.color, v.price, o.created_at
        FROM order_items oi
        JOIN orders o ON oi.order_id=o.id
        JOIN products p ON oi.product_id=p.id
        JOIN product_variants v ON oi.variant_id=v.id
        WHERE $where
        ORDER BY o.created_at DESC";

$result = $conn->query($sql);

// Calculate totals
$total_sales = 0;
$total_revenue = 0;
$sales = [];
while ($row = $result->fetch_assoc()) {
    $total_sales += $row['quantity'];
    $total_revenue += $row['subtotal'];
    $sales[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report | Admin Panel</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; background:#f9f9f9; }
        h2 { margin-bottom: 20px; }
        .filters { margin-bottom: 20px; padding:10px; background:#fff; border:1px solid #ddd; display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
        select { padding:6px; }
        button, .btn { padding:8px 14px; background:#333; color:#fff; border:none; border-radius:5px; cursor:pointer; text-decoration:none; font-size:14px; }
        button:hover, .btn:hover { background:#555; }
        .summary { display:flex; gap:20px; margin:20px 0; flex-wrap:wrap; }
        .card { flex:1; background:#fff; padding:15px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); text-align:center; min-width:220px; }
        .card h3 { margin:5px 0; }
        table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#333; color:#fff; }
        tr:hover { background:#f5f5f5; }
        .top-buttons { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; flex-wrap:wrap; gap:10px; }
    </style>
</head>
<body>
    <div class="top-buttons">
        <h2>📊 Sales Report</h2>
        <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
    </div>

    <!-- Filters -->
    <form class="filters" method="get">
        <label>Size:</label>
        <select name="size">
            <option value="">All</option>
            <?php
            $sizes = ['S','M','L','XL','2XL','3XL','4XL'];
            foreach($sizes as $s){
                $sel = ($filter_size==$s)?"selected":"";
                echo "<option value='$s' $sel>$s</option>";
            }
            ?>
        </select>

        <label>Type:</label>
        <select name="type">
            <option value="">All</option>
            <?php
            $types = ['Women','Men','Kids Wear'];
            foreach($types as $t){
                $sel = ($filter_type==$t)?"selected":"";
                echo "<option value='$t' $sel>$t</option>";
            }
            ?>
        </select>

        <label>Category:</label>
        <select name="category">
            <option value="">All</option>
            <?php
            $categories = ['Ethnic','Festive','Party','Western','Comfort Wear','Work Wear','Sleep Wear','Sports Wear','Casual','Seasonal'];
            foreach($categories as $c){
                $sel = ($filter_category==$c)?"selected":"";
                echo "<option value='$c' $sel>$c</option>";
            }
            ?>
        </select>

        <label>Period:</label>
        <select name="period">
            <option value="all" <?= $filter_period=="all"?"selected":"" ?>>All Time</option>
            <option value="day" <?= $filter_period=="day"?"selected":"" ?>>Today</option>
            <option value="week" <?= $filter_period=="week"?"selected":"" ?>>This Week</option>
            <option value="month" <?= $filter_period=="month"?"selected":"" ?>>This Month</option>
            <option value="year" <?= $filter_period=="year"?"selected":"" ?>>This Year</option>
        </select>

        <button type="submit">Apply Filters</button>
    </form>

    <!-- Summary Cards -->
    <div class="summary">
        <div class="card">
            <h3>🛒 Total Sales</h3>
            <p><?= $total_sales ?> items</p>
        </div>
        <div class="card">
            <h3>💰 Total Revenue</h3>
            <p>₹<?= number_format($total_revenue, 2) ?></p>
        </div>
    </div>

    <!-- Sales Table -->
    <table>
        <tr>
            <th>Date</th>
            <th>Product</th>
            <th>Size</th>
            <th>Color</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
            <th>Type</th>
            <th>Category</th>
        </tr>
        <?php if(!empty($sales)) { foreach($sales as $s) { ?>
        <tr>
            <td><?= date("d-m-Y", strtotime($s['created_at'])) ?></td>
            <td><?= htmlspecialchars($s['title']) ?></td>
            <td><?= htmlspecialchars($s['size']) ?></td>
            <td><?= htmlspecialchars($s['color']) ?></td>
            <td><?= $s['quantity'] ?></td>
            <td>₹<?= number_format($s['price'], 2) ?></td>
            <td>₹<?= number_format($s['subtotal'], 2) ?></td>
            <td><?= htmlspecialchars($s['type']) ?></td>
            <td><?= htmlspecialchars($s['category']) ?></td>
        </tr>
        <?php }} else { ?>
        <tr><td colspan="9">No sales found for this filter.</td></tr>
        <?php } ?>
    </table>
</body>
</html>
