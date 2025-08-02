<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SuperMart - Sign Up</title>
  <link rel="stylesheet" href="./ASSETS/CSS/index.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">
    <div class="logo">
      <div class="logo-icon">SM</div>
      <h1>SuperMart</h1>
    </div>
    <p class="welcome-text">Create your account and start shopping with ease.</p>

    <div class="card">
      <h2>Sign Up</h2>

      <form class="login-form" action="./API/controller/userController.php?action=signup"  method="post">
        <label>Full Name</label>
        <input type="text" placeholder="John Doe"/>

        <label>Email Address</label>
        <input type="email" placeholder="john@example.com"/>

        <label>Password</label>
        <input type="password" placeholder="Create a password"/>

        <label>Confirm Password</label>
        <input type="password" placeholder="Confirm your password"/>

        <button type="submit" class="sign-in">Create Account</button>
      </form>

      <div class="msg">
						<?php 
							if (isset($_SESSION['success_msg']) && !empty($_SESSION['success_msg'])) {?>
											<h1 style="background: #0fdd1d7a;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['success_msg'] ?></h1>
										<?php  $_SESSION['success_msg']="";  }else if(isset($_SESSION['fail_msg']) && !empty($_SESSION['fail_msg'])){?>
											<h1 style="background: #b71c1c8f;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['fail_msg'] ?></h1>
									<?php $_SESSION['fail_msg']="";	}			
						 ?>
			</div>

      <div class="divider">OR SIGN UP WITH</div>

      <div class="social-buttons">
        <button class="google">Google</button>
        <button class="facebook">Facebook</button>
      </div>
    </div>

    <p class="signup-footer">Already have an account? <a href="./">Sign in here</a></p>
  </div>
  <script src="./ASSETS/JS/form-validation.js"></script>
</body>
</html>
