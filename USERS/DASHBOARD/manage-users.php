<?php
include_once('../../INCLUDE/header.php');
if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<main class="main">
    <header class="main-header">
        <h1>Manage Users</h1>
        <div class="admin-actions">
            <input type="text" placeholder="Search..." />
            <span class="notification-icon" title="Notifications">🔔</span>

            <div class="dropdown">
                <button class="dropdown-toggle" id="adminDropdown">👤 <?php echo htmlspecialchars($name); ?> ▾</button>
                <ul class="dropdown-menu" id="dropdownMenu">
                    <li><a href="settings.php">👤 Profile</a></li>
                    <li><a href="reports.php">📊 Reports</a></li>
                    <li><a href="logout.php">🚪 Logout</a></li>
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

    <!-- Button to Open Modal -->
    <div style="margin: 20px 0; text-align: right;">
    <button id="openModalBtn" style="
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    ">
        ➕ Register New User
    </button>
</div>

<!-- Optional hover effect with JavaScript if you're not using CSS -->
<script>
    const btn = document.getElementById('openModalBtn');
    btn.addEventListener('mouseover', () => btn.style.backgroundColor = '#218838');
    btn.addEventListener('mouseout', () => btn.style.backgroundColor = '#28a745');
</script>


    <!-- Register Modal -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeModalBtn">&times;</span>
        <h2>Register New User</h2>
        <form method="POST" action="../../API/controller/userController.php?action=insert" enctype="multipart/form-data" class="register-form">
            <label>
                First Name:
                <input type="text" name="firstname" required>
            </label>

            <label>
                Last Name:
                <input type="text" name="lastname" required>
            </label>

            <label>
                Email:
                <input type="email" name="email" required>
            </label>

            <label>
                Role:
                <select name="role" required>
                    <option value="ADMIN">Admin</option>
                    <option value="CASHIER">Cashier</option>
                </select>
            </label>

            <label>
                Password:
                <input type="password" name="password" required>
            </label>

            <label>
                Profile Picture:
                <input type="file" name="picture" accept="image/*">
            </label>

            <button type="submit" name="register" class="submit-btn">Register User</button>
        </form>
    </div>
</div>


    <!-- Registered Users Table -->
    <section class="table-wrapper">
        <h2>Registered Users</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Picture</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                  require_once("../../API/dao/users.php");
                  $users = new users();
                  $num = 0;
                  if($users -> selectAllAdmins()):
                    foreach ($users->selectAllAdmins() as $user) { 
                      $num++;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($num); ?></td>
                        <td>
                            <img src="../../ASSETS/IMAGES/UPLOADS/<?php echo htmlspecialchars($user['picture']); ?>" alt="User Pic" width="25" height="25" style="border-radius: 50%;">
                        </td>
                        <td><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td>
                          <?php if ($user['active'] == 1): ?>
                            <span style="background-color: #d4edda; color: #155724; padding: 2px 4px; border-radius: 4px; display: inline-block;">
                              Active
                            </span>
                          <?php else: ?>
                            <span style="background-color: #f8d7da; color: #721c24; padding: 2px 4px; border-radius: 4px; display: inline-block;">
                              Inactive
                            </span>
                          <?php endif; ?>
                        </td>
                        <td style="display: flex; gap: 10px;">
                          <a href="edit-user.php?id=<?php echo $user['id']; ?>">
                              <button style="
                                  background-color: #007bff;
                                  color: white;
                                  border: none;
                                  padding: 6px 12px;
                                  border-radius: 4px;
                                  cursor: pointer;
                                  font-size: 14px;
                                  transition: background-color 0.3s ease;">
                                  ✏️ Edit
                              </button>
                          </a>

                          <a href="../../API/controller/userController.php?action=delete&id=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">
                              <button style="
                                  background-color: #dc3545;
                                  color: white;
                                  border: none;
                                  padding: 6px 12px;
                                  border-radius: 4px;
                                  cursor: pointer;
                                  font-size: 14px;
                                  transition: background-color 0.3s ease;">
                                  🗑️ Delete
                              </button>
                          </a>
                      </td>

                    </tr>
                <?php } ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>



<!-- Modal JS -->
<script>
    const modal = document.getElementById("registerModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.getElementById("closeModalBtn");

    openBtn.onclick = () => modal.style.display = "block";
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    };
</script>

<?php include_once("../../INCLUDE/footer.php"); ?>
