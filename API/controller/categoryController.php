<?php
session_start();
require_once "../dao/categories.php";

$category = new Category();

$action = $_GET['action'] ?? '';

switch ($action) {
    
    case 'insert':
        if (isset($_POST['submit']) && !empty($_POST['name'])) {
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            if (!$category->doesCategoryExist($name)) {
                $category->addCategory($name,$description);
                $_SESSION['success_msg'] = "Category added successfully!";
            } else {
                $_SESSION['fail_msg'] = "Category already exists!";
            }
        } else {
            $_SESSION['fail_msg'] = "Category name is required!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-categories.php");
        exit;

    case 'update':
        if (isset($_POST['update']) && !empty($_POST['name']) && isset($_GET['id']) && !empty($_POST['description'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            if ($id && !empty($name)) {
                $category->updateCategory($id, $name, $description);
                $_SESSION['success_msg'] = "Category updated successfully!";
            } else {
                $_SESSION['fail_msg'] = "Invalid input!";
            }
        } else {
            $_SESSION['fail_msg'] = "Category name is required!";
        }
        header("Location: ../../USERS/DASHBOARD/manage-categories.php");
        exit;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                $category->deleteCategory($id);
                $_SESSION['success_msg'] = "Category deleted successfully!";
            } else {
                $_SESSION['fail_msg'] = "Invalid category ID!";
            }
        }
        header("Location: ../../USERS/DASHBOARD/manage-categories.php");
        exit;

    default:
        $_SESSION['fail_msg'] = "Invalid action!";
        header("Location: ../../USERS/DASHBOARD/manage-categories.php");
        exit;
}
