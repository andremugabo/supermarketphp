<?php
include_once('../../INCLUDE/header.php');

if ($_SESSION['admin_user']['role'] !== 'ADMIN') {
    header("Location: unauthorized.php");
    exit();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../API/dao/users.php');

$userDao = new users();
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>User ID not specified.</p>";
    exit();
}

$user = $userDao->getOneUserById($id); 

if (!$user) {
    echo "<p>User not found.</p>";
    exit();
}
?>

<style>
    .edit-user-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .edit-user-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .edit-user-container form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .edit-user-container label {
        display: flex;
        flex-direction: column;
        font-weight: bold;
    }

    .edit-user-container input,
    .edit-user-container select {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .edit-user-container .submit-btn {
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .edit-user-container .submit-btn:hover {
        background-color: #218838;
    }

    .edit-user-container img {
        max-width: 100px;
        margin-top: 10px;
        border-radius: 50%;
    }
</style>

<div class="edit-user-container">
    <h2>Edit User</h2>
    <form method="POST" action="../../API/controller/userController.php?action=update&id=<?= $user['id'] ?>" enctype="multipart/form-data">
        <label>
            First Name:
            <input type="text" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>" required>
        </label>

        <label>
            Last Name:
            <input type="text" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>" required>
        </label>

        <label>
            Email:
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </label>

        <label>
            Role:
            <select name="role" required>
                <option value="ADMIN" <?= $user['role'] === 'ADMIN' ? 'selected' : '' ?>>Admin</option>
                <option value="CASHIER" <?= $user['role'] === 'CASHIER' ? 'selected' : '' ?>>Cashier</option>
            </select>
        </label>

        <label>
            Password:
            <input type="password" name="password" placeholder="Leave blank to keep current password">
        </label>

        <label>
            Profile Picture:
            <input type="file" name="picture" accept="image/*">
            <?php if (!empty($user['picture'])): ?>
                <img src="../../ASSETS/IMAGES/UPLOADS/<?= htmlspecialchars($user['picture']) ?>" alt="Current Picture">
            <?php endif; ?>
        </label>

        <button type="submit" name="update" class="submit-btn">Update User</button>
    </form>
</div>

<?php include_once("../../INCLUDE/footer.php"); ?>
