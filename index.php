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
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* Smooth page section heights */
    section {
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px 20px;
    }

    /* Keep the order block hidden initially */
    #order-section {
      display: none;
      background-color: #fff;
    }
  </style>
</head>

<body>
  <!-- Unified Sticky Header Bar -->
  <header>
    <div class="nav-container">
      <a href="/index.php" class="logo">Touch<span>Coffee</span></a>
      <nav>
        <a href="/index.php" class="menu-active">Home</a>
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

  <!-- 1. HOME MODULE SECTION -->
  <section id="home-section" class="hero">
    <div class="hero-content">
      <h1>Start Your Day with the Right Touch</h1>
      <p>Expertly roasted beans, crafted passionately for every cup.</p>
      <a href="/menu.php" class="btn">Explore Our Menu</a>
    </div>
  </section>

  <!-- Why Choose Us Banner (Part of Home view context) -->
  <section class="features" style="min-height: auto; margin: 40px auto">
    <div class="feature-card">
      <h3>Premium Beans</h3>
      <p>
        We source the finest, ethically-grown coffee beans from top regions
        around the world.
      </p>
    </div>
    <div class="feature-card">
      <h3>Expert Roasting</h3>
      <p>
        Our master roasters bring out the unique flavor profiles and rich
        aromas of every batch.
      </p>
    </div>
    <div class="feature-card">
      <h3>Cozy Atmosphere</h3>
      <p>
        The perfect space to relax, get some work done, or catch up with good
        friends.
      </p>
    </div>
  </section>

  <!-- 2. MENU MODULE SECTION -->
  <section
    id="menu-section"
    class="menu-section"
    style="background-color: white">
    <h2 class="section-title">Our Favorite Brews</h2>
    <p class="section-subtitle">
      Freshly prepared everyday by our expert baristas
    </p>

    <div class="menu-grid">
      <?php
      // Fetch only products that are marked as available (In Stock)
      $sql = "SELECT name, price, description FROM products WHERE is_available = TRUE";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        // Loop through each drink in the database
        while ($row = $result->fetch_assoc()) {
          // Sanitize data to prevent XSS attacks
          $safeName = htmlspecialchars($row["name"], ENT_QUOTES);
          $safePrice = number_format($row["price"], 2);
          $safeDesc = htmlspecialchars($row["description"], ENT_QUOTES);

          // Output the HTML for each item
          echo '
                  <div class="menu-item">
                    <div class="menu-info">
                      <h3 class="menu-name">' . $safeName . '</h3>
                      <span class="menu-price">$' . $safePrice . '</span>
                    </div>
                    <p class="menu-description">
                      ' . $safeDesc . '
                    </p>
                  </div>';
        }
      } else {
        // Fallback message if the menu is completely empty
        echo '<p style="text-align:center; grid-column: 1 / -1; color: #777;">Our menu is currently being updated. Please check back soon!</p>';
      }
      ?>
    </div>
  </section>

  <!-- 3. ABOUT MODULE SECTION -->
  <section id="about-section" class="about-section">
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
        <p>
          Whether you're starting a busy workday, meeting an old friend, or
          simply taking a moment for yourself, we're here to make sure your
          day begins with the perfect touch.
        </p>
      </div>
      <div class="about-image"></div>
    </div>
  </section>

  <!-- 4. CONTACT MODULE SECTION -->
  <section
    id="contact-section"
    class="contact-section"
    style="background-color: white">
    <h2 class="section-title">Get In Touch</h2>
    <p class="section-subtitle">
      We would love to hear from you or see you at our shop
    </p>

    <div class="contact-container">
      <div class="contact-info">
        <h3>Our Shop</h3>
        <div class="info-block">
          <h4>Location</h4>
          <p>123 Coffee Street, Suite A<br />Brewville, CA 90210</p>
        </div>
        <div class="info-block">
          <h4>Hours</h4>
          <p>
            Monday - Friday: 6:00 AM - 7:00 PM<br />Saturday - Sunday: 7:00 AM
            - 6:00 PM
          </p>
        </div>
        <div class="info-block">
          <h4>Contact Info</h4>
          <p>Phone: (555) 123-4567<br />Email: hello@touchcoffee.com</p>
        </div>
      </div>

      <div class="contact-form-wrapper">
        <form
          action="#"
          method="POST"
          onsubmit="
              event.preventDefault();
              alert('Message logged successfully!');
            ">
          <div class="form-group">
            <label>Your Name</label>
            <input type="text" required placeholder="John Doe" />
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" required placeholder="john@example.com" />
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea
              style="
                  width: 100%;
                  padding: 12px;
                  border: 1px solid #ddd;
                  border-radius: 4px;
                  background: #fafafa;
                "
              rows="4"
              required
              placeholder="Tell us what's on your mind..."></textarea>
          </div>
          <button type="submit" class="submit-btn">Send Message</button>
        </form>
      </div>
    </div>
  </section>


  <!-- 6. THE LOCKED ORDER MODULE SECTION (Revealed only after authentication success) -->
  <section id="order-section" class="menu-section">
    <h2 class="section-title" style="color: #2e7d32">
      🛒 Place Your Store Order
    </h2>
    <p class="section-subtitle">
      Select your cups below to assemble your checkout bag
    </p>

    <div class="menu-grid">
      <div class="menu-item" style="border-left-color: #2e7d32">
        <div class="menu-info">
          <h4>Signature Touch Latte</h4>
          <strong>$4.25</strong>
        </div>
        <button
          class="order-btn"
          style="background-color: #2e7d32"
          onclick="pushToBasket('Signature Touch Latte', 4.25)">
          Add to Order
        </button>
      </div>
      <div class="menu-item" style="border-left-color: #2e7d32">
        <div class="menu-info">
          <h4>Espresso Macchiato</h4>
          <strong>$3.50</strong>
        </div>
        <button
          class="order-btn"
          style="background-color: #2e7d32"
          onclick="pushToBasket('Espresso Macchiato', 3.5)">
          Add to Order
        </button>
      </div>
      <div class="menu-item" style="border-left-color: #2e7d32">
        <div class="menu-info">
          <h4>Caramel Cold Brew</h4>
          <strong>$4.75</strong>
        </div>
        <button
          class="order-btn"
          style="background-color: #2e7d32"
          onclick="pushToBasket('Caramel Cold Brew', 4.75)">
          Add to Order
        </button>
      </div>
    </div>
  </section>

  <!-- Shopping Slider Tray -->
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
      <button class="submit-btn" style="width: 100%; border-radius: 8px;" onclick="submitFinalOrder()">
        Place Order
      </button>
    </div>
  </div>

  <!-- New Rich Footer Section -->
  <footer class="rich-footer">
    <div class="footer-container">
      <!-- Column 1: Get In Touch -->
      <div class="footer-column">
        <h3>GET IN TOUCH</h3>
        <ul class="footer-info-list">
          <li>📍 Location, Phnom Penh City, Cambodia</li>
          <li>📞 +85587924826</li>
          <li>✉️ pichdara379@gmail.com</li>
        </ul>
      </div>

      <!-- Column 2: Follow Us -->
      <div class="footer-column">
        <h3>FOLLOW US</h3>
        <p>My social media accounts</p>
        <div class="social-icons">
          <a href="#" class="social-box">🐦</a>
          <a href="#" class="social-box">f</a>
          <a href="#" class="social-box">📸</a>
          <a href="#" class="social-box">▶</a>
        </div>
      </div>

      <!-- Column 3: Open Hours -->
      <div class="footer-column">
        <h3>OPEN HOURS</h3>
        <div class="hours-block">
          <h4>MONDAY - FRIDAY</h4>
          <p>07:00 AM - 08:00 PM</p>
          <h4 style="margin-top: 10px">SATURDAY - SUNDAY</h4>
          <p>01:00 PM - 09:00 PM</p>
        </div>
      </div>

      <!-- Column 4: Newsletter -->
      <div class="footer-column">
        <h3>NEWSLETTER</h3>
        <p>Sign up form for customer</p>
        <form
          class="newsletter-form"
          onsubmit="
              event.preventDefault();
              alert('Thank you for subscribing!');
            ">
          <input type="email" placeholder="Your Email" required />
          <button type="submit">Sign Up</button>
        </form>
      </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="footer-bottom">
      <p>&copy; 2026 Touch Coffee. All rights reserved.</p>
    </div>
  </footer>
</body>
<script src="js/script.js"></script>
</html>