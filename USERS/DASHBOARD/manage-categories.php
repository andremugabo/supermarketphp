<?php
include_once('../../INCLUDE/header.php');

if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

$name = $_SESSION['admin_user']['firstname'] ?? 'Admin';
?>

<main class="main">
    <header class="main-header">
        <h1>Manage Categories</h1>
        <div class="admin-actions">
            <input type="text" placeholder="Search..." />
            <span class="notification-icon" title="Notifications">🔔</span>

            <div class="dropdown">
                <button class="dropdown-toggle" id="adminDropdown">👤 <?= htmlspecialchars($name) ?> ▾</button>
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

    <section class="table-wrapper">
        <button class="add-btn" onclick="window.location.href='add-category.php'">➕ Add New Category</button>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
               <?php 
                  include_once "../../API/dao/categories.php";

                  $categories = new Category();
                  $num = 0;

                  if($categories):

                    foreach($categories -> getAllCategories() as $category ){
                      $num ++;



                    
               
               ?>
                <tr>
                    <td><?= $num ?></td>
                    <td><?= $category['name']?></td>
                    <td><?= $category['description']?></td>
                    <td>
                        <button class="edit-btn" onclick="window.location.href='edit-category.php?id=<?=$category['id']?>'">✏️ Edit</button>
                        <button class="delete-btn" onclick="confirmDelete(1)">🗑️ Delete</button>
                    </td>
                </tr>
                <?php  
                  
                  }
                endif;
                ?>
            </tbody>
        </table>
    </section>
</main>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this category?")) {
            window.location.href = "../../API/controller/categoryController.php?action=delete&id=" + id;
        }
    }
</script>

<?php include_once("../../INCLUDE/footer.php"); ?>
