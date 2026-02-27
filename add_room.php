<?php
session_start();

include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$message = '';

if(isset($_POST['add_room'])){
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $imageName = null;

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/rooms/";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO rooms (room_type, price, status, image) VALUES (?, ?, 'Available', ?)");
    $stmt->bind_param("sds", $type, $price, $imageName);

    if($stmt->execute()){
        $message = "Room added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<h2>Add Room</h2>
<?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h2></h2>

    <a href="rooms.php" class="btn btn-primary">
        View Rooms
    </a>
</div>
    <div class="mb-3">
        <label>Room Type</label>
        <select name="room_type" class="form-select" required>
            <option value="">Select Type</option>
            <option value="Standard">Standard</option>
            <option value="Deluxe">Deluxe</option>
            <option value="Suite">Suite</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Room Photo</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" name="add_room" class="btn btn-primary">Add Room</button>
</form>

<?php include 'footer.php'; ?>