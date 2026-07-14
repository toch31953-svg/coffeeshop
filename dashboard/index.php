<?php
session_start();
require '../db.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'barista')) {
    header("Location: /auth.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $update_sql = "UPDATE orders SET status = '$new_status' WHERE id = $order_id";
    if ($conn->query($update_sql)) {
        $message = "Order #$order_id updated to " . ucfirst($new_status) . ".";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $desc = $conn->real_escape_string($_POST['description']);
    $photo = 'images/default-coffee.jpg'; // Fallback if no image is uploaded
    $upload_ok = true;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../images/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_types)) {
            // Generate a unique filename so we don't accidentally overwrite existing images
            $new_filename = uniqid('drink_') . '.' . $file_extension;
            $target_file = $target_dir. $new_filename;
            
            // Move the file from the temporary server location to our images folder
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo = str_replace("../", "", $target_file);
            } else {
                $message = "Error: Could not save the image to the folder. Check folder permissions.";
                $upload_ok = false;
            }
        } else {
            $message = "Error: Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
            $upload_ok = false;
        }
    }

    if ($upload_ok) {
        $insert_sql = "INSERT INTO products (category_id, name, price, description, photo) VALUES ($category_id, '$name', $price, '$desc', '$photo')";
        if ($conn->query($insert_sql)) {
            $message = "New drink '$name' added to the menu!";
        } else {
            $message = "Error adding product: " . $conn->error;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product_submit'])) {
    $product_id = (int)$_POST['product_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $desc = $conn->real_escape_string($_POST['description']);
    
    $photo_update_sql = "";
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../images/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
        
        $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_types)) {
            $new_filename = uniqid('drink_') . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $old_photo_query = $conn->query("SELECT photo FROM products WHERE id = $product_id");
                if ($old_photo_query->num_rows > 0) {
                    $old_photo = $old_photo_query->fetch_assoc()['photo'];
                    if (!empty($old_photo) && $old_photo !== 'images/default-coffee.jpg' && file_exists("../".$old_photo)) {
                        unlink("../".$old_photo);
                    }
                }

                $new_photo = str_replace("../", "", $target_file);
                $photo_update_sql = ", photo = '$new_photo'";
            }
        }
    }

    $update_sql = "UPDATE products SET category_id = $category_id, name = '$name', price = $price, description = '$desc' $photo_update_sql WHERE id = $product_id";
    if ($conn->query($update_sql)) {
        $message = "Product '$name' updated successfully!";
    } else {
        $message = "Error updating product.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_availability'])) {
    $product_id = (int)$_POST['product_id'];
    $toggle_sql = "UPDATE products SET is_available = NOT is_available WHERE id = $product_id";
    $conn->query($toggle_sql);
    $message = "Product availability updated.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $product_id = (int)$_POST['product_id'];
  
    $photo_to_delete = '';
    $photo_query = $conn->query("SELECT photo FROM products WHERE id = $product_id");
    if ($photo_query->num_rows > 0) {
        $row = $photo_query->fetch_assoc();
        $photo_to_delete = $row['photo'];
    }
    $delete_sql = "DELETE FROM products WHERE id = $product_id";
    
    if ($conn->query($delete_sql)) {
        $message = "Product permanently deleted.";
        if (!empty($photo_to_delete) && $photo_to_delete !== 'images/default-coffee.jpg') {
            if (file_exists("../".$photo_to_delete)) {
                unlink("../".$photo_to_delete); 
            }
        }
    } else {
        $message = "Cannot delete this product. It is likely tied to an existing customer order.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $cat_name = $conn->real_escape_string($_POST['category_name']);
    $insert_cat_sql = "INSERT INTO categories (name) VALUES ('$cat_name')";
    if ($conn->query($insert_cat_sql)) {
        $message = "Category '$cat_name' created successfully!";
    } else {
        $message = "Error creating category: " . $conn->error;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category'])) {
    $category_id = (int)$_POST['category_id'];
    $delete_cat_sql = "DELETE FROM categories WHERE id = $category_id";
    if ($conn->query($delete_cat_sql)) {
        $message = "Category permanently deleted.";
    } else {
        $message = "Cannot delete this category. Make sure there are no products assigned to it first.";
    }
}


$edit_mode = false;
$edit_data = [];
if (isset($_GET['edit_product_id'])) {
    $edit_id = (int)$_GET['edit_product_id'];
    $edit_query = $conn->query("SELECT * FROM products WHERE id = $edit_id");
    if ($edit_query->num_rows > 0) {
        $edit_mode = true;
        $edit_data = $edit_query->fetch_assoc();
    }
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Touch Coffee</title>
    <style>
      /* --- Base & Header Styles --- */
      body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #fcf9f5; color: #333; }
      header { background: #4a3728; color: white; padding: 15px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
      .nav-container { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
      .logo { font-size: 24px; font-weight: bold; text-decoration: none; color: #fff; }
      .logo span { color: #c08261; }
      .nav-links a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; }
      .role-badge { background: #c08261; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-left: 10px; }

      .dashboard-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
      .alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
      .section-title { color: #4a3728; border-bottom: 2px solid #e6dfd9; padding-bottom: 10px; margin: 40px 0 20px 0; font-size: 24px; }

      /* --- Orders Grid --- */
      .orders-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 25px; }
      .order-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #4a3728; display: flex; flex-direction: column; }
      .order-card.status-completed { border-top-color: #28a745; opacity: 0.7; }
      .order-card.status-cancelled { border-top-color: #dc3545; opacity: 0.6; }
      .order-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
      .order-items { list-style: none; padding: 0; margin: 0 0 20px 0; flex-grow: 1; background: #fcf9f5; padding: 15px; border-radius: 8px; }
      .order-items li { padding: 5px 0; font-weight: 500; font-size: 15px; border-bottom: 1px dashed #e6dfd9; }
      .order-actions { border-top: 1px solid #eee; padding-top: 15px; display: flex; gap: 10px; }
      .update-btn { background: #4a3728; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: bold; }

      /* --- Inventory & Category Section --- */
      /* Layout split: Forms on the left (1fr), Tables on the right (2fr) */
      .inventory-layout { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start; margin-bottom: 40px; }
      
      .form-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
      .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
      .form-group label { font-size: 14px; font-weight: bold; color: #555; }
      .form-group input, .form-group select, .form-group textarea { padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: inherit; }
      .submit-btn { background: #c08261; color: white; border: none; padding: 12px; border-radius: 6px; width: 100%; font-weight: bold; cursor: pointer; margin-top: 10px; }

      .menu-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
      .menu-table th, .menu-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
      .menu-table th { background: #4a3728; color: white; }
      .status-active { color: #28a745; font-weight: bold; }
      .status-inactive { color: #dc3545; font-weight: bold; }
      
      .action-btns { display: flex; gap: 5px; }
      .btn-small { padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold; color: white; }
      .btn-toggle { background: #6c757d; }
      .btn-delete { background: #dc3545; }
    </style>
  </head>
  <body>
    <header>
      <div class="nav-container">
        <a href="index.php" class="logo">Touch<span>Coffee</span></a>
        <div class="nav-links">
          <span>Hello, <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
          <span class="role-badge"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
          <a href="/logout.php">Logout</a>
          <a href="index.php">Live Site</a>
        </div>
      </div>
    </header>

    <div class="dashboard-container">
      <?php if ($message): ?>
          <div class="alert"><?php echo $message; ?></div>
      <?php endif; ?>

      <h2 class="section-title">Live Order Queue</h2>
      <div class="orders-grid">
        <?php
        $sql = "SELECT o.id, o.status, o.created_at, u.first_name, u.last_name 
                FROM orders o JOIN users u ON o.user_id = u.id 
                ORDER BY CASE WHEN o.status = 'pending' THEN 1 ELSE 2 END, o.created_at ASC LIMIT 6";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($order = $result->fetch_assoc()) {
                $css_class = "status-" . strtolower($order['status']);
                echo '<div class="order-card ' . $css_class . '">
                  <div class="order-header">
                    <div><h3 style="margin:0;">Order #' . $order['id'] . '</h3>
                    <small>👤 ' . htmlspecialchars($order['first_name']) . '</small></div>
                  </div>
                  <ul class="order-items">';
                
                $items_sql = "SELECT oi.quantity, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $order['id'];
                $items_result = $conn->query($items_sql);
                while ($item = $items_result->fetch_assoc()) {
                    echo '<li><strong>' . $item['quantity'] . 'x</strong> ' . htmlspecialchars($item['name']) . '</li>';
                }

                echo '</ul>
                  <form method="POST" action="" class="order-actions">
                    <input type="hidden" name="order_id" value="' . $order['id'] . '">
                    <select name="status" style="flex-grow:1; padding:10px;">
                      <option value="pending" ' . ($order['status'] == 'pending' ? 'selected' : '') . '>Pending</option>
                      <option value="completed" ' . ($order['status'] == 'completed' ? 'selected' : '') . '>Completed</option>
                    </select>
                    <button type="submit" name="update_status" class="update-btn">Save</button>
                  </form>
                </div>';
            }
        } else {
            echo '<p>No pending orders.</p>';
        }
        ?>
      </div>

      <h2 class="section-title">Store Management</h2>
      
      <div class="inventory-layout">
        
        <div>
          <div class="form-card">
            <h3 style="margin-top:0;">Add New Category</h3>
            <form method="POST" action="">
              <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" required placeholder="e.g. Pastries">
              </div>
              <button type="submit" name="add_category" class="submit-btn" style="background:#4a3728;">+ Create Category</button>
            </form>
          </div>

          <div class="form-card">
            <h3 style="margin-top:0; <?php echo $edit_mode ? 'color:#c08261;' : ''; ?>">
                <?php echo $edit_mode ? '✎ Edit Menu Item' : 'Add New Drink / Item'; ?>
            </h3>
            <form method="POST" action="" enctype="multipart/form-data">
              <?php if($edit_mode): ?>
                  <input type="hidden" name="product_id" value="<?php echo $edit_data['id']; ?>">
              <?php endif; ?>

              <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="name" required value="<?php echo $edit_mode ? htmlspecialchars($edit_data['name']) : ''; ?>">
              </div>
              
              <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" required value="<?php echo $edit_mode ? $edit_data['price'] : ''; ?>">
              </div>
              
              <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                  <?php
                  $cat_dropdown = $conn->query("SELECT * FROM categories");
                  while($cat_opt = $cat_dropdown->fetch_assoc()) {
                      $selected = ($edit_mode && $edit_data['category_id'] == $cat_opt['id']) ? 'selected' : '';
                      echo '<option value="' . $cat_opt['id'] . '" ' . $selected . '>' . htmlspecialchars($cat_opt['name']) . '</option>';
                  }
                  ?>
                </select>
              </div>
              
              <div class="form-group">
                <label>Upload Image <?php echo $edit_mode ? '(Optional)' : ''; ?></label>
                <input type="file" name="photo" accept="image/*">
                <?php if($edit_mode): ?>
                    <small style="color:#777;">Leave blank to keep the current image.</small>
                <?php else: ?>
                    <small style="color:#777;">Leave blank to use default image.</small>
                <?php endif; ?>
              </div>

              <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" required><?php echo $edit_mode ? htmlspecialchars($edit_data['description']) : ''; ?></textarea>
              </div>
              
              <!-- Dynamic Submit Buttons -->
              <?php if($edit_mode): ?>
                  <button type="submit" name="edit_product_submit" class="submit-btn" style="background:#28a745;">Save Changes</button>
                  <a href="/dashboard/index.php" class="cancel-btn">Cancel Edit</a>
              <?php else: ?>
                  <button type="submit" name="add_product" class="submit-btn">+ Add to Menu</button>
              <?php endif; ?>
            </form>
          </div>
        </div>

        <div>
          <h3 style="margin-top:0; color:#4a3728;">Existing Categories</h3>
          <table class="menu-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th style="width: 100px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $cat_table_sql = "SELECT * FROM categories ORDER BY id ASC";
              $categories = $conn->query($cat_table_sql);
              
              if ($categories->num_rows > 0) {
                  while ($c = $categories->fetch_assoc()) {
                      echo '<tr>
                        <td>' . $c['id'] . '</td>
                        <td><strong>' . htmlspecialchars($c['name']) . '</strong></td>
                        <td class="action-btns">
                          <form method="POST" action="" style="display:inline;" onsubmit="return confirm(\'Warning: Deleting a category will fail if products are still assigned to it. Proceed?\');">
                            <input type="hidden" name="category_id" value="' . $c['id'] . '">
                            <button type="submit" name="delete_category" class="btn-small btn-delete">Delete</button>
                          </form>
                        </td>
                      </tr>';
                  }
              } else {
                  echo '<tr><td colspan="3">No categories found.</td></tr>';
              }
              ?>
            </tbody>
          </table>

          <h3 style="margin-top:0; color:#4a3728;">Existing Menu Items</h3>
          <table class="menu-table">
            <thead>
              <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $prod_sql = "SELECT p.id, p.name, p.price, p.is_available, c.name as cat_name 
                           FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           ORDER BY p.id DESC";
              $products = $conn->query($prod_sql);
              
              if ($products->num_rows > 0) {
                  while ($p = $products->fetch_assoc()) {
                      $status_text = $p['is_available'] ? '<span class="status-active">In Stock</span>' : '<span class="status-inactive">Sold Out</span>';
                      
                      echo '<tr>
                        <td><strong>' . htmlspecialchars($p['name']) . '</strong></td>
                        <td><small style="color:#777;">' . htmlspecialchars($p['cat_name']) . '</small></td>
                        <td>$' . number_format($p['price'], 2) . '</td>
                        <td>' . $status_text . '</td>
                        <td class="action-btns">
                            <a href="?edit_product_id=' . $p['id'] . '#inventory-section" class="btn-small btn-edit" style="background:#28a745;">Edit</a>
                          <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="product_id" value="' . $p['id'] . '">
                            <button type="submit" name="toggle_availability" class="btn-small btn-toggle">Toggle</button>
                          </form>
                          <form method="POST" action="" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this drink?\');">
                            <input type="hidden" name="product_id" value="' . $p['id'] . '">
                            <button type="submit" name="delete_product" class="btn-small btn-delete">Delete</button>
                          </form>
                        </td>
                      </tr>';
                  }
              } else {
                  echo '<tr><td colspan="5">No products found.</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </body>
</html>