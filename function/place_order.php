<?php
session_start();
require '../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT ci.product_id, ci.quantity, p.price 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.user_id = $user_id";
        
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Your cart is empty."]);
    exit;
}

$total_amount = 0;
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_amount += ($row['price'] * $row['quantity']);
}

$conn->begin_transaction();

try {
    $insert_order = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $insert_order->bind_param("id", $user_id, $total_amount);
    $insert_order->execute();
    
    $order_id = $conn->insert_id;

    $insert_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
    
    foreach ($cart_items as $item) {
        $insert_item->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $insert_item->execute();
    }

    $conn->query("DELETE FROM cart_items WHERE user_id = $user_id");

    $conn->commit();

    echo json_encode(["status" => "success", "order_id" => $order_id]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Order failed: " . $e->getMessage()]);
}
?>