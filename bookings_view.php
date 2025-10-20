<?php
include 'auth_check.php';
include 'dbconnect.php';

$is_admin = (isset($_SESSION['role']) && $_SESSION['role']=='admin');

if ($is_admin) {
    $result = mysqli_query($conn, "SELECT b.*, f.flight_number, u.name FROM bookings b JOIN flights f ON b.flight_id=f.flight_id JOIN users u ON b.user_id=u.user_id ORDER BY b.booking_date DESC");
} else {
    $uid = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT b.*, f.flight_number FROM bookings b JOIN flights f ON b.flight_id=f.flight_id WHERE b.user_id=$uid ORDER BY b.booking_date DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><?php echo $is_admin ? 'All Bookings' : 'My Bookings'; ?></h3>
    <a class="btn btn-success" href="bookings_add.php">New Booking</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th><th>Flight</th><th>User</th><th>Seats</th><th>Status</th><th>Booked At</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo $row['booking_id']; ?></td>
            <td><?php echo htmlspecialchars($row['flight_number']); ?></td>
            <td><?php echo $is_admin ? htmlspecialchars($row['name']) : 'You'; ?></td>
            <td><?php echo $row['seats_booked']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td>
              <a class="btn btn-sm btn-info" href="bookings_edit.php?id=<?php echo $row['booking_id']; ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="bookings_delete.php?id=<?php echo $row['booking_id']; ?>" onclick="return confirm('Cancel this booking?')">Cancel</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
