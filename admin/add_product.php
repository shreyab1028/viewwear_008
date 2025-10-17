<?php
session_start();
include("../db.php");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $fabric = $_POST['fabric'];
    $style = $_POST['style'];
    $sleeve_type = $_POST['sleeve_type'];
    $neck_style = $_POST['neck_style'];
    $pattern = $_POST['pattern'];
    $type = $_POST['type'];
    $category = $_POST['category'];

    // Upload size chart
    $size_chart_path = "";
    if (!empty($_FILES['size_chart']['name'])) {
        $chart_filename = time() . "_" . $_FILES['size_chart']['name'];
        $chart_path = "../assets/images/" . $chart_filename;
        move_uploaded_file($_FILES['size_chart']['tmp_name'], $chart_path);
        $size_chart_path = "assets/images/" . $chart_filename;
    }

    // Upload images
   // Upload images (preserve original order)
    $imagePaths = [];
    $timestamp = time();
    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
    // Add index to ensure unique name and preserve order
    $filename = $timestamp . "_" . str_pad($key, 2, "0", STR_PAD_LEFT) . "_" . $_FILES['images']['name'][$key];
    $path = "../assets/images/" . $filename;
    move_uploaded_file($tmp_name, $path);
    $imagePaths[] = "assets/images/" . $filename;
   }
   $images = implode(",", $imagePaths);


    // Insert product
    $sql = "INSERT INTO products (title, images, size_chart, description, fabric, style, sleeve_type, neck_style, pattern, type, category) 
            VALUES ('$title','$images','$size_chart_path','$description','$fabric','$style','$sleeve_type','$neck_style','$pattern','$type','$category')";

    if ($conn->query($sql) === TRUE) {
        $product_id = $conn->insert_id;

        // Insert variants (loop through arrays)
        foreach ($_POST['variant_size'] as $i => $size) {
            $size = $_POST['variant_size'][$i];
            $color = $_POST['variant_color'][$i];
            $price = $_POST['variant_price'][$i];
            $stock = $_POST['variant_stock'][$i];

            if (!empty($size) && !empty($color) && !empty($price)) {
                $conn->query("INSERT INTO product_variants (product_id, size, color, price, stock) 
                              VALUES ('$product_id','$size','$color','$price','$stock')");
            }
        }

        echo "<p style='color:green; text-align:center;'>✅ Product & Variants Added Successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product | Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/forms.css">
    <style>
        .variant-row { display: flex; gap:10px; margin-bottom:10px; }
        .variant-row input, .variant-row select { padding:5px; }
        .add-btn { background:green; color:#fff; padding:5px 10px; cursor:pointer; border:none; }
    </style>
</head>
<body>
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Images:</label>
        <input type="file" name="images[]" multiple required>

        <label>Size Chart:</label>
        <input type="file" name="size_chart">

        <label>Description:</label>
        <textarea name="description"></textarea>

        <label>Fabric:</label>
        <input type="text" name="fabric">

        <label>Style:</label>
        <input type="text" name="style">

        <label>Sleeve Type:</label>
        <input type="text" name="sleeve_type">

        <label>Neck Style:</label>
        <input type="text" name="neck_style">

        <label>Pattern:</label>
        <input type="text" name="pattern">

        <label>Type:</label>
        <select name="type">
            <option>Women</option>
            <option>Men</option>
            <option>Kids Wear</option>
        </select>

        <label>Category:</label>
        <input type="text" name="category">

        <h3>Variants (Size + Color + Price + Stock)</h3>
        <div id="variants">
            <div class="variant-row">
                <select name="variant_size[]">
                    <option>S</option><option>M</option><option>L</option>
                    <option>XL</option><option>2XL</option><option>3XL</option><option>4XL</option>
                </select>
                <input type="text" name="variant_color[]" placeholder="Color">
                <input type="number" step="0.01" name="variant_price[]" placeholder="Price">
                <input type="number" name="variant_stock[]" placeholder="Stock">
            </div>
        </div>
        <button type="button" class="add-btn" onclick="addVariant()">+ Add Variant</button>

        <br><br>
        <button type="submit" name="submit">Add Product</button>
    </form>

    <script>
        function addVariant() {
            const div = document.createElement('div');
            div.className = "variant-row";
            div.innerHTML = `
                <select name="variant_size[]">
                    <option>S</option><option>M</option><option>L</option>
                    <option>XL</option><option>2XL</option><option>3XL</option><option>4XL</option>
                </select>
                <input type="text" name="variant_color[]" placeholder="Color">
                <input type="number" step="0.01" name="variant_price[]" placeholder="Price">
                <input type="number" name="variant_stock[]" placeholder="Stock">
            `;
            document.getElementById("variants").appendChild(div);
        }
    </script>
</body>
</html>
