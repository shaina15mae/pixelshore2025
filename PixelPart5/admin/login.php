<?php
session_start();
require_once '../includes/db.php'; 

$message = "";

// regquest from database  and check accounts 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); 
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");

    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        // login success
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: pixelShore.php");
        exit;
    } else {
        $message = "❌ Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pixel Shore Login/Sign Up</title>
    <link rel="stylesheet" href="login.css" />
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  </head>
  

  
  <body>

    <?php if (!empty($message)): ?>
      <div style="color: red; text-align: center; margin-bottom: 10px;">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <div class="login-container">
      <div class="login-header">
        <h1>Welcome Back</h1>
        <p>Please sign in to your account</p>
      </div>

      <div class="user-type-toggle">
        <button class="toggle-btn active" data-type="user">User Login</button>
        <button class="toggle-btn" data-type="admin">Admin Login</button>
      </div>

      <div id="message" class="message"></div>

      <!-- Login Form -->
     <form id="loginForm" class="login-section active" method="POST" action="">
        <div class="form-group">
          <label for="email">Email</label>
            <input type="text" id="email" name="email" class="form-input" required />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-container">
            <input
              type="password"
              id="password"
              name="password"
              class="form-input"
              required
            />
            <button type="button" class="password-toggle" id="passwordToggle">
              ◉
            </button>
          </div>
          <div class="forgot-password">
            <a href="#" id="forgotPasswordLink">Forgot Password?</a>
          </div>
        </div>

        <button type="submit" class="login-btn" id="loginBtn">Log In</button>

        <div class="divider"><span>or</span></div>

        <div class="signup-link">
          <a href="#" id="signupLink">
            Don't have an account?
            <span>Sign Up</span>
          </a>
        </div>
      </form>

      <!-- Signup Form -->
      <div class="signup-section" id="signupSection">
        <a href="#" class="back-to-login" id="backToLogin">Back to login</a>

       <form id="signupForm" method="POST" action="signup_process.php">
          <div class="form-group">
            <label for="signupEmail">Email</label>
            <input
              type="email"
              id="signupEmail"
              name="email"
              class="form-input"
              required
            />
          </div>

          <div class="form-group">
            <label for="signupPassword">Password</label>
            <div class="password-container">
              <input
                type="password"
                id="signupPassword"
                name="password"
                class="form-input"
                required/>
              <button
            type="button"
            class="password-toggle"
            id="confirmPasswordToggle">
            <i class="fa-solid fa-eye"></i>
          </button>

        </div>
        <div class="password-strength" id="passwordStrength">
          <div class="password-strength-bar"></div>
          <div class="password-strength-text"></div>
        </div>
      </div>

      <div class="form-group">
        <label for="confirmPassword">Confirm Password</label>
        <div class="password-container">
          <input
            type="password"
            id="confirmPassword"
            name="confirmPassword"
            class="form-input"
            required
          />
          <button
        type="button"
        class="password-toggle"
        id="signupPasswordToggle"
      >
        <i class="fa-solid fa-eye"></i>
      </button>

            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

          <div class="form-group">
            <label for="signupPhone">Phone</label>
            <input
              type="tel"
              id="signupPhone"
              name="phone"
              class="form-input"
              required
            />
          </div>

          <button type="submit" class="login-btn" id="signupBtn">
           Sign Up
          </button>
        </form>
      </div>

      <div class="footer-links">
        <a href="#" id="privacyPolicyLink">Privacy Policy</a>
        <a href="#" id="termsLink">Terms of Service</a>
      </div>
    </div>
    <!--  Modal Section -->
<div id="modalOverlay" class="modal-overlay">
  <div class="modal-content">
    <h2 id="modalTitle">Modal Title</h2>
    <div id="modalText" class="modal-text"></div>
    <button id="closeModal" class="close-modal">Close</button>
  </div>
</div>

      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="login.js"></script>
  </body>
</html>
