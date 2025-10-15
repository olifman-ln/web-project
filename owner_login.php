<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
}
    // Use hashed password in real apps (bcrypt/argon2), not MD5
    $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($owner_id, $db_password);
        $stmt->fetch();
    
        if (password_verify($password, $db_password)) {
            $_SESSION['owner_id'] = $owner_id;
            header("Location: owner_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
    $stmt->close();
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental House Management System</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: #e3f2fd;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-wrapper {
        width: 60%;
        max-width: 400px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(51, 122, 183, 0.1);
        overflow: hidden;
    }

    .login-header {
        background: #ffffff;
        padding: 2rem;
        text-align: center;
    }

    .login-title {
        color: black;
        font-size: 2rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .login-body {
        padding: 2.5rem 2rem;
    }

    .form-group {
        margin-bottom: 1.8rem;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 0.8rem;
        color: #555555;
        font-weight: 500;
        font-size: 0.95rem;
    }

    .form-input {
        width: 60%;
        padding: 1rem;
        border: 2px solid #e3f2fd;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #ffffff;
        color: #333333;
    }

    .form-input:focus {
        outline: none;
        border-color: #337ab7;
        box-shadow: 0 0 0 3px rgba(51, 122, 183, 0.15);
    }

    .form-input::placeholder {
        color: #999999;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
        background: #337ab7;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .submit-btn:hover {
        background: #2a6595;
        transform: translateY(-1px);
    }

    .error-message {
        background: #ffeaea;
        color: #d9534f;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        border: 1px solid #ffcccc;
        text-align: center;
        font-size: 0.95rem;
    }

    @media (max-width: 480px) {
        .login-wrapper {
            margin: 0.1rem;
        }

        .login-header {
            padding: 1.5rem;
        }

        .login-body {
            padding: 2rem 1.5rem;
        }
    }
</style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-header">
            <h1 class="login-title">Owner Login</h1>
        </div>
        
        <div class="login-body">
            <?php if (!empty($error)): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" 
                           class="form-input" 
                           id="email" 
                           name="email" 
                           placeholder="Enter your email"
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" 
                           class="form-input" 
                           id="password" 
                           name="password" 
                           placeholder="Enter your password"
                           required>
                </div>
                
                <button type="submit" class="submit-btn">login</button>
            </form>
        </div>
    </div>
</body>
