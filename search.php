<?php
require 'db.php';

$filters = [];
$params = [];

if(isset($_GET['location'])) {
    $filters[] = "location LIKE ?";
    $params[] = "%".$_GET['location']."%";
}

if(isset($_GET['min_price'])) {
    $filters[] = "price >= ?";
    $params[] = $_GET['min_price'];
}

if(isset($_GET['max_price'])) {
    $filters[] = "price <= ?";
    $params[] = $_GET['max_price'];
}

$where = $filters ? "WHERE " . implode(" AND ", $filters) : "";

try {
    $stmt = $pdo->prepare("
        SELECT p.*, u.full_name AS owner_name 
        FROM properties p
        JOIN users u ON p.owner_id = u.user_id
        $where
    ");
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Search failed']);
}
?>