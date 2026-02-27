<?php
session_start();
include 'db.php';
include 'header.php';


if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="jumbotron text-center py-5">
    <h1 class="display-4">Welcome to Our Hotel</h1>
    <p class="lead">Experience luxury and comfort during your stay</p>
    <!--<a href="#offers" class="btn btn-light btn-lg mt-3" style="background-color:#3399ff; color:white;">See What We Offer</a>-->
    <a href="#offers" class="btn btn-primary btn-lg">See What We Offer</a>
</div>

<div class="container my-5" id="offers">
    <h2 class="text-center mb-5 fw-bold">What We Offer</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center shadow rounded overflow-hidden border-0">
                <img src="uploads/rooms/room-service.png" class="card-img-top p-3" style="height:200px; object-fit:cover;" alt="Room Service">
                <div class="card-body">
                    <h5 class="card-title fw-bold">24/7 Room Service</h5>
                    <p class="card-text text-muted">Enjoy our round-the-clock room service for a hassle-free stay.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center shadow rounded overflow-hidden border-0">
                <img src="uploads/spa.jpg" class="card-img-top p-3" style="height:200px; object-fit:cover;" alt="Spa">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Relaxing Spa</h5>
                    <p class="card-text text-muted">Unwind and rejuvenate with our premium spa services.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center shadow rounded overflow-hidden border-0">
                <img src="uploads/pool.png" class="card-img-top p-3" style="height:200px; object-fit:cover;" alt="Pool">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Swimming Pool</h5>
                    <p class="card-text text-muted">Take a refreshing dip in our modern and clean swimming pool.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container text-center">
        <h2>About Our Hotel</h2>
        <p class="lead mt-3">Our hotel offers the perfect combination of luxury, comfort, and affordability. Whether you're here for business or leisure, we make sure your stay is memorable.</p>
        <a href="rooms.php" class="btn btn-success mt-3">Explore Our Services</a>
    </div>
</div>
</body>
</html>

<?php include 'footer.php'; ?>