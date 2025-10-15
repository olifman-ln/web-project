<?php
require 'config.php';
require 'telebirr-config.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(['error' => 'Unauthorized']));
}

$data = json_decode(file_get_contents("php://input"), true);

try {
    $transaction_id = 'TXN-' . time() . '-' . bin2hex(random_bytes(4));
    
    $stmt = $pdo->prepare("
        INSERT INTO payments 
        (booking_id, amount, payment_method, transaction_id)
        VALUES (?, ?, 'Telebirr', ?)
    ");
    $stmt->execute([
        $data['booking_id'],
        $data['amount'],
        $transaction_id
    ]);
    
    // Simulate Telebirr API call
    $payment_url = $telebirrConfig['base_url'] . "?txn_id=$transaction_id";
    
    echo json_encode([
        'payment_url' => $payment_url,
        'transaction_id' => $transaction_id
    ]);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Payment initiation failed']);
}
?>