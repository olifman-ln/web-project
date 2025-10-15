<?php
session_start();
include 'db.php'; // ensure this file connects to your database

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Fetch payments with tenant and house info
$sql = "SELECT 
            p.*, 
            u.full_name AS tenant_name, 
            h.title AS house_title 
        FROM payments p
        JOIN users u ON p.tenant_id = u.user_id
        JOIN houses h ON p.house_id = h.id
        ORDER BY p.payment_date DESC";


$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Oversight</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <style>
    .payment-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    .payment-table th, .payment-table td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    .payment-table th {
      background-color: #f9f9f9;
    }
    .receipt-link {
      color: blue;
      text-decoration: underline;
    }
    h1{
      color:black;
      font-size:25px;
    }
  </style>
</head>
<body>

<header class="header">
  <h1>Admin - Payment Oversight</h1>
</header>

<div class="container">
  <aside class="sidebar">
    <ul>
      <li><a href="admin_dashboard.php">Dashboard</a></li>
      <li><a href="user_management.php">User Management</a></li>
      <li><a href="house_approval.php">House Approvals</a></li>
      <li><a href="reports.php">Reports</a></li>
      <li><a href="payment_oversight.php" class="active">Payments</a></li>
      <li><a href="system_settings.php">Settings</a></li>
    </ul>
  </aside>

  <main class="main-content">
    <h2>All Payment Transactions</h2>

    <table class="payment-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tenant</th>
          <th>House</th>
          <th>Amount (ETB)</th>
          <th>Method</th>
          <th>Status</th>
          <th>Date</th>
          <th>Receipt</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['tenant_name']) ?></td>
              <td><?= htmlspecialchars($row['house_title']) ?></td>
              <td><?= $row['amount'] ?></td>
              <td><?= htmlspecialchars($row['method']) ?></td>
              <td><?= $row['status'] ?></td>
              <td><?= $row['payment_date'] ?></td>
              <td>
                <?php if (!empty($row['receipt'])): ?>
                  <a href="uploads/receipts/<?= $row['receipt'] ?>" target="_blank" class="receipt-link">View</a>
                <?php else: ?>
                  N/A
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8">No payments found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>
</div>

</body>
</html>
