<?php
include 'db.php';
session_start();

// Ensure the owner is logged in
if (!isset($_SESSION['owner_id'])) {
    die("Access denied. Please log in first.");
}

$owner_id = $_SESSION['owner_id'];


// Fetch the houses listed by the logged-in owner
$query = "SELECT * FROM houses WHERE owner_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if there are houses listed by the owner
if ($result->num_rows > 0) {
    echo "<h2>Your Posted Houses</h2>";
    echo "<table border='1' cellspacing='0' cellpadding='10'>";
    echo "<thead><tr><th>Title</th><th>Location</th><th>Price</th><th>Description</th><th>Image</th><th>Actions</th></tr></thead><tbody>";

    // Display each house
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . htmlspecialchars($row['location']) . "</td>";
        echo "<td>" . htmlspecialchars($row['price']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td><img src='" . htmlspecialchars($row['image']) . "' alt='House Image' width='100'></td>";
        echo "<td>
                <a href='edit_house.php?id=" . $row['id'] . "'>Edit</a> | 
                <a href='delete_house.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this house?\")'>Delete</a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>You have not posted any houses yet.</p>";
}

$stmt->close();
$conn->close();
?>
