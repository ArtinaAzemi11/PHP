<?php
session_start();

include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_GET['approve'])){
    $res_id = $_GET['approve'];
    $conn->query("UPDATE reservations SET status='Approved' WHERE reservation_id=$res_id");
}
if(isset($_GET['reject'])){
    $res_id = $_GET['reject'];
    $conn->query("UPDATE reservations SET status='Rejected' WHERE reservation_id=$res_id");
}

$reservations = $conn->query("
    SELECT r.*, u.name as customer_name, ro.room_type
    FROM reservations r
    JOIN users u ON r.user_id=u.user_id
    JOIN rooms ro ON r.room_id=ro.room_id
");
?>

<h2 style="margin-bottom:30px; margin-top:30px;">All Reservations</h2>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Room Type</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $reservations->fetch_assoc()): ?>
        <tr>
            <td><?= $row['reservation_id'] ?></td>
            <td><?= $row['customer_name'] ?></td>
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['check_in'] ?></td>
            <td><?= $row['check_out'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if($row['status']=='Pending'): ?>
                <a href="?approve=<?= $row['reservation_id'] ?>" class="btn btn-success btn-sm">Approve</a>
                <a href="?reject=<?= $row['reservation_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                <?php else: ?>
                <span class="text-muted">No actions</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
