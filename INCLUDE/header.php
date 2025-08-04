<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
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
$name = htmlspecialchars($userData['firstname'] . ' ' . $userData['lastname'], ENT_QUOTES, 'UTF-8');
$role = $userData['role'];








?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SuperMart</title>

  <!-- External Styles -->
  <link rel="stylesheet" href="../../ASSETS/CSS/admin-dashboard.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="admin-container">
    
    <!-- Sidebar -->
    <aside class="sidebar" role="complementary" aria-label="Admin Sidebar">
      <header class="sidebar-header">
        <span class="logo-icon" aria-hidden="true">SM</span> <span class="sr-only">SuperMart</span>
      </header>

      <nav class="nav-links" aria-label="Main navigation">
        <?php if ($role === 'ADMIN'): ?>
            <a href="./" class="active" aria-current="page">Dashboard</a>
            <a href="manage-products.php">Manage Products</a>
            <a href="manage-orders.php">Manage Orders</a>
            <a href="manage-users.php">Manage Users</a>
            <a href="manage-session.php">Manage Session</a>
            <a href="manage-categories.php">Manage Categories</a>
            <a href="reports.php">Reports</a>
            <a href="settings.php">Settings</a>
            <a href="?logout=1">Logout</a>
        
        <?php elseif ($role === 'CASHIER'): ?>
            <a href="manage-orders.php">Manage Orders</a>
            <a href="reports.php">Reports</a>
            <a href="settings.php">Settings</a>
            <a href="?logout=1">Logout</a>
        
        <?php else: ?>
            <p style="color: white;">Access Denied</p>
        <?php endif; ?>
        </nav>

    </aside>