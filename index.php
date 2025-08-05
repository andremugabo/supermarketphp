<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SuperMart Login</title>
  <link rel="stylesheet" href="./ASSETS/CSS/index.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">
    <div class="logo">
      <div class="logo-icon">SM</div>
      <h1>SuperMart</h1>
    </div>
    <p class="welcome-text">Welcome back! Please sign in to your account.</p>

    <div class="card">
      <h2>Sign In</h2>

      <!-- <div class="tabs">
        <button class="active">Customer</button>
        <button>Admin</button>
        <button>Sign Up</button>
      </div> -->

      <form class="login-form"  action="./API/controller/userController.php?action=login" method="post">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="john@example.com"/>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password"/>

        <div class="options">
          <label><input type="checkbox" /> Remember me</label>
          <a href="./forgot-password.php" class="forgot-password">Forgot password?</a>
        </div>

        <button type="submit" class="sign-in" name="submit_login">Sign In →</button>
      </form>

      <!-- <div class="alert_form hide">
        <p>Login Successfully</p>
      </div> -->


      <div class="msg" style="padding: 5px;">
						<?php 
							if (isset($_SESSION['success_msg']) && !empty($_SESSION['success_msg'])) {?>
											<h6 style="background: #0fdd1d7a;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['success_msg'] ?></h6>
										<?php  $_SESSION['success_msg']="";  }else if(isset($_SESSION['fail_msg']) && !empty($_SESSION['fail_msg'])){?>
											<h6 style="background: #b71c1c8f;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['fail_msg'] ?></h6>
									<?php $_SESSION['fail_msg']="";	}			
						 ?>
			</div>

      <div class="divider">OR CONTINUE WITH</div>

      <div class="social-buttons">
        <button class="google">Google</button>
        <button class="facebook">Facebook</button>
      </div>
    </div>

    <!-- <p class="signup-footer">Don't have an account? <a href="./signup.php">Sign up here</a></p> -->
  </div>
  <!-- <script src="./ASSETS/JS/form-validation.js"></script> -->
</body>
</html>
