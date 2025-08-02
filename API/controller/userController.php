<?php
session_start();
require_once "../dao/users.php";

$users = new users();
// Get the action
$action = $_GET['action'] ?? '';

// Switch case for handling different operations
switch ($action) {
    
    case 'login':
        if (isset($_POST['submit_login']) && !empty($_POST['email']) && !empty($_POST['password'])) {
            $email = trim($_POST['email']);
            $password = md5($_POST['password']); 

            $admin = $users->login($email, $password);
            // var_dump($admin);

            if ($admin) {
                $_SESSION['admin_user'] = $admin;
                $_SESSION['success_msg'] = "Welcome, {$admin['email']}!";
                header("Location: ../../USERS/DASHBOARD/");
            } else {
                $_SESSION['fail_msg'] = "Invalid credentials!";
                header("Location: ../../index.php");
            }
        } else {
            $_SESSION['fail_msg'] = "Please enter both email and password!";
            header("Location: ../../index.php");
        }
        exit;

        case 'insert':
            if (isset($_POST['register'])) {
                // Debug output
                error_reporting(E_ALL);
                ini_set('display_errors', 1);
                
                echo "<pre>PHP Upload Settings:\n";
                echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
                echo "post_max_size: " . ini_get('post_max_size') . "\n";
                echo "upload_tmp_dir: " . ini_get('upload_tmp_dir') . "\n";
                echo "File Info:\n";
                print_r($_FILES['picture']);
                echo "</pre>";
        
                // Basic input processing
                $firstname = trim($_POST['firstname']);
                $lastname = trim($_POST['lastname']);
                $email = trim($_POST['email']);
                $role = $_POST['role'];
                $password = md5($_POST['password']);
                $picture = null;
        
                // File upload handling
                if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
                    // Configuration
                    $uploadDir = '/Applications/XAMPP/xamppfiles/htdocs/supermarket/ASSETS/IMAGES/uploads/';
                    $maxFileSize = 2 * 1024 * 1024; // 2MB
                    $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    // Get file info
                    $fileName = basename($_FILES['picture']['name']);
                    $fileTmpPath = $_FILES['picture']['tmp_name'];
                    $fileSize = $_FILES['picture']['size'];
                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
                    // Verify directory
                    if (!file_exists($uploadDir)) {
                        if (!mkdir($uploadDir, 0755, true)) {
                            die("Failed to create upload directory at: $uploadDir");
                        }
                    }
        
                    // Check permissions
                    if (!is_writable($uploadDir)) {
                        die("Upload directory is not writable: $uploadDir");
                    }
        
                    // Validate file
                    if ($fileSize > $maxFileSize) {
                        die("File too large. Maximum size: 2MB");
                    }
        
                    if (!in_array($fileExt, $allowedExts)) {
                        die("Invalid file type. Allowed: " . implode(', ', $allowedExts));
                    }
        
                    // Generate unique filename
                    $uniqueName = uniqid('user_', true) . '.' . $fileExt;
                    $uploadPath = $uploadDir . $uniqueName;
        
                    // Debug before move
                    echo "Attempting to move from $fileTmpPath to $uploadPath\n";
                    echo "Tmp file exists: " . (file_exists($fileTmpPath) ? 'Yes' : 'No') . "\n";
                    echo "Tmp file readable: " . (is_readable($fileTmpPath) ? 'Yes' : 'No') . "\n";
                    echo "Destination writable: " . (is_writable($uploadDir) ? 'Yes' : 'No') . "\n";
        
                    // Move the file
                    if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                        $picture = $uniqueName;
                        echo "File moved successfully to: $uploadPath\n";
                    } else {
                        $error = error_get_last();
                        die("Move failed. Error: " . print_r($error, true));
                    }
                }
        
                // Database insertion
                try {
                    if ($users->insertAdmin($firstname, $lastname, $email, $password, $role, $picture)) {
                        $_SESSION['success_msg'] = "Admin user created successfully!";
                    } else {
                        $_SESSION['fail_msg'] = "Failed to create user.";
                    }
                } catch (Exception $e) {
                    // Clean up file if database insert failed
                    if ($picture && file_exists($uploadDir . $picture)) {
                        unlink($uploadDir . $picture);
                    }
                    $_SESSION['fail_msg'] = "Database error: " . $e->getMessage();
                }
        
                header("Location: ../../USERS/DASHBOARD/manage-users.php");
                exit;
            }
            break;

    case 'update':
        if (isset($_POST['submit'])) {
            $id = $_POST['id'];
            $email = trim($_POST['email']);
            $password = md5($_POST['password']); 
            $role = $_POST['role'];

            $users->updateAdmin($id, $email, $password, $role);
            $_SESSION['success_msg'] = "Admin user updated successfully!";
            header("Location: ../VIEWS/ADMINS/");
            exit;
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $users->deleteAdmin($id);
            $_SESSION['success_msg'] = "Admin user deleted successfully!";
            header("Location: ../VIEWS/ADMINS/");
            exit;
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: ../index.php");
        exit;

    default:
        $_SESSION['fail_msg'] = "Invalid action!";
        header("Location: ../../index.php");
        exit;
}
?>
