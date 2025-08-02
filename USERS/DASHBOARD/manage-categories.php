<?php   


include_once('../../INCLUDE/header.php');
if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
  header("Location: unauthorized.php");
  exit();
}

?>

    <main class="main">
    <header class="main-header">
      <h1>Manage Categories</h1>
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
        <button>Add New Category</button>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Category Name</th>
              <th>Description</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Dairy</td>
              <td>Milk, cheese, and dairy products</td>
              <td><button>Edit</button> <button>Delete</button></td>
            </tr>
            <!-- More rows -->
          </tbody>
        </table>
      </section>
    </main>
    <?php

include_once("../../INCLUDE/footer.php");

?>
