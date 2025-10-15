<?php
$email = isset($_GET['email']) ? $_GET['email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="forgot.css">
</head>
<body>
  <div class="form-container">
    <h2>Reset Your Password</h2>
    <form action="reset_password_process.php" method="POST">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
      <input type="password" name="new_password" placeholder="New Password" required minlength="8" />
      <button type="submit">Update Password</button>
    </form>
  </div>
</body>
</html>
