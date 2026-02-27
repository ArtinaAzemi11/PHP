<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location:login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bookings = $conn->query("
    SELECT r.*, ro.room_type 
    FROM reservations r
    JOIN rooms ro ON r.room_id=ro.room_id
    WHERE r.user_id=$user_id
");
?>

<h2>My Bookings</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Reservation ID</th>
            <th>Room Type</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $bookings->fetch_assoc()): ?>
        <tr>
            <td><?= $row['reservation_id'] ?></td>
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['check_in'] ?></td>
            <td><?= $row['check_out'] ?></td>
            <td><?= $row['status'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>