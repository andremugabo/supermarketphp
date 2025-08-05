<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SESSION['current_session'] == null){
  $_SESSION['fail_msg'] = "There is no open create session";
  header("Location:./");
}


if (!isset($_SESSION['admin_user'])) {
    header("Location: ../../");
    exit();
  }


  if (isset($_GET['logout'])) {
    header("location:../../");
    session_destroy();
}  



$userData = $_SESSION['admin_user'];
$userId = $userData['id'];
$session = $_SESSION['current_session'];




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../ASSETS/CSS/create-order.css" />
    <title>Order Form</title>
</head>
<body>
    <div class="container">
        <h1>Order Form</h1>
        <form action="../../API/controller/ordersController.php?action=insert" method="POST">
            <!-- <div class="form-group">
                <label for="order_ref">Order Reference</label>
                <input type="text" id="order_ref" name="order_ref" required>
            </div> -->

            <div class="form-row">
                <div class="form-group">
                    <label for="customer_name">Customer Name</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="session_id">Session ID</label>
                    <input type="text" id="session_id" name="session_id" value="<?= $session;?>" class="auto-fill" readonly>
                </div>
            </div>

            <div class="form-group">
                <label for="user_id">User ID</label>
                <input type="text" id="user_id" name="user_id" class="auto-fill" value="<?=$userId?>" readonly>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='manage-orders.php'">Back</button>
                <button type="submit" class="btn btn-primary" name="create_order">Submit Order</button>
            </div>
        </form>
    </div>

    <script>
        // Auto-fill session ID and user ID (you would replace with your actual values)
        // document.addEventListener('DOMContentLoaded', function() {
            // Generate a random session ID (in a real app, this would come from your server)
            // const sessionId = 'sess_' + Math.random().toString(36).substr(2, 9);
            // document.getElementById('session_id').value = sessionId;
            
            // Set current datetime (you can modify this as needed)
            // const now = new Date();
            // const timezoneOffset = now.getTimezoneOffset() * 60000;
            // const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
            // document.getElementById('created_at').value = localISOTime;
            
            // Set user ID (in a real app, this would come from your authentication system)
            // document.getElementById('user_id').value = 'user_12345';
        // });
    </script>
</body>
</html>