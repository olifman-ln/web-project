<?php
include 'db.php';
session_start();

// Ensure owner is logged in
if (!isset($_SESSION['owner_id'])) {
    header('Location: login.php');
    exit();
}
$owner_id = $_SESSION['owner_id'];

$query = "
    SELECT 
        payments.id,
        users.full_name AS tenant_name,
        houses.title AS house_title,
        payments.amount,
        payments.method,
        payments.status,
        payments.payment_date
    FROM payments
    INNER JOIN users ON payments.tenant_id = users.user_id
    INNER JOIN houses ON payments.house_id = houses.id
    WHERE payments.owner_id = ?
    ORDER BY payments.payment_date DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();

$payments = [];
while ($row = $result->fetch_assoc()) {
    $payments[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Payment History - House Owner Dashboard</title>
  <style>
  /* General Styles */
  body {
    font-family: Arial, sans-serif;
    background-color: #f0f4f8;
    margin: 0;
    padding: 0;
    color: #1B2A41;
  }
  
  .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px;
  }
  
  /* Header */
  h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #1B2A41;
  }
  
  /* Filters */
  .filters {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    justify-content: space-between;
  }
  
  .filters input,
  .filters select {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    width: 100%;
    max-width: 250px;
  }
  
  @media (max-width: 768px) {
    .filters input,
    .filters select {
      max-width: 100%;
      margin-bottom: 10px;
    }
  }
  
  @media (max-width: 480px) {
    .filters {
      flex-direction: column;
      align-items: stretch;
    }
  
    .filters input,
    .filters select {
      max-width: 100%;
      margin-bottom: 15px;
    }
  }
  
  /* Table */
  table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  }
  
  thead {
    background-color: white;
    color:black;
  }
  
  th,
  td {
    padding: 14px 18px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }
  
  tbody tr:hover {
    background-color: #f2f9ff;
  }
  
  .status-paid {
    color: green;
    font-weight: bold;
  }
  
  .status-pending {
    color: orange;
    font-weight: bold;
  }
  
  /* Responsive for Table */
  @media (max-width: 768px) {
    th, td {
      padding: 12px 10px;
    }
  
    table {
      font-size: 14px;
    }
  }
  
  @media (max-width: 480px) {
    th, td {
      padding: 10px 8px;
    }
  
    table {
      font-size: 12px;
    }
  
    /* Table headers stacked vertically on small screens */
    thead {
      display: block;
    }
  
    thead tr {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
  
    th {
      text-align: right;
      font-weight: normal;
    }
  
    td {
      display: block;
      text-align: left;
      padding: 10px;
      border-top: 1px solid #ddd;
    }
  }
  
  /* Optional: Add a footer or message for mobile view */
  @media (max-width: 480px) {
    .container {
      padding: 15px;
    }
  }
</style>
</head>

<body>

<div class="container">
    <h1>Payment History</h1>

    <div class="filters">
      <input type="date" id="start-date" placeholder="Start Date">
      <input type="date" id="end-date" placeholder="End Date">
      <select id="payment-method">
        <option value="">All Methods</option>
        <option value="bank">Bank Transfer</option>
        <option value="mobile">Mobile Money</option>
        <option value="cash">Cash</option>
      </select>
      <input type="text" id="search-tenant" placeholder="Search by tenant name">
    </div>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Tenant Name</th>
          <th>House</th>
          <th>Amount (ETB)</th>
          <th>Method</th>
          <th>Status</th>
          <th>Paid On</th>
        </tr>
      </thead>
      <tbody id="payment-data">
        <?php if (count($payments) > 0): ?>
            <?php foreach ($payments as $index => $payment): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($payment['tenant_name']) ?></td>
                    <td><?= htmlspecialchars($payment['house_title']) ?></td>
                    <td><?= number_format($payment['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($payment['method']) ?></td>
                    <td class="status-<?= strtolower($payment['status']) ?>"><?= $payment['status'] ?></td>
                    <td><?= date('Y-m-d', strtotime($payment['payment_date'])) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No payment history available.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
</div>

<!-- Original JavaScript (Filters and Search) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const paymentMethodSelect = document.getElementById('payment-method');
    const searchTenantInput = document.getElementById('search-tenant');
    const paymentRows = Array.from(document.querySelectorAll('#payment-data tr'));

    function filterPayments() {
        const startDate = startDateInput.value ? new Date(startDateInput.value) : null;
        const endDate = endDateInput.value ? new Date(endDateInput.value) : null;
        const paymentMethod = paymentMethodSelect.value.toLowerCase();
        const searchTenant = searchTenantInput.value.toLowerCase();

        paymentRows.forEach(row => {
            const columns = row.querySelectorAll('td');
            if (columns.length < 7) return;

            const tenantName = columns[1].textContent.toLowerCase();
            const method = columns[4].textContent.toLowerCase();
            const paymentDate = new Date(columns[6].textContent);

            const matchesDate = (!startDate || paymentDate >= startDate) && (!endDate || paymentDate <= endDate);
            const matchesMethod = !paymentMethod || method.includes(paymentMethod);
            const matchesTenant = !searchTenant || tenantName.includes(searchTenant);

            if (matchesDate && matchesMethod && matchesTenant) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    startDateInput.addEventListener('change', filterPayments);
    endDateInput.addEventListener('change', filterPayments);
    paymentMethodSelect.addEventListener('change', filterPayments);
    searchTenantInput.addEventListener('input', filterPayments);
});
</script>

</body>
</html>
