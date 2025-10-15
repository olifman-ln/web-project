<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update'])) {
        $id = $_POST['user_id'];
        $role = $_POST['role'];

        // Sanitize inputs
        $id = mysqli_real_escape_string($conn, $id);
        $role = mysqli_real_escape_string($conn, $role);

        $sql = "UPDATE users SET role='$role' WHERE user_id='$id'";
        if (mysqli_query($conn, $sql)) {
            header("Location: user_management.php?message=User updated successfully");
            exit();
        } else {
            echo "Error updating user: " . mysqli_error($conn);
        }
    }

    if (isset($_POST['delete'])) {
        $id = $_POST['user_id'];

        // Sanitize input
        $id = mysqli_real_escape_string($conn, $id);

        $sql = "DELETE FROM users WHERE user_id='$id'";
        if (mysqli_query($conn, $sql)) {
            header("Location: user_management.php?message=User deleted successfully");
            exit();
        } else {
            echo "Error deleting user: " . mysqli_error($conn);
        }
    }
} else {
    echo "Invalid request.";
}
?>
