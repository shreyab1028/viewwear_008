<?php
ini_set('session.cookie_path', '/');
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
    die("❌ You must be logged in to submit a review.");
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id'] ?? 0);
    $rating = intval($_POST['rating'] ?? 0);
    $review = trim($_POST['review'] ?? '');

    if($product_id <= 0 || $rating <= 0 || empty($review)){
        die("❌ Invalid input.");
    }

    // Check if user bought this product
    $checkOrder = $conn->query("
        SELECT oi.id FROM order_items oi
        JOIN orders o ON o.id = oi.order_id
        WHERE oi.product_id=$product_id AND o.user_id=$user_id
    ");

    if($checkOrder->num_rows == 0){
        die("⚠ You can review this product only after purchasing it.");
    }

    // Insert review
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiis", $product_id, $user_id, $rating, $review);
    $stmt->execute();
    $stmt->close();

    // Redirect back to product page
    header("Location: product.php?id=".$product_id);
    exit();
}
?>
