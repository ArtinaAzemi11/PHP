<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

//if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
//    header("Location: login.php");
//    exit();
//}

$room_id = $_GET['room_id'] ?? null;
if(!$room_id){
    header("Location: rooms.php");
    exit();
}

$room = $conn->query("SELECT * FROM rooms WHERE room_id=$room_id")->fetch_assoc();

$message = '';
if(isset($_POST['book'])){
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO reservations (user_id, room_id, check_in, check_out) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $room_id, $check_in, $check_out);

    if($stmt->execute()){
        $message = "Room booked successfully! Waiting for admin approval.";
        $conn->query("UPDATE rooms SET status='Booked' WHERE room_id=$room_id");
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<h2>Book Room - <?= $room['room_type'] ?></h2>

<?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>

<div class="d-flex align-items-start gap-4 mb-4 flex-wrap" style="margin-left: 40px;">

    <?php if(!empty($room['image'])): ?>
        <img src="uploads/rooms/<?= $room['image'] ?>" 
             alt="Room Image"
             class="rounded"
             style="width:400px; height:260px; object-fit:cover;">
    <?php endif; ?>

    <div class="card p-3" style="min-width:400px; margin-left: 40px;">
        
        <h4 class="mb-3" style="margin-left: 15px;"><?= $room['room_type'] ?></h4>

        <p style="margin-left: 40px;">
                Type: <?= $room['room_type'] ?>
        </p>

        <p style="margin-left: 40px;">
                Price: $<?= $room['price'] ?>
        </p>

        <p style="margin-left: 40px;">
                Status: <?= $room['status'] ?>
        </p>

    </div>

</div>

<form method="POST">
    <div class="mb-3">
        <label>Check-In Date</label>
        <input type="date" name="check_in" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Check-Out Date</label>
        <input type="date" name="check_out" class="form-control" required>
    </div>
    <button type="submit" name="book" class="btn btn-primary" style="margin-bottom:40px;">Book Now</button>
</form>

<?php include 'footer.php'; ?>