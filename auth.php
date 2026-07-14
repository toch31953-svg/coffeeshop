<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // --- REGISTRATION LOGIC ---
    if (isset($_POST['register'])) {
        $fname = $conn->real_escape_string($_POST['first_name']);
        $lname = $conn->real_escape_string($_POST['last_name']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
        
        if ($check_email->num_rows > 0) {
            $error = "An account with that email already exists.";
        } else {
            $sql = "INSERT INTO users (first_name, last_name, email, password_hash, role) 
                    VALUES ('$fname', '$lname', '$email', '$hashed_password', 'customer')";
            
            if ($conn->query($sql)) {
                $success = "Registration successful! You can now log in.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }

    if (isset($_POST['login'])) {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];

        $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['role'] = $user['role'];

                if($user['role'] == 'admin' || $user['role'] == 'barista') {
                    header("Location: /dashboard/index.php");
                    exit();
                }
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email address.";
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login & Register | Touch Coffee</title>
    <style>
      body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #fcf9f5; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
      .auth-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
      .logo { font-size: 28px; font-weight: bold; text-decoration: none; color: #4a3728; text-align: center; display: block; margin-bottom: 30px; }
      .logo span { color: #c08261; }
      .tabs { display: flex; margin-bottom: 20px; border-bottom: 2px solid #eee; }
      .tab-btn { flex: 1; padding: 10px; background: none; border: none; font-size: 16px; cursor: pointer; color: #999; font-weight: bold; }
      .tab-btn.active { color: #4a3728; border-bottom: 2px solid #4a3728; margin-bottom: -2px; }
      .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
      .form-group label { font-size: 14px; font-weight: 500; }
      .form-group input { padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
      .submit-btn { background: #4a3728; color: white; border: none; padding: 12px; border-radius: 6px; font-size: 16px; cursor: pointer; width: 100%; font-weight: bold; transition: background 0.2s; margin-top: 10px; }
      .submit-btn:hover { background: #3a2a1e; }
      .auth-form { display: none; }
      .auth-form.active { display: block; }
      .message { padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; }
      .error { background: #fee; color: #c00; border: 1px solid #fcc; }
      .success { background: #efe; color: #090; border: 1px solid #cfc; }
    </style>
  </head>
  <body>
    <div class="auth-container">
      <a href="index.php" class="logo">Touch<span>Coffee</span></a>

      <?php if ($error): ?>
          <div class="message error"><?php echo $error; ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
          <div class="message success"><?php echo $success; ?></div>
      <?php endif; ?>

      <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('login')">Sign In</button>
        <button class="tab-btn" onclick="switchTab('register')">Create Account</button>
      </div>

      <form id="loginForm" class="auth-form active" method="POST" action="auth.php">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <button type="submit" name="login" class="submit-btn">Sign In</button>
      </form>

      <form id="registerForm" class="auth-form" method="POST" action="auth.php">
        <div style="display: flex; gap: 10px;">
            <div class="form-group" style="flex: 1;">
              <label>First Name</label>
              <input type="text" name="first_name" required />
            </div>
            <div class="form-group" style="flex: 1;">
              <label>Last Name</label>
              <input type="text" name="last_name" required />
            </div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required minlength="6" />
        </div>
        <button type="submit" name="register" class="submit-btn">Create Account</button>
      </form>
    </div>

    <script>
      function switchTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
        
        if (tab === 'login') {
          document.querySelector('.tab-btn:nth-child(1)').classList.add('active');
          document.getElementById('loginForm').classList.add('active');
        } else {
          document.querySelector('.tab-btn:nth-child(2)').classList.add('active');
          document.getElementById('registerForm').classList.add('active');
        }
      }
    </script>
  </body>
</html>