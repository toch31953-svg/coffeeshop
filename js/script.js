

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