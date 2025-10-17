<?php
session_start();
include("db.php");

// Fetch 20 latest products
$products = $conn->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC");

?>
<!DOCTYPE html>
<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; background: #fafafa; color: #222; }
.header { display: flex; align-items: center; justify-content: space-between; background: #000; padding: 12px 20px; color: #fff; }
.hamburger { font-size: 24px; cursor: pointer; color: #fff; }
.logo img { height: 42px; }
.cart { font-size: 22px; color: #fff; text-decoration: none; }
.sidebar { width: 220px; background: #222; color: white; position: fixed; top: 0; left: -220px; height: 100%; transition: 0.3s; padding-top: 60px; z-index: 1000; }
.sidebar a { display: block; color: white; padding: 15px; text-decoration: none; font-weight: 500; }
.sidebar a:hover { background: #333; }
marquee { background: #f8e9a1; padding: 10px; font-size: 15px; font-weight: 500; color: #111; font-style: italic; }
.search input, .header form input { width: 100%; padding: 10px 40px 10px 15px; border: 1px solid #ccc; border-radius: 25px; font-size: 14px; outline: none; }
.section-title { font-weight: 700; font-size: 26px; color: #222; margin: 30px 20px 20px; font-style: italic; letter-spacing: 1px; text-transform: capitalize; }
h3 { position: relative; display: inline-block; font-weight: 700; font-size: 22px; color: #222; margin: 30px 20px 20px; z-index: 1; }
h3::after { content: ""; position: absolute; left: 0; bottom: 5px; width: 100%; height: 14px; background: #f8e9a1; z-index: -1; border-radius: 4px; }
.categories-row { display: flex; flex-wrap: wrap; gap: 18px; margin: 0 20px; }
.cat-container { width: 140px; text-align: center; cursor: pointer; transition: transform 0.2s; }
.cat-container:hover { transform: translateY(-5px); }
.cat-box { width: 140px; height: 140px; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background: #fff; }
.cat-box img { width: 100%; height: 100%; object-fit: cover; }
.cat-label { margin-top: 6px; font-weight: 500; font-size: 14px; }
.products { margin: 20px; }
.products h2 { font-size: 24px; font-weight: 600; margin-bottom: 15px; padding: 10px 15px; background: #f8e9a1; border-radius: 5px; }
.product { display: inline-block; width: 200px; background: #fff; border: 1px solid #eee; margin: 10px; padding: 12px; border-radius: 10px; vertical-align: top; box-shadow: 0 2px 6px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; }
.product:hover { transform: translateY(-5px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.product img { width: 100%; height: 250px; object-fit: contain; border-radius: 5px; background: #fff;}

.product h4 { font-size: 15px; margin: 10px 0 5px; font-weight: 500; }
.product p { font-size: 14px; font-weight: 600; color: #e63946; margin: 0; }
.footer { background: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
</style>
    <script>
        function toggleMenu() {
            var sidebar = document.getElementById("sidebar");
            sidebar.style.left = (sidebar.style.left === "0px") ? "-220px" : "0px";
        }
    </script>
</head>
<body>
    <!-- Header -->
<div class="header" style="display:flex; align-items:center; justify-content:space-between; padding:10px;">
    
    <div style="display:flex; align-items:center; gap:10px;">
        <span class="hamburger" onclick="toggleMenu()" style="font-size:22px; cursor:pointer;">☰</span>
        <a href="index.php">
            <img src="assets/images/logo.jpg" alt="ViewWear Logo" style="height:40px; display:block;">
        </a>
    </div>

<form action="search.php" method="get" style="flex:1; display:flex; justify-content:center; margin:0 20px; max-width:400px;">
    <input type="text" name="q" placeholder="Search products..." 
           style="width:100%; padding:8px 35px 8px 12px; 
                  border:1px solid #ccc; border-radius:20px; 
                  font-size:14px; 
                  color:#000 !important; 
                  background-color:#ffffff !important;
                  background:url('assets/images/search-icon.jpg') no-repeat right 10px center; 
                  background-size:18px;">
</form>

    <a href="cart.php" class="cart" style="font-size:22px; text-decoration:none;">🛒</a>
</div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <a href="javascript:void(0)" onclick="toggleMenu()" style="display:flex; align-items:center; padding:10px; font-size:16px; color:white; font-weight:bold; text-decoration:none;">
        <span style="font-size:20px; margin-right:8px;">←</span> Back
        </a>
        <?php if (!isset($_SESSION['user_id'])) { ?>
            <a href="user/login.php">🔑 Login / Signup</a>
        <?php } else { ?>
            <a href="user/profile.php">👤 My Profile</a>
            <a href="user/orders.php">📦 My Orders</a>
            <a href="user/custom_order.php">📝 Custom Orders</a>
            <a href="user/logout.php">🚪 Logout</a>
        <?php } ?>
        <a href="faq.php">❓ FAQ</a>
        <a href="about.php">ℹ️ About Us</a>
    </div>

<!-- Moving Text Banner -->
<marquee behavior="scroll" direction="left" scrollamount="6">
    🎉 Welcome to ViewWear, Explore your perfect fit – let’s get stylish 🎉
</marquee>

    <!-- Categories -->
<div class="categories">
    <div class="section-title">What are you looking for?</div>
</div>

<!-- Women Categories -->
<h3>WOMEN</h3>
<div class="categories-row">
    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Ethnic'">
        <div class="cat-box"><img src="assets/images/womenethnic.jpg" alt="Ethnic"></div>
        <div class="cat-label">Ethnic</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Festive'">
        <div class="cat-box"><img src="assets/images/women_festive.jpg" alt="Festive"></div>
        <div class="cat-label">Festive</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Party'">
        <div class="cat-box"><img src="assets/images/women_party.png" alt="Party"></div>
        <div class="cat-label">Party</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Western'">
        <div class="cat-box"><img src="assets/images/women_western.png" alt="Western"></div>
        <div class="cat-label">Western</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Comfort Wear'">
        <div class="cat-box"><img src="assets/images/women_comfort.webp" alt="Comfort Wear"></div>
        <div class="cat-label">Comfort Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Work Wear'">
        <div class="cat-box"><img src="assets/images/women_work.webp" alt="Work Wear"></div>
        <div class="cat-label">Work Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Sleep Wear'">
        <div class="cat-box"><img src="assets/images/women_sleep.jpg" alt="Sleep Wear"></div>
        <div class="cat-label">Sleep Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Sports Wear'">
        <div class="cat-box"><img src="assets/images/women_sports.jpg" alt="Sports Wear"></div>
        <div class="cat-label">Sports Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Women&category=Seasonal'">
        <div class="cat-box"><img src="assets/images/women_seasonal.png" alt="Seasonal"></div>
        <div class="cat-label">Seasonal</div>
    </div>
</div>

<!-- Men Categories -->
<h3>MEN</h3>
<div class="categories-row">
    <div class="cat-container" onclick="window.location='user/category.php?type=Men&category=Casual'">
        <div class="cat-box"><img src="assets/images/men_casual.jpg" alt="Casual"></div>
        <div class="cat-label">Casual</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Men&category=Work Wear'">
        <div class="cat-box"><img src="assets/images/men_work.png" alt="Work Wear"></div>
        <div class="cat-label">Work Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Men&category=Festive'">
        <div class="cat-box"><img src="assets/images/men_festive.webp" alt="Festive"></div>
        <div class="cat-label">Festive</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Men&category=Party'">
        <div class="cat-box"><img src="assets/images/men_party.webp" alt="Party"></div>
        <div class="cat-label">Party</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Men&category=Seasonal'">
        <div class="cat-box"><img src="assets/images/men_seasonal.jpg" alt="Seasonal"></div>
        <div class="cat-label">Seasonal</div>
    </div>
</div>

<!-- Kids Categories -->
<h3>KIDS WEAR</h3>
<div class="categories-row">
    <div class="cat-container" onclick="window.location='user/category.php?type=Kids Wear&category=Casual'">
        <div class="cat-box"><img src="assets/images/kids_casual.jpg" alt="Casual"></div>
        <div class="cat-label">Casual</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Kids Wear&category=Festive'">
        <div class="cat-box"><img src="assets/images/kids_festive.png" alt="Festive"></div>
        <div class="cat-label">Festive</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Kids Wear&category=Sleep Wear'">
        <div class="cat-box"><img src="assets/images/kids_sleep.jpg" alt="Sleep Wear"></div>
        <div class="cat-label">Sleep Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Kids Wear&category=Sports Wear'">
        <div class="cat-box"><img src="assets/images/kids_sports.jpg" alt="Sports Wear"></div>
        <div class="cat-label">Sports Wear</div>
    </div>

    <div class="cat-container" onclick="window.location='user/category.php?type=Kids Wear&category=Seasonal'">
        <div class="cat-box"><img src="assets/images/kids_seasonal.jpg" alt="Seasonal"></div>
        <div class="cat-label">Seasonal</div>
    </div>
</div>

    <!-- Latest Products -->
    <div class="products">
        <h2 style="font-family: 'Cursive'; color: black; font-weight: bold; font-style:italic; font-size: 28px; background-color:#f8e9a1">Latest Now</h2>
        <?php while($row = $products->fetch_assoc()) { 
    $imgArray = array_filter(array_map('trim', explode(",", $row['images'])));
    $firstImg = $imgArray[0] ?? '';

    // Fetch default price from first variant
    $variantResult = $conn->query("SELECT price FROM product_variants WHERE product_id=".$row['id']." ORDER BY id ASC LIMIT 1");
    $defaultPrice = ($variantResult->num_rows > 0) ? $variantResult->fetch_assoc()['price'] : 0;
    ?>
    <div class="product" onclick="window.location='user/product.php?id=<?= $row['id'] ?>'">
    <img src="<?= htmlspecialchars($firstImg) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
    <h4><?= htmlspecialchars($row['title']) ?></h4>
    <p>₹<?= htmlspecialchars($defaultPrice) ?></p>
    </div>
    <?php } ?>
    </div>

    <!-- Contact Info -->
    <div style="background:#333; color:white; padding:20px; text-align:center;">
        📞 Call: 9987939199 | ✉️ Email: viewwear28@gmail.com
    </div>
</body>
</html>
