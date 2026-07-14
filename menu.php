<?php
session_start();

require 'db.php';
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
  <style>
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

    .menu-section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .section-title {
      text-align: center;
      font-size: 32px;
      color: #4a3728;
      margin-bottom: 5px;
    }

    .section-subtitle {
      text-align: center;
      color: #777;
      margin-bottom: 40px;
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .menu-item {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border: 1px solid #eee;
      transition: transform 0.2s;
    }

    .menu-item:hover {
      transform: translateY(-5px);
    }

    .menu-info {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      margin-bottom: 10px;
    }

    .menu-name {
      font-size: 18px;
      margin: 0;
      color: #4a3728;
    }

    .menu-price {
      font-weight: bold;
      color: #c08261;
      font-size: 18px;
    }

    .menu-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      /* Keeps the aspect ratio without distorting */
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .menu-category {
      color: #c08261;
      font-size: 12px;
      text-transform: uppercase;
      font-weight: bold;
      margin-top: -5px;
      margin-bottom: 10px;
      display: block;
      letter-spacing: 0.5px;
    }

    .menu-description {
      color: #666;
      font-size: 14px;
      line-height: 1.5;
      margin: 0 0 20px 0;
      flex-grow: 1;
    }

    .add-cart-btn {
      background: #c08261;
      color: white;
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s;
    }

    .add-cart-btn:hover {
      background: #a86f50;
    }

    .form-group {
      margin-bottom: 15px;
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .form-group input {
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
    }

    footer {
      text-align: center;
      padding: 30px;
      background: #4a3728;
      color: #fff;
      margin-top: 60px;
    }

    header {
      padding: 0;
    }
  </style>
</head>

<body>
  <header>
    <div class="nav-container">
      <a href="/index.php" class="logo">Touch<span>Coffee</span></a>
      <nav>
        <a href="/index.php">Home</a>
        <a href="/menu.php" class="menu-active">Menu</a>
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

  <section id="menu" class="menu-section">
    <h2 class="section-title">Our Favorite Brews</h2>
    <p class="section-subtitle">
      Freshly prepared everyday by our expert baristas
    </p>

    <div class="menu-grid">
      <?php
      $sql = "SELECT p.id AS product_id,p.name, p.price, p.description, p.photo, c.name AS category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.is_available = TRUE";

      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $pId = $row["product_id"];
          $safeName = htmlspecialchars($row["name"], ENT_QUOTES);
          $safePrice = number_format($row["price"], 2);
          $safeDesc = htmlspecialchars($row["description"], ENT_QUOTES);
          $safeCategory = htmlspecialchars($row["category_name"], ENT_QUOTES);

          $rawPhoto = !empty($row["photo"]) ? $row["photo"] : 'images/default-coffee.jpg';
          $safePhoto = htmlspecialchars($rawPhoto, ENT_QUOTES);

          $jsSafeName = addslashes($row["name"]);
          $jsSafePrice = (float)$row["price"];

          echo '
                <div class="menu-item">
                  <img src="' . $safePhoto . '" alt="' . $safeName . '" class="menu-image" />
                  <div class="menu-info">
                    <h3 class="menu-name">' . $safeName . '</h3>
                    <span class="menu-price">$' . $safePrice . '</span>
                  </div>
                  <span class="menu-category">' . $safeCategory . '</span>
                  <p class="menu-description">
                    ' . $safeDesc . '
                  </p>
                  <button
                    class="add-cart-btn"
                    onclick="addToCart(' . $pId . ')"
                  >
                    Add to Cart
                  </button>
                </div>';
        }
      } else {
        echo '<p style="text-align:center; grid-column: 1 / -1;">No menu items currently available. Please check back later!</p>';
      }
      $conn->close();
      ?>
    </div>
  </section>

  <div
    class="modal-overlay"
    id="authModal"
    onclick="closeModalOnOutsideClick(event)">
    <div class="modal-box">
      <span class="close-modal" onclick="closeModal()">&times;</span>
      <h3 style="margin-top:0; color:#4a3728;">Sign In</h3>
      <form
        id="loginForm"
        class="auth-form active"
        onsubmit="handleLogin(event)">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" id="loginEmail" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="loginPassword" required />
        </div>
        <button type="submit" class="submit-btn" style="margin-top: 10px; width:100%;">
          Sign In
        </button>
      </form>
    </div>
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
      <button class="submit-btn" style="width: 100%; border-radius: 8px;" onclick="submitFinalOrder()">
        Place Order
      </button>
    </div>
  </div>

  <footer>
    <p>&copy; 2026 Touch Coffee. All rights reserved.</p>
  </footer>

  <script>
    let isLoggedIn = true;
    const modal = document.getElementById("authModal");
    const loginNavBtn = document.getElementById("loginNavBtn");
    const userBadge = document.getElementById("userBadge");
    const cartBtn = document.getElementById("cartBtn");
    const cartSidebar = document.getElementById("cartSidebar");
    const cartItemsContainer = document.getElementById("cartItemsContainer");
    const cartTotalPrice = document.getElementById("cartTotalPrice");
    const cartCounter = document.getElementById("cartCounter");

    function openModal(tab) {
      modal.classList.add("active");
    }

    function closeModal() {
      modal.classList.remove("active");
    }

    function closeModalOnOutsideClick(e) {
      if (e.target === modal) closeModal();
    }

    function handleLogin(e) {
      e.preventDefault();
      isLoggedIn = true;
      loginNavBtn.style.display = "none";
      userBadge.style.display = "block";
      cartBtn.style.display = "block";
      closeModal();
      alert("Welcome to Touch Coffee! You can now complete checkout.");
    }

    function toggleCart(open) {
      if (open) {
        if (!isLoggedIn) {
          alert("Please sign in to view your cart.");
          openModal("login");
          return;
        }
        document.getElementById("cartItemsContainer").innerHTML = "<p style='text-align:center;'>Loading...</p>";
        fetchCartAndRender(); // Get the latest DB data!
        cartSidebar.classList.add("open");
      } else {
        cartSidebar.classList.remove("open");
      }
    }

    function addToCart(productId) {
      if (!isLoggedIn) {
        alert("Please sign into your account to add items to your cart.");
        openModal("login");
        return;
      }

      // Send data to PHP without reloading the page
      const formData = new FormData();
      formData.append('product_id', productId);

      fetch('function/add_cart.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            // Update the red counter bubble dynamically!
            document.getElementById('cartCounter').innerText = data.new_count;

            // You would also call a function here to fetch and render the actual cart contents for the sidebar
            toggleCart(true);
          } else {
            alert(data.message);
          }
        });
    }

    function fetchCartAndRender() {
      if (!isLoggedIn) return; // Don't fetch if they aren't logged in

      fetch('function/get_cart.php')
        .then(response => response.json())
        .then(data => {
          const cartItemsContainer = document.getElementById("cartItemsContainer");
          cartItemsContainer.innerHTML = ""; // Clear out the loading state

          if (data.status === 'success' && data.items.length > 0) {
            // Loop through the database items and build the HTML
            data.items.forEach(item => {
              const itemRow = document.createElement("div");
              itemRow.className = "cart-item";
              itemRow.innerHTML = `
                          <div class="cart-item-details">
                              <h4>${item.name}</h4>
                              <small style="color: #777;">Qty: ${item.qty} (@ $${item.price.toFixed(2)})</small>
                          </div>
                          <span class="cart-item-price">$${(item.price * item.qty).toFixed(2)}</span>
                      `;
              cartItemsContainer.appendChild(itemRow);
            });

            // Update Totals
            document.getElementById("cartTotalPrice").innerText = `$${data.subtotal.toFixed(2)}`;
            document.getElementById("cartCounter").innerText = data.total_items;
          } else {
            // Empty Cart State
            cartItemsContainer.innerHTML = "<p style='text-align:center; color:#999; margin-top:20px;'>Your cart is empty.</p>";
            document.getElementById("cartTotalPrice").innerText = "$0.00";
            document.getElementById("cartCounter").innerText = "0";
          }
        })
        .catch(error => console.error("Error fetching cart:", error));
    }

    function updateCartUI() {
      cartItemsContainer.innerHTML = "";
      let subtotal = 0;
      let totalItems = 0;

      cart.forEach((item) => {
        subtotal += item.price * item.qty;
        totalItems += item.qty;
        const itemRow = document.createElement("div");
        itemRow.className = "cart-item";
        itemRow.innerHTML = `
            <div class="cart-item-details">
              <h4>${item.name}</h4>
              <small style="color: #777;">Qty: ${item.qty} (@ $${item.price.toFixed(2)})</small>
            </div>
            <span class="cart-item-price">$${(item.price * item.qty).toFixed(2)}</span>
          `;
        cartItemsContainer.appendChild(itemRow);
      });

      cartTotalPrice.innerText = `$${subtotal.toFixed(2)}`;
      cartCounter.innerText = totalItems;
    }

    function submitFinalOrder() {
      if (!isLoggedIn) {
        alert("Please log in to place an order.");
        return;
      }

      // Disable the button temporarily so they don't click it twice!
      const submitBtn = document.querySelector('.cart-footer .submit-btn');
      submitBtn.innerText = "Processing...";
      submitBtn.disabled = true;

      fetch('function/place_order.php', {
          method: 'POST' // We use POST for submitting data
        })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            alert("Thank you! Your order #" + data.order_id + " has been placed successfully. ☕");

            // This will fetch the now-empty cart from the DB, updating the UI and bubble counter to 0!
            fetchCartAndRender();

            // Close the sidebar
            toggleCart(false);
          } else {
            alert(data.message);
          }
        })
        .catch(error => {
          console.error("Error:", error);
          alert("Something went wrong processing your order.");
        })
        .finally(() => {
          // Reset the button
          submitBtn.innerText = "Place Order";
          submitBtn.disabled = false;
        });
    }
  </script>
</body>

</html>