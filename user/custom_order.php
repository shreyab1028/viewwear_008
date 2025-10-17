<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $shoulder = $_POST['shoulder'];
    $chest = $_POST['chest'];
    $waist = $_POST['waist'];
    $hips = $_POST['hips'];
    $size = $_POST['size'];
    $fabric = $_POST['fabric'];
    $description = $_POST['description'];

    // Upload image
    $custom_image = "";
    if (!empty($_FILES['custom_image']['name'])) {
        $filename = time() . "_" . $_FILES['custom_image']['name'];
        $path = "../assets/images/" . $filename;
        move_uploaded_file($_FILES['custom_image']['tmp_name'], $path);
        $custom_image = "assets/images/" . $filename;
    }

    $sql = "INSERT INTO custom_orders 
        (user_id, name, mobile, email, address, fabric, custom_image, description, shoulder, chest, waist, hips, size) 
        VALUES 
        ('$user_id','$name','$mobile','$email','$address','$fabric','$custom_image','$description',
        '$shoulder','$chest','$waist','$hips','$size')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Custom order submitted successfully! We will reach out to you soon.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Custom Order | ViewWear</title>
</head>
<link rel="stylesheet" href="../assets/css/forms.css">
<body>
    <h2>📝 Custom Order Form</h2>
    <form method="post" enctype="multipart/form-data">
        Name: <input type="text" name="name" required><br><br>
        Mobile: <input type="text" name="mobile" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Address: <textarea name="address" required></textarea><br><br>
        <!-- Measurements -->
        <h6> Measurements </h6>
        Shoulder (inches): <input type="number" name="shoulder" step="0.1" required><br><br>
        Chest (inches): <input type="number" name="chest" step="0.1" required><br><br>
        Waist (inches): <input type="number" name="waist" step="0.1" required><br><br>
        Hips (inches): <input type="number" name="hips" step="0.1" required><br><br>
       <!-- Size Dropdown -->
       Size: 
       <select name="size" required>
       <option value="">-- Select Size --</option>
       <option value="XS">XS</option>
       <option value="S">S</option>
       <option value="M">M</option>
       <option value="L">L</option>
       <option value="XL">XL</option>
       <option value="XXL">XXL</option>
       <option value="XXXL">XXXL</option>
       </select><br><br>
        Fabric to be used: <input type="text" name="fabric" required><br><br>
        Upload Design/Image: <input type="file" name="custom_image"><br><br>
        Describe your needs: <textarea name="description" required></textarea><br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>
