<?php
include_once('../../INCLUDE/header.php');

if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: ../../");
    exit();
}

require_once('../../API/dao/categories.php');

// Get category ID from URL
$categoryId = $_GET['id'] ?? null;

// if (!$categoryId) {
//     header("Location: manage-categories.php");
//     exit();
// }

// Load category from database
$catDao = new Category();
$category = $catDao->getCategoryById($categoryId);

if (!$category) {
    echo "<p>Category not found.</p>";
    include_once("../../INCLUDE/footer.php");
    exit();
}

$name = $_SESSION['admin_user']['firstname'] ?? 'Admin';
?>



<div class="edit-category-container">
    <h2>Edit Category</h2>

    <form method="POST" action="../../API/controller/categoryController.php?action=update&id=<?php echo $categoryId; ?>" class="edit-category-form">
        <label>
            Category Name:
            <input type="text" name="name" required value="<?php echo htmlspecialchars($category['name']); ?>">
        </label>

        <label>
            Description:
            <textarea name="description"><?php echo htmlspecialchars($category['description']); ?></textarea>
        </label>

        <button type="submit" name="update">💾 Update Category</button>
    </form>

    <div class="back-link">
        <a href="manage-categories.php">← Back to Category List</a>
    </div>
</div>

<?php include_once("../../INCLUDE/footer.php"); ?>
