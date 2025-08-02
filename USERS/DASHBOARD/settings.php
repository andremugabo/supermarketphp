<?php
session_start();

if (!isset($_SESSION['admin_user'])) {
    header("Location: ../../index.php");
    exit();
}

$userData = $_SESSION['admin_user'];
$fullName = htmlspecialchars($userData['firstname'] . ' ' . $userData['lastname'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8');
$role = htmlspecialchars($userData['role'], ENT_QUOTES, 'UTF-8');
$picture = !empty($userData['picture']) ? $userData['picture'] : 'avatar-placeholder.png';

include_once('../../INCLUDE/header.php');
?>

<main class="main">
  <header class="main-header">
    <h1>My Profile</h1>
    <div class="admin-actions">
      <input type="text" placeholder="Search..." />
      <span class="notification-icon" title="Notifications">🔔</span>

      <div class="dropdown">
        <button class="dropdown-toggle" id="adminDropdown">👤 <?php echo $fullName; ?> ▾</button>
        <ul class="dropdown-menu" id="dropdownMenu">
          <li><a href="settings.php">👤 Profile</a></li>
          <li><a href="reports.php">📊 Reports</a></li>
          <li><a href="?logout=1">🚪 Logout</a></li>
        </ul>
      </div>
    </div>
  </header>

  <section class="profile-wrapper">
    <div class="profile-card">
      <div class="profile-avatar">
        <img src="../../ASSETS/images/<?php echo htmlspecialchars($picture); ?>" alt="Profile Picture" style="border-radius: 50%; width: 120px; height: 120px;">
      </div>
      <div class="profile-details">
        <h2><?php echo $fullName; ?></h2>
        <p><?php echo $email; ?></p>
        <p class="role-badge"><?php echo ucfirst($role); ?></p>
      </div>
    </div>

    <form class="profile-form" method="post" action="update-profile.php" enctype="multipart/form-data">
      <h3>Update Profile</h3>

      <label>Full Name:
        <input type="text" name="fullname" value="<?php echo $fullName; ?>" required />
      </label>

      <label>Email Address:
        <input type="email" name="email" value="<?php echo $email; ?>" required />
      </label>

      <label>Profile Picture:
        <input type="file" name="picture" accept="image/*" />
      </label>

      <label>New Password:
        <input type="password" name="password" placeholder="Leave blank to keep current password" />
      </label>

      <label>Confirm Password:
        <input type="password" name="confirm_password" placeholder="Confirm new password" />
      </label>

      <button type="submit">Save Changes</button>
    </form>
  </section>
</main>

<?php include_once("../../INCLUDE/footer.php"); ?>
