<?php
include_once('../../INCLUDE/header.php');

if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

$name = $_SESSION['admin_user']['firstname'] ?? 'Admin';
?>



<div class="add-category-container">
    <h2>Add New Category</h2>

    <form method="POST" action="../../API/controller/categoryController.php?action=insert" class="add-category-form">
        <label>
            Category Name:
            <input type="text" name="name" required placeholder="e.g., Beverages">
        </label>

        <label>
            Description:
            <textarea name="description" placeholder="Enter a brief description..."></textarea>
        </label>

        <button type="submit" name="submit">➕ Add Category</button>
    </form>

    <div class="back-link">
        <a href="manage-categories.php">← Back to Category List</a>
    </div>
</div>

<?php include_once("../../INCLUDE/footer.php"); ?>
