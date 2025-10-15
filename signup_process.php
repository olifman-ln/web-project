<?php
/* Connect to DB*/
include 'db.php';
/*Sanitize and get POST data*/
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$role = $_POST['role'];

// Validate
if (empty($full_name) || empty($email) || empty($phone) || empty($password)|| empty($role) ) {
    die("Please fill in all fields.");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into DB
$sql = "INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $full_name, $email, $phone, $hashedPassword, $role);

if ($stmt->execute()) {
    // Redirect to dashboard
    if ($role === "tenant") {
        header("Location: tenant_dashboard.php");
    } else {
        header("Location: owner_dashboard.php");
    }
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
