<?php
require 'config.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(['error' => 'Unauthorized']));
}

$data = json_decode(file_get_contents("php://input"), true);

try {
    if($data['action'] === 'add') {
        $stmt = $pdo->prepare("
            INSERT INTO favorites (user_id, property_id) 
            VALUES (?, ?)
        ");
    } else {
        $stmt = $pdo->prepare("
            DELETE FROM favorites 
            WHERE user_id = ? AND property_id = ?
        ");
    }
    
    $stmt->execute([$_SESSION['user_id'], $data['property_id']]);
    echo json_encode(['success' => true]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Favorite update failed']);
}
?>