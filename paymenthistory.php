<?php
// Connect to database
include 'db.php'; // Adjust path if needed

// Fetch all payments
$sql = "SELECT payments.*, houses.title AS house_title
        FROM payments
        JOIN houses ON payments.house_id = houses.id
        ORDER BY payment_date DESC";
$result = mysqli_query($conn, $sql);

$payments = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $payments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History - Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .payment-card {
            transition: transform 0.2s;
            border-left: 4px solid transparent;
        }
        .payment-card.Completed { border-left-color: #00b894; }
        .payment-card.Failed { border-left-color: #d63031; }
        .payment-card.Pending { border-left-color: #fdcb6e; }
        .status-badge { font-size: 0.8rem; padding: 0.35rem 0.7rem; }
        .receipt-link:hover { text-decoration: underline; }
        .table-light { font-size: 20px; }
    </style>
</head>

<body>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-file-invoice-dollar me-2"></i>Payment History</h1>
        <div class="d-flex gap-2">
            <input type="text" id="searchInput" class="form-control" placeholder="Search property..." style="max-width: 250px;">
            <select id="statusFilter" class="form-select" style="max-width: 180px;">
                <option value="">All Statuses</option>
                <option value="Completed">Completed</option>
                <option value="Pending">Pending</option>
                <option value="Failed">Failed</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Property</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Receipt</th>
                </tr>
            </thead>
            <tbody id="paymentTable">
                <?php if (count($payments) > 0): ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr class="payment-card <?php echo $payment['status']; ?>" data-house="<?php echo strtolower($payment['house_title']); ?>" data-status="<?php echo $payment['status']; ?>">
                            <td>
                                <?php echo date('M d, Y', strtotime($payment['payment_date'])); ?><br>
                                <small class="text-muted"><?php echo date('h:i A', strtotime($payment['payment_date'])); ?></small>
                            </td>
                            <td>
                                <a href="#" class="text-decoration-none">
                                    <?php echo htmlspecialchars($payment['house_title']); ?>
                                </a>
                            </td>
                            <td>ETB <?php echo number_format($payment['amount'], 2); ?></td>
                            <td>
                                <?php
                                if ($payment['method'] == 'Telebirr') {
                                    echo '<i class="fas fa-mobile-alt me-2"></i>Telebirr';
                                } elseif ($payment['method'] == 'Visa') {
                                    echo '<i class="fab fa-cc-visa me-2"></i>Visa';
                                } elseif ($payment['method'] == 'Mastercard') {
                                    echo '<i class="fab fa-cc-mastercard me-2"></i>Mastercard';
                                } else {
                                    echo '<i class="fas fa-credit-card me-2"></i>' . htmlspecialchars($payment['method']);
                                }
                                ?>
                            </td>
                            <td>
                                <span class="badge status-badge 
                                    <?php 
                                        if ($payment['status'] == 'Completed') echo 'bg-success'; 
                                        elseif ($payment['status'] == 'Pending') echo 'bg-warning text-dark'; 
                                        else echo 'bg-danger'; 
                                    ?>">
                                    <?php echo $payment['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($payment['receipt'])): ?>
                                    <a href="<?php echo htmlspecialchars($payment['receipt']); ?>" class="receipt-link text-primary" target="_blank">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Not available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No payment records found.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

<script>
// JavaScript for searching and filtering
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const rows = document.querySelectorAll('#paymentTable tr');

function filterPayments() {
    const searchTerm = searchInput.value.toLowerCase();
    const selectedStatus = statusFilter.value;

    rows.forEach(row => {
        const house = row.dataset.house;
        const status = row.dataset.status;

        const matchesSearch = house.includes(searchTerm);
        const matchesStatus = selectedStatus === '' || status === selectedStatus;

        if (matchesSearch && matchesStatus) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', filterPayments);
statusFilter.addEventListener('change', filterPayments);
</script>

</body>
</html>
