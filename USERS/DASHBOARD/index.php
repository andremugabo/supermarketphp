<?php   


include_once('../../INCLUDE/header.php');

?>

    <!-- Main content -->
    <main class="main">
    <header class="main-header">
      <h1>Dashboard Overview</h1>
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


      <div class="msg" style="padding: 5px;">
						<?php 
							if (isset($_SESSION['success_msg']) && !empty($_SESSION['success_msg'])) {?>
											<h1 style="background: #0fdd1d7a;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['success_msg'] ?></h1>
										<?php  $_SESSION['success_msg']="";  }else if(isset($_SESSION['fail_msg']) && !empty($_SESSION['fail_msg'])){?>
											<h1 style="background: #b71c1c8f;padding: 5px;width: 100%;text-align: center;"><?= $_SESSION['fail_msg'] ?></h1>
									<?php $_SESSION['fail_msg']="";	}			
						 ?>
			</div>

      <section class="cards">
        <div class="card">
          <h3>Total Products</h3>
          <p>325</p>
        </div>
        <div class="card">
          <h3>Orders Today</h3>
          <p>82</p>
        </div>
        <div class="card">
          <h3>Registered Users</h3>
          <p>1,042</p>
        </div>
        <div class="card">
          <h3>Revenue</h3>
          <p>$12,493</p>
        </div>
      </section>

      <section class="tables">
        <div class="table-wrapper">
          <h2>Recent Orders</h2>
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Total</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#1001</td>
                <td>John Doe</td>
                <td><span class="badge shipped">Shipped</span></td>
                <td>$49.99</td>
                <td>Jul 30, 2025</td>
              </tr>
              <tr>
                <td>#1002</td>
                <td>Mary Smith</td>
                <td><span class="badge pending">Pending</span></td>
                <td>$89.50</td>
                <td>Jul 30, 2025</td>
              </tr>
              <tr>
                <td>#1003</td>
                <td>Alex Kim</td>
                <td><span class="badge delivered">Delivered</span></td>
                <td>$12.00</td>
                <td>Jul 29, 2025</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
 <?php

  include_once("../../INCLUDE/footer.php");

?>
