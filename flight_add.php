<?php
include 'auth_check.php';
include 'dbconnect.php';

// only admin can add
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "Access denied. Only admin can add flights.";
    exit();
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fnum = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $from = mysqli_real_escape_string($conn, $_POST['departure_city']);
    $to = mysqli_real_escape_string($conn, $_POST['arrival_city']);
    $dtime = mysqli_real_escape_string($conn, $_POST['departure_time']);
    $atime = mysqli_real_escape_string($conn, $_POST['arrival_time']);
    $price = floatval($_POST['price']);
    $tseat = intval($_POST['total_seats']);
    $aseat = intval($_POST['available_seats']);

    $sql = "INSERT INTO flights (flight_number, departure_city, arrival_city, departure_time, arrival_time, price, total_seats, available_seats)
            VALUES ('$fnum', '$from', '$to', '$dtime', '$atime', '$price', $tseat, $aseat)";

    if (mysqli_query($conn, $sql)) {
        $message = "Flight added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title">Add New Flight</h3>
      <?php if($message): ?><div class="alert alert-info"><?php echo $message; ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Flight Number</label>
          <input class="form-control" type="text" name="flight_number" required>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">From City</label>
            <input class="form-control" type="text" name="departure_city" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">To City</label>
            <input class="form-control" type="text" name="arrival_city" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Departure Time</label>
            <input class="form-control" type="datetime-local" name="departure_time" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Arrival Time</label>
            <input class="form-control" type="datetime-local" name="arrival_time" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Price</label>
            <input class="form-control" type="number" step="0.01" name="price" required>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Total Seats</label>
            <input class="form-control" type="number" name="total_seats" required>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Available Seats</label>
            <input class="form-control" type="number" name="available_seats" required>
          </div>
        </div>
        <button class="btn btn-primary" type="submit">Add Flight</button>
        <a class="btn btn-secondary" href="flight_view.php">Back to Flights</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
