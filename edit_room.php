<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}


$room_id = $_GET['id'] ?? null;
if(!$room_id){
    header("Location: admin_dashboard.php");
    exit();
}

$room = $conn->query("SELECT * FROM rooms WHERE room_id=$room_id")->fetch_assoc();

$message = '';

if(isset($_POST['update_room'])){
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $imageName = $room['image']; 
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/rooms/";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("UPDATE rooms SET room_type=?, price=?, status=?, image=? WHERE room_id=?");
    $stmt->bind_param("sdssi", $type, $price, $status, $imageName, $room_id);

    if($stmt->execute()){
        $message = "Room updated successfully!";
        $room = $conn->query("SELECT * FROM rooms WHERE room_id=$room_id")->fetch_assoc();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<h2>Edit Room</h2>
<?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h2></h2>

    <a href="rooms.php" class="btn btn-primary">
        View Update
    </a>
</div>
    <div class="mb-3">
        <label>Room Type</label>
        <select name="room_type" class="form-select" required>
            <option value="Standard" <?= $room['room_type']=='Standard'?'selected':'' ?>>Standard</option>
            <option value="Deluxe" <?= $room['room_type']=='Deluxe'?'selected':'' ?>>Deluxe</option>
            <option value="Suite" <?= $room['room_type']=='Suite'?'selected':'' ?>>Suite</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $room['price'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="Available" <?= $room['status']=='Available'?'selected':'' ?>>Available</option>
            <option value="Booked" <?= $room['status']=='Booked'?'selected':'' ?>>Booked</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Room Photo</label><br>
        <?php if(!empty($room['image'])): ?>
            <img src="uploads/rooms<?= $room['image'] ?>" 
                 alt="Room Image" style="width:120px; margin-bottom:10px; border-radius:5px;"><br>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*">
        <small class="text-muted">Leave empty to keep existing photo</small>
    </div>

    <button type="submit" name="update_room" class="btn btn-success" style="margin-bottom: 30px;">Update Room</button>
</form>

<?php include 'footer.php'; ?>