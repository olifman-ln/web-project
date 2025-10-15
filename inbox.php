<?php
session_start();
include 'db.php'; // Your database connection
// Check if the owner is logged in
if (!isset($_SESSION['owner_id'])) {
    header('Location: owner_login.php');
    exit();
}

$owner_id = $_SESSION['owner_id'];

// Handle marking notifications as read
if (isset($_GET['mark_read'])) {
    $notification_id = $_GET['mark_read'];

    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notification_id, $owner_id);
    $stmt->execute();
    $stmt->close();
    header("Location: inbox.php");
    exit();
}

// Handle marking all notifications as read
if (isset($_GET['mark_all_read'])) {
    $sql = "UPDATE notifications SET is_read = 1 WHERE owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $owner_id);
    $stmt->execute();
    $stmt->close();
    header("Location: inbox.php");
    exit();
}

// Handle deleting a notification
if (isset($_GET['delete'])) {
    $notification_id = $_GET['delete'];

    $sql = "DELETE FROM notifications WHERE id = ? AND owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notification_id, $owner_id);
    $stmt->execute();
    $stmt->close();
    header("Location: inbox.php");
    exit();
}

// Fetch notifications
$sql = "SELECT id, message, is_read, created_at FROM notifications WHERE owner_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

$stmt->close();

// Get unread notification count
$sql_unread_count = "SELECT COUNT(*) AS unread_count FROM notifications WHERE owner_id = ? AND is_read = 0";
$stmt_unread_count = $conn->prepare($sql_unread_count);
$stmt_unread_count->bind_param("i", $owner_id);
$stmt_unread_count->execute();
$result_unread_count = $stmt_unread_count->get_result();
$row_unread_count = $result_unread_count->fetch_assoc();
$unread_count = $row_unread_count['unread_count'];
$stmt_unread_count->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inbox / Notifications</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #e3f2fd;
      margin: 0;
      padding: 0;
      color: #333333;
    }

    header {
      background-color:#ffffff;
      color: black;
      padding: 20px;
      text-align: center;
      position: relative;
    }

    .notification-counter {
      position: absolute;
      top: 20px;
      right: 20px;
      background-color: #ff3b30;
      color: white;
      border-radius: 50%;
      padding: 5px 10px;
      font-size: 14px;
      font-weight: bold;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #337ab7;
      margin-bottom: 30px;
    }

    .notification {
      border-bottom: 1px solid #ddd;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      background-color: #f0f8ff;
      transition: background-color 0.3s;
    }

    .notification.read {
      background-color: #ffffff;
      color: #777;
    }

    .notification:last-child {
      border-bottom: none;
    }

    .notification-time {
      font-size: 0.85em;
      color: #666666;
      margin-top: 8px;
    }

    .no-notifications {
      text-align: center;
      color: #999999;
      font-size: 1.2em;
      margin-top: 50px;
    }

    .mark-all-read {
      text-align: center;
      margin-top: 30px;
    }

    .mark-all-read button {
      padding: 10px 15px;
      font-size: 16px;
      background-color: #337ab7;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .mark-all-read button:hover {
      background-color: #286090;
    }

    .delete-link {
      color: #ff3b30;
      font-size: 0.9em;
      text-decoration: none;
      cursor: pointer;
    }
  </style>
</head>

<body>

<header>
  <h1>Inbox / Notifications</h1>
  <div class="notification-counter"><?php echo $unread_count; ?></div>
</header>

<div class="container">
  <h2>Your Messages</h2>

  <?php if (count($notifications) > 0): ?>
    <?php foreach ($notifications as $notification): ?>
      <div class="notification <?php echo $notification['is_read'] ? 'read' : ''; ?>">
        <strong><?php echo htmlspecialchars($notification['message']); ?></strong>
        <div class="notification-time">
          <?php echo date('F j, Y, g:i a', strtotime($notification['created_at'])); ?>
        </div>
        <?php if (!$notification['is_read']): ?>
          <a href="inbox.php?mark_read=<?php echo $notification['id']; ?>">Mark as Read</a>
        <?php endif; ?>
        <a href="inbox.php?delete=<?php echo $notification['id']; ?>" class="delete-link">Delete</a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-notifications">
      No notifications yet.
    </div>
  <?php endif; ?>

  <div class="mark-all-read">
    <a href="inbox.php?mark_all_read=1">
      <button>Mark All as Read</button>
    </a>
  </div>

</div>

</body>
</html>
