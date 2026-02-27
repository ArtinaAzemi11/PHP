<?php
session_start();

include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$room_id = $_GET['id'] ?? null;
if($room_id){
    $conn->query("DELETE FROM rooms WHERE room_id=$room_id");
}
header("Location: admin_dashboard.php");
exit();
?>