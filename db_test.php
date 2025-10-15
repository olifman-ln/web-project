<?php
require 'config.php';
$stmt = $pdo->query("SELECT DATABASE()");
echo json_encode($stmt->fetch());
// Should output {"DATABASE()":"web_db"}
?>