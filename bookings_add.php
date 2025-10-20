<?php
include 'auth_check.php';
include 'dbconnect.php';

$message = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_id = intval($_POST['flight_id']);
    $seats = intval($_POST['seats_booked']);

    // check availability
    $fres = mysqli_query($conn, "SELECT available_seats FROM flights WHERE flight_id=$flight_id");
    $f = mysqli_fetch_assoc($fres);
    if (!$f) { $message = "Flight not found."; }
    elseif ($seats <= 0) { $message = "Enter valid seats."; }
    elseif ($seats > $f['available_seats']) { $message = "Not enough seats available."; }
    else {
        $sql = "INSERT INTO bookings (user_id, flight_id, seats_booked) VALUES ($user_id, $flight_id, $seats)";
        if (mysqli_query($conn, $sql)) {
            // decrease available seats
            mysqli_query($conn, "UPDATE flights SET available_seats = available_seats - $seats WHERE flight_id=$flight_id");
            $message = "Booking done successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// preselect flight if passed via GET
$pre = isset($_GET['flight']) ? intval($_GET['flight']) : 0;
$flights = mysqli_query($conn, "SELECT * FROM flights WHERE available_seats > 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book a Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title">Book a Flight</h3>
      <?php if($message): ?><div class="alert alert-info"><?php echo $message; ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Select Flight</label>
          <select class="form-select" name="flight_id" required>
            <?php while($f = mysqli_fetch_assoc($flights)): ?>
              <option value="<?php echo $f['flight_id']; ?>" <?php if($f['flight_id']==$pre) echo 'selected'; ?>>
                <?php echo htmlspecialchars($f['flight_number'] . ' (' . $f['departure_city'] . ' → ' . $f['arrival_city'] . ') - Seats: ' . $f['available_seats']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Seats to Book</label>
          <input class="form-control" type="number" name="seats_booked" required>
        </div>
        <button class="btn btn-success" type="submit">Book Now</button>
        <a class="btn btn-secondary" href="flight_view.php">Back to Flights</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
