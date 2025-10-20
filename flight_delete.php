<?php
include 'auth_check.php';
include 'dbconnect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "Access denied.";
    exit();
}

if (!isset($_GET['id'])) { header('Location: flight_view.php'); exit(); }
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM flights WHERE flight_id=$id");
header("Location: flight_view.php");
exit();
?>