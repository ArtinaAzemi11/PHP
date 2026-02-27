<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$user_id = $_GET['id'] ?? null;
if(!$user_id){
    header("Location: users.php");
    exit();
}

$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
if(!$user){
    die("User not found");
}

$message = '';
if(isset($_POST['update_user'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE user_id=?");
    $stmt->bind_param("sssi", $name, $email, $role, $user_id);

    if($stmt->execute()){
        $message = "User updated successfully!";
        $user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<div class="container my-5">
    <h2>Edit User</h2>
    <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                <option value="customer" <?= $user['role']=='customer'?'selected':'' ?>>Customer</option>
            </select>
        </div>
        <button type="submit" name="update_user" class="btn btn-success">Update User</button>
        <a href="users.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>