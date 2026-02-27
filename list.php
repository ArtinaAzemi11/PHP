<?php
session_start();
include 'db.php';
include 'header.php';

// Check customer
//if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
//    header("Location: login.php");
//    exit();
//}


$rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
?>

<h2>Available Rooms</h2>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2></h2>

    <a href="add_room.php" class="btn btn-primary">
        + Add Room
    </a>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Type</th>
            <th>Price ($)</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $rooms->fetch_assoc()): ?>
        <tr>
            <td><?= $row['room_id'] ?></td>
            
            <td>
                <?php if(!empty($row['image'])): ?>
                    <img src="uploads/rooms/<?= $row['image'] ?>" 
                         alt="Room Photo" 
                         style="width:80px; height:auto; border-radius:5px;">
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
            
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['price'] ?></td>
            <!--<td>
                <a href="book_room.php?room_id=<?= $row['room_id'] ?>" 
                   class="btn btn-primary btn-sm">Book</a>
            </td>-->
            <td>
                <a href="edit_room.php?id=<?= $row['room_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                <a href="delete_room.php?id=<?= $row['room_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this room?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>