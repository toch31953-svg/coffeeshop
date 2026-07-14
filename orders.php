<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: auth.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$cart_count = 0;
$count_query = $conn->query("SELECT SUM(quantity) AS total_items FROM cart_items WHERE user_id = $user_id");
if ($count_query && $row = $count_query->fetch_assoc()) {
  $cart_count = $row['total_items'] ?? 0;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Orders | Touch Coffee</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* Base Styles & Header/Footer (Carried over from index.php) */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: #fcf9f5;
      color: #333;
    }

    header {
      background: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
      padding: 15px 20px;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      text-decoration: none;
      color: #4a3728;
    }

    .logo span {
      color: #c08261;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    nav a {
      text-decoration: none;
      color: #555;
      font-weight: 500;
    }

    .user-status {
      background: #e6dfd9;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 14px;
      color: #4a3728;
    }

    .cart-icon-btn {
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      position: relative;
    }

    .cart-count {
      position: absolute;
      top: -10px;
      right: -10px;
      background: #c08261;
      color: white;
      border-radius: 50%;
      padding: 2px 6px;
      font-size: 11px;
      font-weight: bold;
    }

    footer {
      text-align: center;
      padding: 30px;
      background: #4a3728;
      color: #fff;
      margin-top: 60px;
    }

    /* Orders Page Specific Styles */
    .page-header {
      background: #e6dfd9;
      padding: 40px 20px;
      text-align: center;
    }

    .page-header h1 {
      color: #4a3728;
      margin: 0;
      font-size: 32px;
    }

    .orders-container {
      max-width: 800px;
      margin: 40px auto;
      padding: 0 20px;
      min-height: 50vh;
    }

    .order-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      margin-bottom: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
      border: 1px solid #eee;
    }

    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #fcf9f5;
      padding-bottom: 15px;
      margin-bottom: 15px;
    }

    .order-id {
      font-size: 18px;
      font-weight: bold;
      color: #4a3728;
      margin: 0;
    }

    .order-date {
      color: #888;
      font-size: 14px;
    }

    /* Status Badges */
    .status-badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-pending {
      background: #fff3cd;
      color: #856404;
    }

    .status-completed {
      background: #d4edda;
      color: #155724;
    }

    .status-cancelled {
      background: #f8d7da;
      color: #721c24;
    }

    .order-items {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .order-items li {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      font-size: 15px;
      color: #555;
      border-bottom: 1px dashed #eee;
    }

    .order-items li:last-child {
      border-bottom: none;
    }

    .order-total {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
      padding-top: 15px;
      border-top: 2px solid #fcf9f5;
      font-size: 18px;
      font-weight: bold;
      color: #4a3728;
    }

    /* Reused Cart Sidebar styles */
    .cart-sidebar {
      position: fixed;
      right: -350px;
      top: 0;
      width: 300px;
      height: 100%;
      background: white;
      box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      transition: right 0.3s ease;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }

    .cart-sidebar.open {
      right: 0;
    }

    .cart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #eee;
      padding-bottom: 15px;
    }

    .close-cart {
      cursor: pointer;
      font-size: 24px;
      color: #999;
    }

    .cart-items-list {
      flex-grow: 1;
      overflow-y: auto;
      margin: 20px 0;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid #f9f9f5;
    }

    .cart-footer {
      border-top: 1px solid #eee;
      padding-top: 15px;
    }

    .cart-total-row {
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 15px;
    }

    .submit-btn {
      background: #4a3728;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
    }
  </style>
</head>

<body>

  <header>
    <div class="nav-container">
      <a href="/index.php" class="logo">Touch<span>Coffee</span></a>
      <nav>
        <a href="/index.php">Home</a>
        <a href="/menu.php">Menu</a>
        <a href="/about.php">About</a>
        <a href="/contact.php">Contact</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <div class="user-dropdown">
            <div class="user-status">
              ☕ <?php echo htmlspecialchars($_SESSION['first_name']); ?> ▼
            </div>
            <div class="user-dropdown-content">

              <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'barista'): ?>
                <a href="admin_dashboard.php">⚙️ Admin Dashboard</a>
              <?php endif; ?>

              <a href="orders.php">🧾 My Orders</a>
              <a href="logout.php" style="color: #dc3545; border-top: 1px solid #eee;">🚪 Logout</a>
            </div>
          </div>
          <button class="cart-icon-btn" id="cartBtn" onclick="toggleCart(true)">
            🛒 <span class="cart-count" id="cartCounter"><?php echo $cart_count; ?></span>
          </button>
        <?php else: ?>
          <a href="auth.php" class="nav-auth-btn">Login / Register</a>
        <?php endif; ?>

      </nav>
    </div>
  </header>

  <section class="page-header">
    <h1>Your Order History</h1>
  </section>

  <div class="orders-container">
    <?php
    $orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($orders_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $orders_result = $stmt->get_result();

    if ($orders_result->num_rows > 0) {
      while ($order = $orders_result->fetch_assoc()) {
        $order_id = $order['id'];
        $status = $order['status'];
        $total = number_format($order['total_amount'], 2);
        $date = date("F j, Y, g:i a", strtotime($order['created_at']));

        $status_class = "status-" . strtolower($status);

        echo '
              <div class="order-card">
                <div class="order-header">
                  <div>
                    <h3 class="order-id">Order #' . $order_id . '</h3>
                    <span class="order-date">' . $date . '</span>
                  </div>
                  <span class="status-badge ' . $status_class . '">' . ucfirst($status) . '</span>
                </div>
                <ul class="order-items">';
        $items_sql = "SELECT oi.quantity, oi.price_at_purchase, p.name 
                            FROM order_items oi 
                            JOIN products p ON oi.product_id = p.id 
                            WHERE oi.order_id = ?";
        $item_stmt = $conn->prepare($items_sql);
        $item_stmt->bind_param("i", $order_id);
        $item_stmt->execute();
        $items_result = $item_stmt->get_result();

        while ($item = $items_result->fetch_assoc()) {
          $item_total = number_format($item['quantity'] * $item['price_at_purchase'], 2);
          echo '
                  <li>
                    <span>' . $item['quantity'] . 'x ' . htmlspecialchars($item['name']) . '</span>
                    <span>$' . $item_total . '</span>
                  </li>';
        }

        echo '
                </ul>
                <div class="order-total">
                  <span>Total Paid</span>
                  <span>$' . $total . '</span>
                </div>
              </div>';
      }
    } else {
      echo '<div style="text-align:center; color:#777; padding: 50px 0;">
                  <h3>You haven\'t placed any orders yet.</h3>
                  <a href="index.php#menu" style="color:#c08261; text-decoration:none; font-weight:bold;">Browse our menu</a>
                </div>';
    }
    ?>
  </div>

  <div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h3>Your Cart</h3>
      <span class="close-cart" onclick="toggleCart(false)">&times;</span>
    </div>
    <div class="cart-items-list" id="cartItemsContainer"></div>
    <div class="cart-footer">
      <div class="cart-total-row">
        <span>Total:</span><span id="cartTotalPrice">$0.00</span>
      </div>
      <button class="submit-btn" onclick="window.location.href='index.php#menu'">
        Continue Shopping
      </button>
    </div>
  </div>

  <footer>
    <p>&copy; 2026 Touch Coffee. All rights reserved.</p>
  </footer>
  <script src="js/script.js"></script>
</body>

</html>