<?php
if (isset($_GET['message'])) {
    echo "<div style='padding: 10px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 15px;'>
            " . htmlspecialchars($_GET['message']) . "
          </div>";
}
?>

<?php
session_start();
require 'db.php'; // adjust path as needed

// Only admin access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

// Fetch users with optional search
$search = $_GET['search'] ?? '';
if ($search) {
    $sql = "SELECT * FROM users WHERE full_name LIKE '%$search%' OR email LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM users";
}
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management</title>
  <link rel="stylesheet" href="user_management.css">
  <style>
    th{
      background-color:#ffffff;
      color:black;
    }
  </style>
</head>
<body>

  <h2>User Management</h2>
  <form method="GET" style="margin-bottom: 20px;">
  <input type="text" name="search" placeholder="Search by name or email..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
  <button type="submit">Search</button>
</form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Role</th>
      <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($user = mysqli_fetch_assoc($result)) : ?>
      <tr>
        <td><?= $user['user_id'] ?></td>
        <td><?= $user['full_name'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['role'] ?></td>
      <td>
          <form action="update_user.php" method="POST" style="display: inline;">
            <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
            <select name="role">
              <option value="tenant" <?= $user['role'] == 'tenant' ? 'selected' : '' ?>>Tenant</option>
              <option value="owner" <?= $user['role'] == 'owner' ? 'selected' : '' ?>>Owner</option>
              <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
            <button type="submit" name="update_role">Update Role</button>
          </form>
          <form method='POST' action='update_user.php' onsubmit="return confirm('Are you sure you want to delete this user?');" style='display:inline;'>
        <input type='hidden' name='id' value='<?php echo $id; ?>'>
        <button type='submit' name='delete_user' class='btn btn-danger btn-sm'>Delete</button>
    </form>

          <form action="update_user.php" method="POST" style="display: inline;">
            <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
           <button type="submit" name="toggle_status">
          
            </button>
            <button><a href="">login</a></button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
