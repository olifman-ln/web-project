<?php
include('config.php');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tenant') {
    http_response_code(403);
    die(json_encode(['error' => 'Unauthorized']));
}

$data = json_decode(file_get_contents("php://input"), true);

try {
    // Check availability
    $stmt = $pdo->prepare("
        SELECT * FROM bookings 
        WHERE property_id = ? 
        AND ((start_date BETWEEN ? AND ?) 
        OR (end_date BETWEEN ? AND ?))
    ");
    $stmt->execute([
        $data['property_id'],
        $data['start_date'],
        $data['end_date'],
        $data['start_date'],
        $data['end_date']
    ]);
    
    if($stmt->rowCount() > 0) {
        http_response_code(409);
        die(json_encode(['error' => 'Property not available']));
    }

    // Create booking
    $stmt = $pdo->prepare("
        INSERT INTO bookings 
        (tenant_id, property_id, start_date, end_date, occupants, message)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $data['property_id'],
        $data['start_date'],
        $data['end_date'],
        $data['occupants'],
        $data['message']
    ]);
    
    echo json_encode(['booking_id' => $pdo->lastInsertId()]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Booking failed']);
}
?>