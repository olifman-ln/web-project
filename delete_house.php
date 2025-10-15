<?php
include 'db.php';
session_start();

// Ensure the owner is logged in
if (!isset($_SESSION['owner_id'])) {
    die("Access denied. Please log in first.");
}

$owner_id = $_SESSION['owner_id'];
$house_id = isset($_GET['id']) ? $_GET['id'] : die("Invalid house ID.");
// Fetch the house details to get the image path
$query = "SELECT image FROM houses WHERE id = ? AND owner_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $house_id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("House not found or you don't have permission to delete this house.");
}

$house = $result->fetch_assoc();
$imagePath = $house['image'];

// Delete the house from the database
$deleteQuery = "DELETE FROM houses WHERE id = ? AND owner_id = ?";
$deleteStmt = $conn->prepare($deleteQuery);
$deleteStmt->bind_param("ii", $house_id, $owner_id);

if ($deleteStmt->execute()) {
    // Optionally, delete the image file if it exists
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
    echo "<p>✅ House deleted successfully!</p>";
    echo "<p><a href='manage_list.php'>Back to Manage Listings</a></p>";
} else {
    echo "<p>❌ Error: " . $deleteStmt->error . "</p>";
}

$deleteStmt->close();
$conn->close();
?>
