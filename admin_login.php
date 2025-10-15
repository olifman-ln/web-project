<?php
session_start();
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header('Location: admin_dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require 'db.php'; // Your database connection file

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = ? AND role = 'admin'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = 'admin';
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error_message = 'Incorrect password';
        }
    } else {
        $error_message = 'No such admin found';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="admin_login.css">
</head>
<body>

  <div class="login-container">
    <h2>Admin Login</h2>

    <?php if (isset($error_message)) : ?>
      <div class="error"><?= $error_message ?></div>
    <?php endif; ?>

    <form action="admin_login.php" method="POST">
      <label for="email">Email</label>
      <input type="email" name="email" required>
      
      <label for="password">Password</label>
      <input type="password" name="password" required>

      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>
