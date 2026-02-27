<?php
session_start();
include 'db.php';
include 'header.php';

$rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
?>
<div class="container" id="rooms">
    <h2 class="mb-4">Available Rooms</h2>
    <div class="row">
        <?php while($row = $rooms->fetch_assoc()): ?>
        <div class="col-md-4 mb-4" style="margin-top:10px;">
            <div class="card h-100 shadow-sm">
                <?php if(!empty($row['image'])): ?>
                <img src="uploads/rooms/<?= $row['image'] ?>" class="card-img-top" alt="Room Photo" style="height:200px; object-fit:cover;">
                <?php else: ?>
                <img src="uploads/rooms/default.jpg" class="card-img-top" alt="Room Photo" style="height:200px; object-fit:cover;">
                <?php endif; ?>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $row['room_type'] ?></h5>
                    <p class="card-text"><strong>Price:</strong> $<?= $row['price'] ?></p>
                    <p class="card-text"><strong>Status:</strong> <?= $row['status'] ?></p>
                    <a href="book_room.php?room_id=<?= $row['room_id'] ?>" class="btn btn-primary mt-auto">Book Now</a>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <a href="edit_room.php?id=<?= $row['room_id'] ?>" class="btn btn-warning mt-2">Edit</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>