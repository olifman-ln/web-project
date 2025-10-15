<?php
session_start();

if (!isset($_SESSION['user_role'])) {
    // Not logged in
    header('Location: admin_login.php');
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    // Redirect based on role
    if ($_SESSION['user_role'] === 'owner') {
        header('Location: owner_dashboard.html');
    } elseif ($_SESSION['user_role'] === 'tenant') {
        header('Location: tenant_dashboard.php');
    } else {
        header('Location: login.html'); // default
    }
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<style>
  h1{
    color:black;
    font-size:25px;
  }
</style>
<body>

  <!-- Header -->
  <header class="header">
    <h1>Rental House Admin Panel</h1>
  </header>

  <!-- Sidebar + Main -->
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="user_management.php">User Management</a></li>
        <li><a href="house_approval.php">House Approvals</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="payment_oversight.php">Payments</a></li>
        <li><a href="system_settings.php">Settings</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h2>Welcome, Admin!</h2>
      <div class="dashboard-cards">
        <a href="user_management.php" class="card">📋 User Management</a>
        <a href="house_approval.php" class="card">🏠 House Approvals</a>
        <a href="reports.php" class="card">📊 Reports</a>
        <a href="payment_oversight.php" class="card">💵 Payment Oversight</a>
        <a href="system_settings.php" class="card">⚙️ System Settings</a>
      </div>
    </main>
  </div>

</body>
</html>
