<?php
include 'auth_check.php';
include 'dbconnect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "Access denied. Only admin can edit flights.";
    exit();
}

if (!isset($_GET['id'])) { header('Location: flight_view.php'); exit(); }
$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM flights WHERE flight_id=$id");
$row = mysqli_fetch_assoc($res);
if (!$row) { echo "Flight not found."; exit(); }

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from = mysqli_real_escape_string($conn, $_POST['departure_city']);
    $to = mysqli_real_escape_string($conn, $_POST['arrival_city']);
    $price = floatval($_POST['price']);
    $aseat = intval($_POST['available_seats']);

    $update = "UPDATE flights SET departure_city='$from', arrival_city='$to', price=$price, available_seats=$aseat WHERE flight_id=$id";

    if (mysqli_query($conn, $update)) {
        $message = "Updated successfully.";
        // refresh row
        $res = mysqli_query($conn, "SELECT * FROM flights WHERE flight_id=$id");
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
    <title>Edit Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title">Edit Flight #<?php echo $row['flight_id']; ?></h3>
      <?php if($message): ?><div class="alert alert-info"><?php echo $message; ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">From City</label>
          <input class="form-control" type="text" name="departure_city" value="<?php echo htmlspecialchars($row['departure_city']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">To City</label>
          <input class="form-control" type="text" name="arrival_city" value="<?php echo htmlspecialchars($row['arrival_city']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Price</label>
          <input class="form-control" type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Available Seats</label>
          <input class="form-control" type="number" name="available_seats" value="<?php echo $row['available_seats']; ?>">
        </div>
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-secondary" href="flight_view.php">Back</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
