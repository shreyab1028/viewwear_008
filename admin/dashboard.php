<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - ViewWear</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:#f4f6f9; }
        .header { background:#222; color:#fff; padding:15px 20px; font-size:20px; font-weight:bold; }
        .container { display:flex; }
        .sidebar { width:220px; background:#333; color:white; height:100vh; padding-top:20px; }
        .sidebar h2 { text-align:center; margin-bottom:20px; font-size:20px; }
        .sidebar a { display:block; color:white; padding:12px 20px; text-decoration:none; font-size:15px; transition:0.3s; }
        .sidebar a:hover { background:#555; }
        .content { flex:1; padding:30px; }
        .card-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); text-align:center; transition:0.3s; }
        .card:hover { transform:translateY(-5px); box-shadow:0 4px 12px rgba(0,0,0,0.2); }
        .card a { text-decoration:none; color:#333; font-weight:bold; display:block; margin-top:10px; }
    </style>
</head>
<body>
    <div class="header">
        👑 Admin Dashboard - ViewWear
    </div>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>📋 Menu</h2>
            <a href="profile.php">👤 My Profile</a>
            <a href="add_product.php">➕ Add Product</a>
            <a href="manage_products.php">🗑 Manage Products</a>
            <a href="orders.php">📦 Customer Orders</a>
            <a href="custom_orders.php">📝 Custom Orders</a>
            <a href="sales.php">📈 View Sales</a>
            <a href="workers.php">👷 Manage Workers</a>
            <a href="salary.php">💰 Worker Salary</a>
            <a href="../index.php" target="_blank">🏠 View Website</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="content">
            <h2>Welcome, Admin 🎉</h2>
            <p>Quick actions:</p>
            <div class="card-grid">
                <div class="card">
                    <div style="font-size:30px;">👤</div>
                    <a href="profile.php">My Profile</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">➕</div>
                    <a href="add_product.php">Add Product</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">🗑</div>
                    <a href="manage_products.php">Manage Products</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">📦</div>
                    <a href="orders.php">Customer Orders</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">📝</div>
                    <a href="custom_orders.php">Custom Orders</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">📈</div>
                    <a href="sales.php">View Sales</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">👷</div>
                    <a href="workers.php">Manage Workers</a>
                </div>
                <div class="card">
                    <div style="font-size:30px;">💰</div>
                    <a href="salary.php">Worker Salary</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
