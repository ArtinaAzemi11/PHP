<?php
session_start();
include 'db.php';

$message = '';

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0) {
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
        $stmt->bind_param("sss", $name, $email, $password);
        if($stmt->execute()) {
            $message = "Registration successful! You can now login.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Hotel Management System</title>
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
        .btn-primary {
            background-color: #3A8DFF;
            border-color: #3A8DFF;
        }
        .btn-primary:hover {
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
            <h3 class="card-title mb-4">Register</h3>
            <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="register" class="btn btn-primary btn-lg">Register</button>
                </div>
            </form>
            <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

</body>
</html>