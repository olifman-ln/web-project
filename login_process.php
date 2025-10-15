<?php
include 'db.php';

$email = trim($_POST['email']);
$password = $_POST['password'];

// Find user by email
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password
    if (password_verify($password, $user['password'])) {
        // Redirect based on role
        if ($user['role'] === "tenant") {
            header("Location: tenant_dashboard.php");
        }
        elseif($user['role']==="admin"){
header("Location: admin_dashboard.php");
        }
        else {
            header("Location: owner_dashboard.php");
        }
        exit();
    } else {
        echo "Invalid password.";
    }
} else {
    echo "User not found.";
}

$conn->close();
?>
