<?php
// Start session at the VERY TOP
session_start();

// Database connection
include'db.php';

// Check if user is logged in
if (!isset($_SESSION['owner_id'])) {
    header("Location: owner_login.php");
    exit();
}

// Fetch current user data from database
try {
  $stmt = $conn->prepare("SELECT * FROM owners WHERE owner_id = ?");
  $stmt->bind_param("i", $_SESSION['owner_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  $owner = $result->fetch_assoc();
    $stmt->execute([$_SESSION['owner_id']]);
    $owner = $stmt->fetch();
    
    if (!$owner) {
        throw new Exception("User not found in database");
    }
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
} catch(Exception $e) {
    die($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Rest of your head section remains the same -->
  <!-- ... -->
</head>
<body>

  <div class="container">
    <h1>Owner Profile</h1>

    <?php if (isset($_SESSION['errors'])): ?>
        <div class="alert alert-error">
            <?php foreach($_SESSION['errors'] as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($_SESSION['success_message']); ?></p>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <form action="update_owner_profile.php" method="POST" enctype="multipart/form-data">
      <!-- Rest of your form remains the same but with proper escaping -->
      <div class="profile-photo">
        <img src="<?php echo htmlspecialchars($owner['profile_photo'] ?? 'images/default-profile.png'); ?>" alt="Profile Photo" id="profilePreview" />
        <!-- ... other form elements ... -->
      </div>
    </form>
  </div>
  <!-- Rest of your script remains the same -->
</body>
</html>