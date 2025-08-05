<?php
session_start();
require_once "../dao/users.php";
require_once "../dao/Session.php";

$users = new users();
$current_session = new Session();
// Get the action
$action = $_GET['action'] ?? '';

// Switch case for handling different operations
switch ($action) {
    
    case 'login':
        if (isset($_POST['submit_login']) && !empty($_POST['email']) && !empty($_POST['password'])) {
            $email = trim($_POST['email']);
            $password = md5($_POST['password']); 

            $admin = $users->login($email, $password);
            $active = $current_session -> ActiveSession();
            // var_dump($admin);

            if ($admin) {
                $_SESSION['admin_user'] = $admin;
                if(!$current_session){
                    $_SESSION['current_session'] = null;
                }else{
                    $_SESSION['current_session'] = $active['s_ref'];
                }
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
            if(isset($_POST['register']) && !empty($_POST['firstname']) && !empty($_POST['lastname']) && !empty($_POST['password']))
            {
                $firstname = trim($_POST['firstname']);
                $lastname = trim($_POST['lastname']);
                $email = trim($_POST['email']);
                $role = trim($_POST['role']);
                $password = md5(trim($_POST['password']));
                $picture = $_FILES['picture']['name'];
                $p_imageUpload = $_FILES['picture']['tmp_name'];
                $dir = "../../ASSETS/IMAGES/UPLOADS/";
                $target_file = $dir.basename($picture);
                move_uploaded_file($p_imageUpload,$target_file);
                $count = $users->checkIfUSerExist($email);
                if($count == 0){
                    $_SESSION['success_msg'] = "USER CREATED SUCCESSFULLY";
                    $users->insertAdmin($firstname,$lastname,$email,$password,$role,$picture);
                    header("location:../../USERS/DASHBOARD/manage-users.php");
                }else{
                    $_SESSION['fail_msg'] = "ERROR USER ALREADY EXISTS";
                    header("location:../../USERS/DASHBOARD/manage-users.php");
                }

            }else{
                $_SESSION['fail_msg'] = "FILL OUT ALL TEXT FIELD";
                header("location:../../USERS/DASHBOARD/manage-users.php");
            }
            
            break;

    case 'update':
        if (isset($_POST['update'])) {
            $id = $_GET['id'];
            $email = trim($_POST['email']);
            $password = md5($_POST['password']); 
            $role = $_POST['role'];
            $picture = $_FILES['picture']['name'];
            $p_imageUpload = $_FILES['picture']['tmp_name'];
            $dir = "../../ASSETS/IMAGES/UPLOADS/";
            $target_file = $dir.basename($picture);
            move_uploaded_file($p_imageUpload,$target_file);

            $users->updateAdmin($id, $email, $password, $role,$picture);
            $_SESSION['success_msg'] = "User updated successfully!";
            header("location:../../USERS/DASHBOARD/manage-users.php");

            exit;
        }else{
            $_SESSION['fail_msg'] = "Failed to updated";
            header("location:../../USERS/DASHBOARD/manage-users.php");
        }
        break;
    case 'update-settings':
        if(isset($_POST['update-settings'])){
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            if($password === $confirm_password){
            $id = $_GET['id'];
            $email = trim($_POST['email']);
            $password = md5($_POST['password']); 
            $picture = $_FILES['picture']['name'];
            $p_imageUpload = $_FILES['picture']['tmp_name'];
            $dir = "../../ASSETS/IMAGES/UPLOADS/";
            $target_file = $dir.basename($picture);
            move_uploaded_file($p_imageUpload,$target_file);

            $users->updateSettings($id, $email, $password, $picture);
            $_SESSION['success_msg'] = "User updated successfully!";
            header("location:../../USERS/DASHBOARD/settings.php");
            }else{
                $_SESSION['fail_msg'] = "Failed to updated";
            header("location:../../USERS/DASHBOARD/settings.php");
            }
        } else {
            $_SESSION['fail_msg'] = "Not Allowed";
            header("location:../../USERS/DASHBOARD/settings.php");
        }   
        break;
    case 'delete':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $users->deleteAdmin($id);
            $_SESSION['success_msg'] = "User deleted successfully!";
            header("location:../../USERS/DASHBOARD/manage-users.php");

            exit;
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: ../../index.php");
        exit;

    default:
        $_SESSION['fail_msg'] = "Invalid action!";
        header("Location: ../../index.php");
        exit;
}
?>
