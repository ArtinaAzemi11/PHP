<?php
session_start();
include 'db.php';

$message = '';

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Hotel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #6CC1FF 0%, #3A8DFF 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-center {
            width: 100%;
            max-width: 400px;
        }
        .card {
            border-radius: 12px;
        }
        .card-title {
            text-align: center;
            font-weight: bold;
            color: #333;
        }
        .btn-success {
            background-color: #3A8DFF;
            border-color: #3A8DFF;
        }
        .btn-success:hover {
            background-color: #2c6ad6;
            border-color: #2c6ad6;
        }
        .alert {
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="form-center">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="card-title mb-4">Login</h3>
            <?php if($message) echo "<div class='alert alert-danger'>$message</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="login" class="btn btn-success btn-lg">Login</button>
                </div>
            </form>
            <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>

</body>
</html>
