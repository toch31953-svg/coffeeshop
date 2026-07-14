<?php
session_start();
require '../db.php'; 

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in", "items" => []]);
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_data = [];
$subtotal = 0;
$total_items = 0;

$sql = "SELECT ci.quantity, p.name, p.price, p.id as product_id 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.user_id = $user_id";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cart_data[] = [
            "id" => $row['product_id'],
            "name" => $row['name'],
            "price" => (float)$row['price'],
            "qty" => (int)$row['quantity']
        ];
        $subtotal += ($row['price'] * $row['quantity']);
        $total_items += $row['quantity'];
    }
}

echo json_encode([
    "status" => "success", 
    "items" => $cart_data, 
    "subtotal" => $subtotal,
    "total_items" => $total_items
]);
?>