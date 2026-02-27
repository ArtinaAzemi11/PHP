<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$room_count = $conn->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
$reservation_count = $conn->query("SELECT COUNT(*) as total FROM reservations")->fetch_assoc()['total'];
$customer_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='customer'")->fetch_assoc()['total'];
?>

<h2 style="margin-bottom: 30px;">Admin Dashboard</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Rooms</h5>
                <p class="card-text fs-2"><?= $room_count ?></p>
                <a href="add_room.php" class="btn btn-light">Add Room</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Reservations</h5>
                <p class="card-text fs-2"><?= $reservation_count ?></p>
                <a href="reservations.php" class="btn btn-light">View Reservations</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Customers</h5>
                <p class="card-text fs-2"><?= $customer_count ?></p>
                <a href="users.php" class="btn btn-light">View Users</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>