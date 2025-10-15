<?php
session_start();
include 'db.php'; // Make sure this file sets up $conn

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = $_POST['site_name'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $contact_phone = $_POST['contact_phone'] ?? '';
    $maintenance_mode = $_POST['maintenance_mode'] ?? 'off';
    $enable_registration = $_POST['enable_registration'] ?? 'off';

    // Check if connection is established
    if ($conn) {
        $sql = "UPDATE system_settings SET 
                    site_name = ?, 
                    contact_email = ?, 
                    contact_phone = ?, 
                    maintenance_mode = ?, 
                    enable_registration = ? 
                WHERE id = 1";

        // Prepare statement
        $stmt = $conn->prepare($sql);

        // Check if prepare was successful
        if ($stmt !== false) {
            // Bind parameters
            $stmt->bind_param("sssss", $site_name, $contact_email, $contact_phone, $maintenance_mode, $enable_registration);

            // Execute statement
            if ($stmt->execute()) {
                $success_message = "Settings updated successfully!";
            } else {
                // Provide error details if execution fails
                $error_message = "Failed to execute query: " . $stmt->error;
            }

            $stmt->close();
        } else {
            // Error message if prepare fails
            $error_message = "Failed to prepare the SQL statement: " . $conn->error;
        }
    } else {
        // Error message if connection fails
        $error_message = "Database connection failed: " . $conn->connect_error;
    }
}

// Load existing settings for form display
$settings = [
    'site_name' => '',
    'contact_email' => '',
    'contact_phone' => '',
    'maintenance_mode' => 'off',
    'enable_registration' => 'off'
];

// Fetch current settings from the database
$result = $conn->query("SELECT * FROM system_settings WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>System Settings</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <style>
    .form-group {
      margin-bottom: 15px;
      border-radius:5px;

    }
    label {
      display: block;
      margin-bottom: 5px;
      border-radius:10px;
    }
    input[type=text], select {
      width: 20%;
      padding: 8px;
      border-radius:5px;
    }
    .enable_registration{
      border-radius:5px;
    }
    button {
      padding: 10px 20px;
      background: #28a745;
      color: white;
      border: none;
      cursor: pointer;
    }
    h1{
      color:black;
      font-size:25px;
    }
    button:hover {
      background: #218838;
    }
  </style>
</head>
<body>

<header class="header">
  <h1>Admin - System Settings</h1>
</header>

<div class="container">
  <aside class="sidebar">
    <ul>
      <li><a href="admin_dashboard.php">Dashboard</a></li>
      <li><a href="user_management.php">User Management</a></li>
      <li><a href="house_approval.php">House Approvals</a></li>
      <li><a href="reports.php">Reports</a></li>
      <li><a href="payment_oversight.php">Payments</a></li>
      <li><a href="system_settings.php" class="active">Settings</a></li>
    </ul>
  </aside>

  <main class="main-content">
  <?php if (!empty($success_message)): ?>
  <div style="color: green;"><?= $success_message ?></div>
<?php elseif (!empty($error_message)): ?>
  <div style="color: red;"><?= $error_message ?></div>
<?php endif; ?>

    <h2>System Settings</h2>
    <?php if (isset($success_message)): ?>
  <div style="color: green; margin-bottom: 10px;"><?= $success_message ?></div>
<?php elseif (isset($error_message)): ?>
  <div style="color: red; margin-bottom: 10px;"><?= $error_message ?></div>
<?php endif; ?>
<form method="POST">
      <div class="form-group">
        <label>Site Name</label>
        <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>">
      </div>
      <div class="form-group">
        <label>Contact Email</label>
        <input type="text" name="contact_email" value="<?= htmlspecialchars($settings['contact_email']) ?>">
      </div>
      <div class="form-group">
        <label>Contact Phone</label>
        <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone']) ?>">
      </div>
      <div class="form-group">
        <label>Maintenance Mode</label>
        <select name="maintenance_mode">
          <option value="off" <?= $settings['maintenance_mode'] === 'off' ? 'selected' : '' ?>>Off</option>
          <option value="on" <?= $settings['maintenance_mode'] === 'on' ? 'selected' : '' ?>>On</option>
        </select>
      </div>
      <div class="form-group">
        <label>Enable Registration</label>
        <select name="enable_registration">
          <option value="yes" <?= $settings['enable_registration'] === 'yes' ? 'selected' : '' ?>>Yes</option>
          <option value="no" <?= $settings['enable_registration'] === 'no' ? 'selected' : '' ?>>No</option>
        </select>
      </div>
      <button type="submit">Save Settings</button>
    </form>
  </main>
</div>

</body>
</html>
