<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

include('db.php');

// Fetch metrics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_houses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM houses"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM houses WHERE status = 'Pending'"))['total'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM houses WHERE status = 'Approved'"))['total'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM houses WHERE status = 'Rejected'"))['total'];

// Top 5 most viewed houses
$top_houses = mysqli_query($conn, "SELECT title, views FROM houses ORDER BY views DESC LIMIT 5");

// Total revenue (placeholder: assumes `payments` table)
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM payments"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Reports</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .report-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .report-card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    canvas {
      margin-top: 20px;
      max-width: 100%;
    }
  </style>
</head>
<body>

<header class="header">
  <h1>Rental House Admin - Reports</h1>
</header>

<div class="container">
  <aside class="sidebar">
    <ul>
      <li><a href="admin_dashboard.php">Dashboard</a></li>
      <li><a href="user_management.php">User Management</a></li>
      <li><a href="house_approval.php">House Approvals</a></li>
      <li><a href="reports.php" class="active">Reports</a></li>
      <li><a href="payment_oversight.php">Payments</a></li>
      <li><a href="system_settings.php">Settings</a></li>
    </ul>
  </aside>

  <main class="main-content">
    <h2>System Reports</h2>
    <div class="report-grid">
      <div class="report-card">
        <h3>Total Users</h3>
        <p><?= $total_users ?></p>
      </div>
      <div class="report-card">
        <h3>Total Listings</h3>
        <p><?= $total_houses ?></p>
      </div>
      <div class="report-card">
        <h3>Total Revenue</h3>
        <p>₵<?= number_format($revenue, 2) ?></p>
      </div>
      <div class="report-card">
        <h3>Listings Status</h3>
        <canvas id="statusChart"></canvas>
      </div>
      <div class="report-card">
        <h3>Top Viewed Houses</h3>
        <ul>
          <?php while($house = mysqli_fetch_assoc($top_houses)): ?>
            <li><?= $house['title'] ?> (<?= $house['views'] ?> views)</li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
  </main>
</div>

<script>
  const ctx = document.getElementById('statusChart').getContext('2d');
  const statusChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Approved', 'Rejected'],
      datasets: [{
        label: 'Listings',
        data: [<?= $pending ?>, <?= $approved ?>, <?= $rejected ?>],
        backgroundColor: ['#f1c40f', '#2ecc71', '#e74c3c'],
        borderColor: ['#fff', '#fff', '#fff'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
        },
        title: {
          display: true,
          text: 'Listing Approval Status'
        }
      }
    }
  });
</script>

</body>
</html>
