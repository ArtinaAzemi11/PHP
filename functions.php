<?php
include 'db.php';

function total_rooms() {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc();
    return $res['total'];
}

function total_reservations() {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM reservations")->fetch_assoc();
    return $res['total'];
}


function total_customers() {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='customer'")->fetch_assoc();
    return $res['total'];
}

function available_rooms() {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM rooms WHERE status='Available'")->fetch_assoc();
    return $res['total'];
}

function user_bookings($user_id) {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM reservations WHERE user_id=$user_id")->fetch_assoc();
    return $res['total'];
}
?>