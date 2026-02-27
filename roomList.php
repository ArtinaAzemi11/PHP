<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$availableRooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
$bookedRooms = $conn->query("SELECT * FROM rooms WHERE status='Booked'");
?>

<div class="container mt-4">

    <h2>Manage Rooms</h2>

    <h4 class="mt-4 text-success" style="text-align:center; margin-bottom:30px;">Available Rooms</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Type</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $availableRooms->fetch_assoc()): ?>
            <tr>
                <td><?= $row['room_id'] ?></td>

                <td>
                    <?php if(!empty($row['image'])): ?>
                        <img src="uploads/rooms/<?= $row['image'] ?>" width="80">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>

                <td><?= $row['room_type'] ?></td>
                <td>$<?= $row['price'] ?></td>

                <td>
                    <a href="edit_room.php?id=<?= $row['room_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_room.php?id=<?= $row['room_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this room?');">Delete</a>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>


    <h4 class="mt-5 text-danger" style="text-align:center; margin-bottom:30px;">Booked Rooms</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Type</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $bookedRooms->fetch_assoc()): ?>
            <tr>
                <td><?= $row['room_id'] ?></td>

                <td>
                    <?php if(!empty($row['image'])): ?>
                        <img src="uploads/rooms/<?= $row['image'] ?>" width="80">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>

                <td><?= $row['room_type'] ?></td>
                <td>$<?= $row['price'] ?></td>

                <td>
                    <a href="edit_room.php?id=<?= $row['room_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_room.php?id=<?= $row['room_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this room?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div style="margin-bottom:30px;">

<?php include 'footer.php'; ?>