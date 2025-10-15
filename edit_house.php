<?php
include 'db.php';
session_start();

// Ensure the owner is logged in
/*if (!isset($_SESSION['owner_id'])) {
    die("Access denied. Please log in first.");
}*/

$owner_id = $_SESSION['owner_id'];
$house_id = isset($_GET['id']) ? $_GET['id'] : die("Invalid house ID.");
// Fetch the house details from the database
$query = "SELECT * FROM houses WHERE id = ? AND owner_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $house_id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("House not found or you don't have permission to edit this house.");
}

$house = $result->fetch_assoc();

// Handle form submission to update house details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $location = htmlspecialchars(trim($_POST['location']));
    $price = intval($_POST['price']);
    $description = htmlspecialchars(trim($_POST['description']));

    if (empty($title) || empty($location) || empty($price) || empty($description)) {
        die("All fields are required.");
    }

    // Handle photo upload (optional)
    $filePath = $house['image']; // Keep the old image if no new one is uploaded
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $file = $_FILES['photo'];

        if (!in_array($file['type'], $allowedTypes)) {
            die("Only JPG and PNG images are allowed.");
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            die("Image file too large. Max allowed size is 2MB.");
        }

        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid() . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            die("Failed to upload image.");
        }
    }

    // Update the house details in the database
    $updateQuery = "UPDATE houses SET title = ?, location = ?, price = ?, description = ?, image = ? WHERE id = ? AND owner_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ssissii", $title, $location, $price, $description, $filePath, $house_id, $owner_id);

    if ($updateStmt->execute()) {
        echo "<p>✅ House updated successfully!</p>";
        echo "<p><a href='manage_list.php'>Back to Manage Listings</a></p>";
    } else {
        echo "<p>❌ Error: " . $updateStmt->error . "</p>";
    }

    $updateStmt->close();
}

$conn->close();
?>

<!-- HTML Form for editing the house -->
<h2>Edit House</h2>
<form action="edit_house.php?id=<?php echo $house_id; ?>" method="POST" enctype="multipart/form-data">
    <label for="title">Title:</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($house['title']); ?>" required><br>

    <label for="location">Location:</label>
    <input type="text" name="location" value="<?php echo htmlspecialchars($house['location']); ?>" required><br>

    <label for="price">Price:</label>
    <input type="number" name="price" value="<?php echo htmlspecialchars($house['price']); ?>" required><br>

    <label for="description">Description:</label>
    <textarea name="description" required><?php echo htmlspecialchars($house['description']); ?></textarea><br>

    <label for="photo">New Image (optional):</label>
    <input type="file" name="photo"><br>

    <button type="submit">Update House</button>
</form>
