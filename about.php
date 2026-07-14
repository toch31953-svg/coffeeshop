<?php
require 'db.php';
session_start();

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
  $user_id = $_SESSION['user_id'];
  $count_query = $conn->query("SELECT SUM(quantity) AS total_items FROM cart_items WHERE user_id = $user_id");

  if ($count_query && $row = $count_query->fetch_assoc()) {
    $cart_count = $row['total_items'] ?? 0;
  }
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Touch Coffee | Premium Brews</title>
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <header>
    <div class="nav-container">
      <a href="/index.php" class="logo">Touch<span>Coffee</span></a>
      <nav>
        <a href="/index.php">Home</a>
        <a href="/menu.php">Menu</a>
        <a href="/about.php" class="menu-active">About</a>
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

  <section id="about" class="about-section" style="margin-top: 40px">
    <div class="about-container">
      <div class="about-content">
        <h2>Our Story</h2>
        <p>
          Founded with a passion for exceptional brewing, Touch Coffee started
          as a small dream to give coffee lovers a warm, welcoming space to
          connect. We believe that every cup tells a story—from the
          high-altitude farms where our beans grow to the careful touch of our
          baristas.
        </p>
      </div>
      <div class="about-image"></div>
    </div>
  </section>

  <!-- Modals and System States -->
  <div
    class="modal-overlay"
    id="authModal"
    onclick="closeModalOnOutsideClick(event)">
    <div class="modal-box">
      <span class="close-modal" onclick="closeModal()">&times;</span>
      <form
        id="loginForm"
        class="auth-form active"
        onsubmit="handleLogin(event)">
        <div class="form-group">
          <label>Email Address</label><input type="email" id="loginEmail" required />
        </div>
        <div class="form-group">
          <label>Password</label><input type="password" id="loginPassword" required />
        </div>
        <button type="submit" class="submit-btn" style="margin-top: 10px">
          Sign In
        </button>
      </form>
    </div>
  </div>

  <div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h3>Your Order</h3>
      <span class="close-cart" onclick="toggleCart(false)">&times;</span>
    </div>
    <div class="cart-items-list" id="cartItemsContainer"></div>
    <div class="cart-footer">
      <div class="cart-total-row">
        <span>Total:</span><span id="cartTotalPrice">$0.00</span>
      </div>
      <button class="submit-btn" onclick="submitFinalOrder()">
        Place Order
      </button>
    </div>
  </div>

  <footer>
    <p>&copy; 2026 Touch Coffee. All rights reserved.</p>
  </footer>
  <script src="js/script.js"></script>
</body>
</html>