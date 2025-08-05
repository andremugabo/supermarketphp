<?php
include_once('../../INCLUDE/header.php');
if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("../../API/dao/products.php");
require_once("../../API/dao/categories.php");
$productDAO = new products();
$categoryDao = new Category();
$products = $productDAO->selectAllProducts();
$categories = $categoryDao->getAllCategories();

?>
<style>
  /* Modal Background */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    width: 90%;
    max-width: 500px;
    animation: modalopen 0.3s;
}

@keyframes modalopen {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Close Button */
.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.2s;
}

.close:hover {
    color: #333;
}

/* Form Styling */
.modal-content h2 {
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
}

.modal-content form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.modal-content label {
    display: flex;
    flex-direction: column;
    font-weight: 500;
    color: #34495e;
}

.modal-content input[type="text"],
.modal-content input[type="number"],
.modal-content textarea,
.modal-content input[type="file"] {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-top: 5px;
    font-size: 14px;
    transition: border 0.3s;
}

.modal-content input[type="text"]:focus,
.modal-content input[type="number"]:focus,
.modal-content textarea:focus {
    border-color: #3498db;
    outline: none;
}

.modal-content textarea {
    resize: vertical;
    min-height: 80px;
}

/* Submit Button */
.submit-btn {
    background-color: #3498db;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: background-color 0.3s;
    margin-top: 10px;
}

.submit-btn:hover {
    background-color: #2980b9;
}

/* Select Dropdown Container */
label {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
    font-weight: 500;
    color: #34495e;
    gap: 5px;
}

/* Select Dropdown Styling */
select {
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: white;
    font-size: 14px;
    color: #333;
    cursor: pointer;
    appearance: none; /* Removes default arrow in some browsers */
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px;
    transition: all 0.3s ease;
}

/* Focus State */
select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

/* Hover State */
select:hover {
    border-color: #bbb;
}

/* Disabled Option Styling */
option[disabled] {
    color: #999;
}

/* Option Styling */
option {
    padding: 8px;
    background-color: white;
    color: #333;
}


/* Responsive adjustments */
@media (max-width: 600px) {
    .modal-content {
        margin: 10% auto;
        width: 85%;
    }
    select {
        padding: 12px;
    }
}
</style>

<main class="main">
    <header class="main-header">
        <h1>Manage Products</h1>
        <div class="admin-actions">
            <input type="text" placeholder="Search..." />
            <span class="notification-icon" title="Notifications">🔔</span>

            <div class="dropdown">
                <button class="dropdown-toggle" id="adminDropdown">
                    👤 <?php echo htmlspecialchars($name); ?> ▾
                </button>
                <ul class="dropdown-menu" id="dropdownMenu">
                    <li><a href="settings.php">👤 Profile</a></li>
                    <li><a href="reports.php">📊 Reports</a></li>
                    <li><a href="logout.php">🚪 Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Feedback Message -->
    <div class="msg" style="padding: 5px;">
        <?php 
            if (!empty($_SESSION['success_msg'])) {
                echo '<h1 style="background: #0fdd1d7a;padding: 5px;text-align: center;">' . $_SESSION['success_msg'] . '</h1>';
                $_SESSION['success_msg'] = "";
            } elseif (!empty($_SESSION['fail_msg'])) {
                echo '<h1 style="background: #b71c1c8f;padding: 5px;text-align: center;">' . $_SESSION['fail_msg'] . '</h1>';
                $_SESSION['fail_msg'] = "";
            }
        ?>
    </div>

    <!-- Add Product Button -->
    <div style="margin: 20px 0; text-align: right;">
        <button id="openModalBtn" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer;">
            ➕ Add New Product
        </button>
    </div>

    <!-- Product Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModalBtn">&times;</span>
            <h2>Add New Product</h2>
            <form method="POST" action="../../API/controller/productController.php?action=insert" enctype="multipart/form-data">
                <label>Name: <input type="text" name="name" required></label>
                <label>Price: <input type="number" step="0.01" name="price" required></label>
                <label>Stock: <input type="number" name="stock" required></label>
                <label>Category ID:
                   <select  name="category_id" required>
                          <option value="" selected disabled>Choose a Category</option>

                    <?php  
                        if($categories):
                          foreach($categories as $category){

                          
                    ?>
                          <option value="<?=$category['id'];?>"><?=$category['name'];?></option>
                     <?php   
                         }
                        endif;
                     ?>
                    </select></label>
                <label>Description: <textarea name="description" rows="4"></textarea></label>
                <label>Product Image: <input type="file" name="image" accept="image/*" required></label>
                <button type="submit" class="submit-btn">Save Product</button>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <section class="table-wrapper">
        <h2>Registered Products</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category ID</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)) {
                    $count = 0;
                    foreach ($products as $product) {
                        $count++;
                ?>
                    <tr>
                        <td><?= $count ?></td>
                        <td>
                            <img src="../../ASSETS/IMAGES/PRODUCTS/<?= htmlspecialchars($product['image']) ?>" width="40" height="40" style="border-radius: 4px;" alt="Product Image">
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category_id']) ?></td>
                        <td><?= number_format($product['price'], 2) ?>FRW</td>
                        <td><?= htmlspecialchars($product['stock']) ?></td>
                        <td>
                            <a href="edit-product.php?id=<?= $product['id'] ?>">
                                <button style="background-color: #ffc107; border: none; padding: 5px 10px; border-radius: 4px; color: #000;">✏️ Edit</button>
                            </a>
                            <a href="../../API/controller/productController.php?action=delete&id=<?= $product['id'] ?>" onclick="return confirm('Delete this product?');">
                                <button style="background-color: #dc3545; border: none; padding: 5px 10px; border-radius: 4px; color: #fff;">🗑️ Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr><td colspan="7" style="text-align: center;">No products found.</td></tr>
                <?php } ?>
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
