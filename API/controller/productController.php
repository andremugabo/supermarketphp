<?php
session_start();
require_once("../dao/products.php");

$productsDAO = new Products();
$action = $_GET['action'] ?? '';

if ($action === 'insert') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'] ?? null;
    $category_id = $_POST['category_id'] ?? null;

    // Handle image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = "../../ASSETS/IMAGES/PRODUCTS/";
    $image_path = $upload_dir . basename($image);

    if (move_uploaded_file($tmp_name, $image_path)) {
        $inserted = $productsDAO->insertProduct($name, $description, $price, $image, $stock, $category_id);
        if ($inserted) {
            $_SESSION['success_msg'] = "Product added successfully.";
        } else {
            $_SESSION['fail_msg'] = "Failed to insert product.";
        }
    } else {
        $_SESSION['fail_msg'] = "Image upload failed.";
    }

    header("Location: ../../USERS/DASHBOARD/manage-products.php");
    exit();

} elseif ($action === 'delete') {
    $id = $_GET['id'] ?? null;
    if ($id && $productsDAO->deleteProduct($id)) {
        $_SESSION['success_msg'] = "Product deleted successfully.";
    } else {
        $_SESSION['fail_msg'] = "Failed to delete product.";
    }
    header("Location: ../../USERS/DASHBOARD/manage-products.php");
    exit();

} elseif ($action === 'update') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'] ?? null;
    $category_id = $_POST['category_id'] ?? null;

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = "../../ASSETS/IMAGES/PRODUCTS/";
        $image_path = $upload_dir . basename($image);
        if (!move_uploaded_file($tmp_name, $image_path)) {
            $_SESSION['fail_msg'] = "Image upload failed.";
            header("Location: ../../USERS/DASHBOARD/edit-product.php?id=$id");
            exit();
        }
    }

    $updated = $productsDAO->updateProduct($id, $name, $description, $price, $image, $stock, $category_id);
    if ($updated) {
        $_SESSION['success_msg'] = "Product updated successfully.";
    } else {
        $_SESSION['fail_msg'] = "Failed to update product.";
    }

    header("Location: ../../USERS/DASHBOARD/manage-products.php");
    exit();
} else {
    $_SESSION['fail_msg'] = "Invalid action.";
    header("Location: ../../USERS/DASHBOARD/manage-products.php");
    exit();
}
?>
