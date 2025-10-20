<?php
include 'auth_check.php';
include 'dbconnect.php';

if (!isset($_GET['id'])) { header('Location: bookings_view.php'); exit(); }
$id = intval($_GET['id']);

// fetch booking
$res = mysqli_query($conn, "SELECT b.*, f.available_seats, f.flight_id FROM bookings b JOIN flights f ON b.flight_id=f.flight_id WHERE b.booking_id=$id");
$row = mysqli_fetch_assoc($res);
if (!$row) { echo "Booking not found."; exit(); }

$is_owner = ($_SESSION['user_id'] == $row['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role']=='admin');

if (!$is_owner && !$is_admin) { echo "Access denied."; exit(); }

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    if ($status == 'cancelled' && $row['status'] != 'cancelled') {
        // return seats
        mysqli_query($conn, "UPDATE flights SET available_seats = available_seats + {$row['seats_booked']} WHERE flight_id={$row['flight_id']}");
    }
    $update = "UPDATE bookings SET status='$status' WHERE booking_id=$id";
    if (mysqli_query($conn, $update)) {
        $message = "Updated.";
        $res = mysqli_query($conn, "SELECT b.*, f.available_seats, f.flight_id FROM bookings b JOIN flights f ON b.flight_id=f.flight_id WHERE b.booking_id=$id");
        $row = mysqli_fetch_assoc($res);
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title">Update Booking #<?php echo $row['booking_id']; ?></h3>
      <?php if($message): ?><div class="alert alert-info"><?php echo $message; ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select class="form-select" name="status">
            <option value="booked" <?php if($row['status']=='booked') echo 'selected'; ?>>booked</option>
            <option value="cancelled" <?php if($row['status']=='cancelled') echo 'selected'; ?>>cancelled</option>
          </select>
        </div>
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-secondary" href="bookings_view.php">Back</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
