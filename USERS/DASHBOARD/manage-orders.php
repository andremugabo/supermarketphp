<?php
include_once('../../INCLUDE/header.php');
require_once '../../API/dao/orders.php';

if ($_SESSION['current_session'] == null){
  $_SESSION['fail_msg'] = "There is no open create session";
  header("Location:./");
}

if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

// Instantiate order controller
$orderDao = new Orders();
$orders = $orderDao->getAllOrders();

?>

<main class="main">
  <header class="main-header">
    <h1>Manage Orders</h1>
    <div class="admin-actions">
      <input type="text" placeholder="Search..." />
      <span class="notification-icon" title="Notifications">🔔</span>

      <div class="dropdown">
        <button class="dropdown-toggle" id="adminDropdown">👤 <?php echo $_SESSION['admin_user']['firstname']; ?> ▾</button>
        <ul class="dropdown-menu" id="dropdownMenu">
          <li><a href="settings.php">👤 Profile</a></li>
          <li><a href="reports.php">📊 Reports</a></li>
          <li><a href="?logout=1">🚪 Logout</a></li>
        </ul>
      </div>
    </div>
  </header>

  <section class="table-wrapper">
    <button onclick="window.location.href='create-order.php'" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer;">
      ➕ Add New Order
    </button>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Order Ref</th>
          <th>Customer</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Session</th>
          <th>User</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($orders)) : ?>
          <?php foreach ($orders as $order) : ?>
            <tr>
              <td><?= htmlspecialchars($order['id']) ?></td>
              <td><?= htmlspecialchars($order['order_ref']) ?></td>
              <td><?= htmlspecialchars($order['customer_name']) ?></td>
              <td><?= htmlspecialchars($order['phone']) ?></td>
              <td><?= htmlspecialchars($order['created_at']) ?></td>
              <td><?= htmlspecialchars($order['session_id']) ?></td>
              <td><?= htmlspecialchars($order['user_name']) ?? 'N/A' ?></td>
              <td>
                <a href="add-order.php?id=<?= $order['id'] ?>"><button style="background-color: #ffc107; border: none; padding: 5px 10px; border-radius: 4px; color: #000;">Add Products</button></a>
                <!-- <a href="../../API/controller/orderController.php?action=delete&id=<?= $order['id'] ?>" onclick="return confirm('Are you sure?')"><button>Delete</button></a> -->
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="10">No orders found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</main>

<?php include_once("../../INCLUDE/footer.php"); ?>
