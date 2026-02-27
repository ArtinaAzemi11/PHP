<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit();
}

$rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
?>

<div class="jumbotron text-center py-5 bg-light mb-4">
    <h1 class="display-4">Welcome to Our Hotel</h1>
    <p class="lead">Book your perfect stay with us!</p>
    <a href="rooms.php" class="btn btn-primary btn-lg">View Rooms</a>
    <div class="mt-4">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-success btn-lg me-2">Login</a>
                    <a href="register.php" class="btn btn-primary btn-lg">Register</a>
                <?php else: ?>
                    <?php if($_SESSION['role']=='admin'): ?>
                        <a href="admin_dashboard.php" class="btn btn-success btn-lg">Go to Dashboard</a>
                    <?php else: ?>
                        <a href="customer_dashboard.php" class="btn btn-success btn-lg">Go to Dashboard</a>
                    <?php endif; ?>
                <?php endif; ?>
    </div>
</div>

<div class="container" id="rooms">
    <h2 class="mb-4">Available Rooms</h2>
    <div class="row">
        <?php while($row = $rooms->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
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
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>