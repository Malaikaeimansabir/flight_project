<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Flight Booking - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">FlightBooking</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="flight_view.php">Flights</a></li>
            <li class="nav-item"><a class="nav-link" href="bookings_view.php">My Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="card-title">Welcome to the Flight Booking System</h1>
      <p class="lead">A beginner-friendly PHP + MySQLi project with Bootstrap styling. Put this folder in htdocs and open <code>index.php</code>.</p>
      <hr>
      <p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="signup.php" class="btn btn-success">Sign Up</a>
            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="flight_view.php" class="btn btn-outline-secondary">View Flights (public)</a>
        <?php else: ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="flight_add.php" class="btn btn-warning">Add Flight (Admin)</a>
            <?php endif; ?>
            <a href="flight_view.php" class="btn btn-outline-secondary">View Flights</a>
            <a href="bookings_add.php" class="btn btn-success">Book a Flight</a>
            <a href="bookings_view.php" class="btn btn-info">My Bookings</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php endif; ?>
      </p>
    </div>
  </div>
</div>

</body>
</html>
