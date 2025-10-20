<?php
include 'dbconnect.php';
session_start();

$result = mysqli_query($conn, "SELECT * FROM flights ORDER BY departure_time ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Flights</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">FlightBooking</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="bookings_view.php">My Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Available Flights</h3>
    <?php if (isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
        <a class="btn btn-warning" href="flight_add.php">Add Flight</a>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>ID</th><th>Number</th><th>From</th><th>To</th><th>Departure</th><th>Arrival</th><th>Price</th><th>Total</th><th>Available</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo $row['flight_id']; ?></td>
          <td><?php echo htmlspecialchars($row['flight_number']); ?></td>
          <td><?php echo htmlspecialchars($row['departure_city']); ?></td>
          <td><?php echo htmlspecialchars($row['arrival_city']); ?></td>
          <td><?php echo $row['departure_time']; ?></td>
          <td><?php echo $row['arrival_time']; ?></td>
          <td><?php echo $row['price']; ?></td>
          <td><?php echo $row['total_seats']; ?></td>
          <td><?php echo $row['available_seats']; ?></td>
          <td>
            <?php if (isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
                <a class="btn btn-sm btn-info" href="flight_edit.php?id=<?php echo $row['flight_id']; ?>">Edit</a>
                <a class="btn btn-sm btn-danger" href="flight_delete.php?id=<?php echo $row['flight_id']; ?>" onclick="return confirm('Delete this flight?')">Delete</a>
            <?php else: ?>
                <a class="btn btn-sm btn-success" href="bookings_add.php?flight=<?php echo $row['flight_id']; ?>">Book</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
