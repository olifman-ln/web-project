<?php
include 'db.php';
session_start();

// Ensure the owner is logged in
if (!isset($_SESSION['owner_id'])) {
    die("Access denied. Please log in first.");
}

$owner_id = $_SESSION['owner_id'];


// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $title = htmlspecialchars(trim($_POST['title']));
    $location = htmlspecialchars(trim($_POST['location']));
    $price = intval($_POST['price']);
    $description = htmlspecialchars(trim($_POST['description']));

    // Check required inputs
    if (empty($title) || empty($location) || empty($price) || empty($description)) {
        die("All fields are required.");
    }

    // Handle photo upload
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
    } else {
        die("Photo upload is required.");
    }

    // Insert into the database
    $stmt = $conn->prepare("INSERT INTO houses (title, description, price, location, owner_id, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisis", $title, $description, $price, $location, $owner_id, $filePath);

    if ($stmt->execute()) {
        echo "<p>✅ House posted successfully!</p>";
        echo "<p><a href='manage_list.php'>Go to Manage Listings</a></p>";
        header("Location: manage_list.php");
    } else {
        echo "<p>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
