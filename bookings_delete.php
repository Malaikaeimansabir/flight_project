<?php
include 'auth_check.php';
include 'dbconnect.php';

if (!isset($_GET['id'])) { header('Location: bookings_view.php'); exit(); }
$id = intval($_GET['id']);

// fetch booking
$res = mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$id");
$row = mysqli_fetch_assoc($res);
if (!$row) { header('Location: bookings_view.php'); exit(); }

$is_owner = ($_SESSION['user_id'] == $row['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role']=='admin');

if (!$is_owner && !$is_admin) { echo "Access denied."; exit(); }

// return seats if not already cancelled
if ($row['status'] != 'cancelled') {
    mysqli_query($conn, "UPDATE flights SET available_seats = available_seats + {$row['seats_booked']} WHERE flight_id={$row['flight_id']}");
}

mysqli_query($conn, "DELETE FROM bookings WHERE booking_id=$id");
header("Location: bookings_view.php");
exit();
?>