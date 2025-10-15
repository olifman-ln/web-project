<?php
session_start();
include 'db.php'; // Your database connection

if (isset($_POST['notification_id']) && isset($_SESSION['owner_id'])) {
    $notification_id = intval($_POST['notification_id']);
    $owner_id = $_SESSION['owner_id'];

    // Update the notification as read
    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notification_id, $owner_id);
    $stmt->execute();
}

// Redirect back to the inbox
header("Location: inbox.php");
exit();
?>
