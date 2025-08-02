<?php   


include_once('../../INCLUDE/header.php');

?>

    <main class="main">
    <header class="main-header">
      <h1>Manage Orders</h1>
      <div class="admin-actions">
        <input type="text" placeholder="Search..." />
        <span class="notification-icon" title="Notifications">🔔</span>

        <div class="dropdown">
          <button class="dropdown-toggle" id="adminDropdown">👤 <?php echo $name; ?> ▾</button>
          <ul class="dropdown-menu" id="dropdownMenu">
            <li><a href="settings.php">👤 Profile</a></li>
            <li><a href="reports.php">📊 Reports</a></li>
            <li><a href="?logout=1">🚪 Logout</a></li>
          </ul>
        </div>

      </div>
    </header>
      <section class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Date</th>
              <th>Status</th>
              <th>Total</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>#1234</td>
              <td>John Doe</td>
              <td>2025-07-30</td>
              <td>Shipped</td>
              <td>$45.60</td>
              <td><button>View</button> <button>Update</button></td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
    <?php

include_once("../../INCLUDE/footer.php");

?>