<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_count = $conn->query("SELECT COUNT(*) as total FROM reservations WHERE user_id=$user_id")->fetch_assoc()['total'];
?>

<h2 style="margin-bottom: 30px;">Welcome, <?= $_SESSION['name'] ?>!</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">My Bookings</h5>
                <p class="card-text fs-2"><?= $booking_count ?></p>
                <a href="my_bookings.php" class="btn btn-light">View Bookings</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Available Rooms</h5>
                <p class="card-text fs-2"><?= $conn->query("SELECT COUNT(*) FROM rooms WHERE status='Available'")->fetch_assoc()['COUNT(*)'] ?></p>
                <a href="rooms.php" class="btn btn-light">Book a Room</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>