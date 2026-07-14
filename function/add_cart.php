<?php
session_start();
require '../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id > 0) {
    $check = $conn->query("SELECT id, quantity FROM cart_items WHERE user_id = $user_id AND product_id = $product_id");
    
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart_items SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $product_id");
    } else {
        $conn->query("INSERT INTO cart_items (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
    }
    
    $result = $conn->query("SELECT SUM(quantity) AS total FROM cart_items WHERE user_id = $user_id");
    $row = $result->fetch_assoc();
    
    echo json_encode(["status" => "success", "new_count" => $row['total']]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid product"]);
}
?>