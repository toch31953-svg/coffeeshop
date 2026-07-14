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
        <a href="/about.php">About</a>
        <a href="/contact.php" class="menu-active">Contact</a>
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

  <section id="contact" class="contact-section">
    <h2 class="section-title">Get In Touch</h2>
    <div class="contact-container">
      <div class="contact-info">
        <h3>Our Shop</h3>
        <div class="info-block">
          <h4>Location</h4>
          <p>123 Coffee Street, Suite A<br />Brewville, CA 90210</p>
        </div>
      </div>
      <div class="contact-form-wrapper">
        <form
          action="#"
          method="POST"
          onsubmit="
              event.preventDefault();
              alert('Message sent!');
            ">
          <div class="form-group">
            <label>Your Name</label><input type="text" required placeholder="John Doe" />
          </div>
          <button type="submit" class="submit-btn">Send Message</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Modals & Cart Trackers -->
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
        <button type="submit" class="submit-btn">Sign In</button>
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