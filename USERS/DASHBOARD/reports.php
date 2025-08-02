<?php   
session_start();

if (!isset($_SESSION['admin_user'])) {
    header("Location: ../login.php");
    exit();
}

$userData = $_SESSION['admin_user'];
$name = htmlspecialchars($userData['firstname'] . ' ' . $userData['lastname'], ENT_QUOTES, 'UTF-8');

include_once('../../INCLUDE/header.php');
?>

<main class="main">
  <!-- Header -->
  <header class="main-header">
    <h1>Reports & Analytics</h1>
    <div class="admin-actions">
      <input type="text" placeholder="Search reports..." />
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

  <!-- Report Overview Cards -->
  <section class="cards">
    <div class="card">
      <h3>Total Sales</h3>
      <p>$54,230</p>
    </div>
    <div class="card">
      <h3>New Users</h3>
      <p>128</p>
    </div>
    <div class="card">
      <h3>Pending Orders</h3>
      <p>17</p>
    </div>
    <div class="card">
      <h3>Low Stock Items</h3>
      <p>5</p>
    </div>
  </section>

  <!-- Analytics and Downloads -->
  <section class="report-wrapper">
    <h2>Quick Report Downloads</h2>
    <p>You can generate and download reports below:</p>

    <div class="report-buttons">
      <button onclick="window.location.href='download-sales.php'">📈 Sales Report</button>
      <button onclick="window.location.href='download-users.php'">👥 User Activity</button>
      <button onclick="window.location.href='download-inventory.php'">📦 Inventory Report</button>
    </div>

    <div class="report-charts">
      <div class="chart-placeholder">[📊 Sales Chart Coming Soon]</div>
      <div class="chart-placeholder">[📈 User Growth Coming Soon]</div>
    </div>
  </section>
</main>

<?php include_once("../../INCLUDE/footer.php"); ?>
